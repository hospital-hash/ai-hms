<?php

namespace App\Http\Controllers\OPD;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\OPD\OPD_Consultation;
use App\Models\HR_Payroll\Hospital_sub_department;
use App\Models\User;
use App\Models\OPD\OPD_cart;
use App\Models\OPD\OPD_Service_cart;
use App\Models\OPD\OPD_Service;
use App\Models\OPD\OPD_Refund;
use DB;


class Master_OPD_Controller extends Controller
{
    function get_all_sub_hospital_departments()
    {
        return Hospital_sub_department::where('status',1)->get();
    }
    function get_all_active_users()
    {
        return User::where('status',1)->get();
    }
    static function get_service_result_by_opid($opid)
    {
        return OPD_Service::where(['opid'=>$opid])->get();
    }
    function update_opd_wallet($opid,$balance)
    {
        return OPD_Consultation::where(['op_id'=>$opid])->update($balance);
    }
    function get_package_detail_by_define_package_id(Request $request)
    {
        $postData = $request->all();
        ##########  get define package 
        $definePackage = $definePackages = DB::table('mediclaim_define_packages')->where(['status'=>1,'id'=>$postData['define_package_id']])->first();
        ##########  get package details
        $packageDtl = DB::table('mediclaim_package_details')->select('id','group_code','package_id','hospital_charge','pharmacy_charge','implants_charge','total_charge')->where(['package_id'=>$postData['define_package_id']])->first();
        if($packageDtl==true)
        {
            $returnStatus = 200;
            $returnMsg = 'Package Charge Added';
        }
        else
        {
            $returnStatus = 201;
            $returnMsg = 'Package Charge Not Added';
        }
        ##########  get package services details & list
        $packageServices = DB::table('mediclaim_service_package_masters')->where(['group_code'=>$definePackage->group_code,'package_head_id'=>$definePackage->package_head_id,'package_id'=>$postData['define_package_id']])->where(['status'=>1])->get();
        $PackageServiceOutput = '
            <div class="table-scrollable" id="sale_print_receipt">
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th nowrap>#</th>
                        <th nowrap>Service Head</th>
                        <th nowrap>Service</th>
                        <th nowrap>Quantity</th>
                    </tr>
                </thead>
                <tbody>
        ';
        $i=1;
        if(count($packageServices)>0)
        {
            foreach($packageServices as $packageService)
            {
                $PackageServiceOutput .= '
                    <tr>
                        <td>'.$i++.'</td>
                        <td>'.$packageService->service_head_name.'</td>
                        <td>'.$packageService->service_master_name.'</td>
                        <td>'.$packageService->quantity.'</td>
                    </tr>
                ';
            }
        }
        else
        {
            $PackageServiceOutput .= '<tr><td colspan="4" align="center">No Service Added Yet</td></tr>';
        }
        $PackageServiceOutput .= '
                </tbody>
                </table>
            </div>
        ';
        ##########  get pharmacy details & list
        $response = [
            'status'=>$returnStatus,
            'data'=>$packageServices,
            'PackageServiceOutput'=>$PackageServiceOutput,
            'hospital_charge'=>@$packageDtl->hospital_charge,
            'pharmacy_charge'=>@$packageDtl->pharmacy_charge,
            'implants_charge'=>@$packageDtl->implants_charge,
            'total_charge'=>@$packageDtl->total_charge,
            'group_code'=>@$definePackage->group_code,
            'msg'=>$returnMsg
        ];
        return json_encode($response);
    }
    
}
