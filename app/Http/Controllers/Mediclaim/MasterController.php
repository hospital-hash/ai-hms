<?php

namespace App\Http\Controllers\Mediclaim;

use App\Http\Controllers\Mediclaim\MediclaimMasterController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Imports\Mediclaim\MediclaimSurgicalPackageImport;
use DB;
use Excel;

use App\Models\Admin\TPA_Master;
use App\Models\Admin\Billing_head_master;
use App\Models\Mediclaim\{
    Mediclaim_define_group,
    Mediclaim_define_package,
    Mediclaim_package_detail,
    Mediclaim_package_head,
    Mediclaim_pharmacy_package_master,
    Mediclaim_service_package_master,
    MediclaimCheckListMaster,
    MediclaimCompanyMapping,
    MediclaimSurgicalPackage,
    Surgical_package_master,
};

use App\Exports\Mediclaim\MediclaimSurgicalPackageExport;

error_reporting(0);
class MasterController extends MediclaimMasterController
{
    function package_master(Request $request)
    {
        return redirect('mediclaim/master/define-group');
    }
    function define_group(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['define_group'] = Mediclaim_define_group::whereIn('status',[0,1])->paginate(global_pagination());
        return view('mediclaim/define_group',['page_data'=>$page_data]);
    }
    function store_define_group(Request $request)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'group_name'  => 'required',
                'soc_company_id'  => 'required',
                'company_id'  => 'required',
                'ward_master_id'  => 'required',
            ]);
            //////////  insert data //////////
            $db = new Mediclaim_define_group;
            $db->soc_company_id = $post_data['soc_company_id'];
            $db->soc_company_name = get_company_by_id($post_data['soc_company_id'])->credit_compay;
            // $db->company_id = implode(', ',$post_data['company_id']);
            // $db->ward_id = implode(', ',$post_data['ward_master_id']);
            $db->company_id = $post_data['company_id'];
            $db->ward_id = $post_data['ward_master_id'];
            $db->group_code = mt_rand(00,99).time();
            $db->group_name = $post_data['group_name'];
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->center_code = Auth()->User()->center_code;
            $db->timestamps = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function define_group_status(Request $request,$id)
    {
        $row = Mediclaim_define_group::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Mediclaim_define_group::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Status Inactive Successfully.";
        }
        if($row->status==0)
        {
            Mediclaim_define_group::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Status Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function edit_define_group(Request $request,$id)
    {
        $page_data = get_current_page_data();
        $page_data['define_group'] = Mediclaim_define_group::whereIn('status',[0,1])->paginate(global_pagination());
        $result_row = Mediclaim_define_group::where(['id'=>$id])->first();
        if($post_data = $request->post())
        {
            //////////  form validation //////////
            $request->validate([
                'group_name'  => 'required',
                'soc_company_id'  => 'required',
                'company_id'  => 'required',
                'ward_master_id'  => 'required',
            ]);
            //////////  insert data //////////
            $dbUp['soc_company_id'] = $post_data['soc_company_id'];
            $dbUp['soc_company_name'] = get_company_by_id($post_data['soc_company_id'])->credit_compay;
            $dbUp['company_id'] = $post_data['company_id'];//implode(', ',$post_data['company_id']);
            $dbUp['ward_id'] = $post_data['ward_master_id'];//implode(', ',$post_data['ward_master_id']);
            $dbUp['group_name'] = $post_data['group_name'];
            Mediclaim_define_group::where(['id'=>$id])->update($dbUp);
            return redirect()->back()->with('success','Data Update Successfully.');
        }
        else
        {
            return view('mediclaim/define_group',['page_data'=>$page_data,'result_row'=>$result_row,'id'=>$id]);
        }
    }
    function package_head(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['package_head'] = Mediclaim_package_head::whereIn('status',[0,1])->paginate(global_pagination());
        $page_data['define_group'] = Mediclaim_define_group::where('status',1)->get();
        return view('mediclaim/package_head',['page_data'=>$page_data]);
    }
    function store_package_head(Request $request)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
                'group_code'  => 'required',
            ]);
            //////////  insert data //////////
            $db = new Mediclaim_package_head;
            $db->name = $post_data['name'];
            $db->group_code = $post_data['group_code'];
            $db->group_name = get_mediclaim_define_groups_row_by_code($post_data['group_code'])->group_name;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->center_code = Auth()->User()->center_code;
            $db->timestamps = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function package_head_status(Request $request,$id)
    {
        $row = Mediclaim_package_head::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Mediclaim_package_head::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Status Inactive Successfully.";
        }
        if($row->status==0)
        {
            Mediclaim_package_head::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Status Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function edit_package_head(Request $request,$id)
    {
        $page_data = get_current_page_data();
        $page_data['package_head'] = Mediclaim_package_head::whereIn('status',[0,1])->paginate(global_pagination());
        $page_data['define_group'] = Mediclaim_define_group::where('status',1)->get();
        $result_row = Mediclaim_package_head::where(['id'=>$id])->first();
        if($post_data = $request->post())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
                'group_code'  => 'required',
            ]);
            //////////  update data //////////
            $dbUp['name'] = $post_data['name'];
            $dbUp['group_code'] = $post_data['group_code'];
            $dbUp['group_name'] = get_mediclaim_define_groups_row_by_code($post_data['group_code'])->group_name;
            Mediclaim_package_head::where(['id'=>$id])->update($dbUp);
            return redirect('mediclaim/master/package-head')->with('success','Data Update Successfully.');
        }
        else
        {
            return view('mediclaim/package_head',['page_data'=>$page_data,'result_row'=>$result_row,'id'=>$id]);
        }
    }
    function define_package(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['define_package'] = Mediclaim_define_package::whereIn('status',[0,1])->paginate(global_pagination());
        $page_data['define_group'] = Mediclaim_define_group::where('status',1)->get();
        return view('mediclaim/define_package',['page_data'=>$page_data]);
    }
    function store_define_package(Request $request)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'package_head_id'  => 'required',
                'group_code'  => 'required',
                'package_name'  => 'required',
            ]);
            //////////  insert data //////////
            $db = new Mediclaim_define_package;
            $db->package_name = $post_data['package_name'];
            $db->group_code = $post_data['group_code'];
            $db->group_name = get_mediclaim_define_groups_row_by_code($post_data['group_code'])->group_name;
            $db->package_head_id = $post_data['package_head_id'];
            $db->package_head_name = get_mediclaim_package_heads_row_by_id($post_data['package_head_id'])->name;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->center_code = Auth()->User()->center_code;
            $db->timestamps = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function define_package_status(Request $request,$id)
    {
        $row = Mediclaim_define_package::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Mediclaim_define_package::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Status Inactive Successfully.";
        }
        if($row->status==0)
        {
            Mediclaim_define_package::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Status Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function edit_define_package(Request $request,$id)
    {
        $page_data = get_current_page_data();
        $page_data['define_package'] = Mediclaim_define_package::whereIn('status',[0,1])->paginate(global_pagination());
        $page_data['define_group'] = Mediclaim_define_group::where('status',1)->get();
        $result_row = Mediclaim_define_package::where(['id'=>$id])->first();
        if($post_data = $request->post())
        {
            //////////  form validation //////////
            $request->validate([
                'package_head_id'  => 'required',
                'group_code'  => 'required',
                'package_name'  => 'required',
            ]);
            //////////  insert data //////////
            $dbUp['package_name'] = $post_data['package_name'];
            $dbUp['group_code'] = $post_data['group_code'];
            $dbUp['group_name'] = get_mediclaim_define_groups_row_by_code($post_data['group_code'])->group_name;
            $dbUp['package_head_id'] = $post_data['package_head_id'];
            $dbUp['package_head_name'] = get_mediclaim_package_heads_row_by_id($post_data['package_head_id'])->name;
            Mediclaim_define_package::where(['id'=>$id])->update($dbUp);
            return redirect('mediclaim/master/define-package')->with('success','Data Update Successfully.');
        }
        else
        {
            return view('mediclaim/define_package',['page_data'=>$page_data,'result_row'=>$result_row,'id'=>$id]);
        }
    }
    function package_detail(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['define_group'] = Mediclaim_define_group::where('status',1)->get();
        $page_data['package_detail'] = Mediclaim_package_detail::whereIn('status',[0,1])->paginate(global_pagination());
        return view('mediclaim/package_detail',['page_data'=>$page_data]);
    }
    function store_package_detail(Request $request)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'package_id'  => 'required',
                'total_charge'  => 'required',
                'efective_date'  => 'required',
                'ward_master_id'  => 'required',
            ]);
            //////////  insert data //////////
            $db = new Mediclaim_package_detail;
            $db->group_code = $post_data['group_code'];
            $db->group_name = get_mediclaim_define_groups_row_by_code($post_data['group_code'])->group_name;
            $db->package_id = $post_data['package_id'];
            $db->package_name = get_mediclaim_define_packages_row_by_id($post_data['package_id'])->package_name;
            $db->efetive_date = $post_data['efective_date'];
            $db->ward_id = $post_data['ward_master_id'];
            $db->ward_name = get_ward_master_by_id($post_data['ward_master_id'])->name;
            $db->los = $post_data['los'];
            $db->hospital_charge = $post_data['hospital_charge'];
            $db->pharmacy_charge = $post_data['pharmacy_charge'];
            $db->implants_charge = $post_data['implants_charge'];
            $db->total_charge = $post_data['total_charge'];
            $db->remarks = $post_data['remarks'];
            $db->status = (@$post_data['status']==1) ? 1 : 0;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->center_code = Auth()->User()->center_code;
            $db->timestamps = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function edit_package_detail(Request $request,$id)
    {
        $page_data = get_current_page_data();
        $page_data['define_group'] = Mediclaim_define_group::where('status',1)->get();
        $page_data['package_detail'] = Mediclaim_package_detail::whereIn('status',[0,1])->paginate(global_pagination());
        $result_row = Mediclaim_package_detail::where(['id'=>$id])->first();
        if($post_data = $request->post())
        {
            //////////  form validation //////////
            $request->validate([
                'package_id'  => 'required',
                'total_charge'  => 'required',
                'efective_date'  => 'required',
                'ward_master_id'  => 'required',
            ]);
            //////////  Update data //////////
            $dbUp['group_code'] = $post_data['group_code'];
            $dbUp['group_name'] = get_mediclaim_define_groups_row_by_code($post_data['group_code'])->group_name;
            $dbUp['package_id'] = $post_data['package_id'];
            $dbUp['package_name'] = get_mediclaim_define_packages_row_by_id($post_data['package_id'])->package_name;
            $dbUp['efetive_date'] = $post_data['efective_date'];
            $dbUp['ward_id'] = $post_data['ward_master_id'];
            $dbUp['ward_name'] = get_ward_master_by_id($post_data['ward_master_id'])->name;
            $dbUp['los'] = $post_data['los'];
            $dbUp['hospital_charge'] = $post_data['hospital_charge'];
            $dbUp['pharmacy_charge'] = $post_data['pharmacy_charge'];
            $dbUp['implants_charge'] = $post_data['implants_charge'];
            $dbUp['total_charge'] = $post_data['total_charge'];
            $dbUp['remarks'] = $post_data['remarks'];
            $dbUp['status'] = (@$post_data['status']==1) ? 1 : 0;
            Mediclaim_package_detail::where(['id'=>$id])->update($dbUp);
            return redirect('mediclaim/master/package-detail')->with('success','Data Update Successfully.');
        }
        else
        {
            return view('mediclaim/package_detail',['page_data'=>$page_data,'result_row'=>$result_row,'id'=>$id]);
        }
    }
    function service_package(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['define_group'] = Mediclaim_define_group::where('status',1)->get();
        return view('mediclaim/service_package',['page_data'=>$page_data]);
    }
    function pharmacy_package(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['define_group'] = Mediclaim_define_group::where('status',1)->get();
        return view('mediclaim/pharmacy_package',['page_data'=>$page_data]);
    }
    function mediclaim_check_list_master(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['list'] = MediclaimCheckListMaster::whereIn('status',[0,1])->paginate(global_pagination());
        return view('mediclaim/mediclaim_check_list_master',['page_data'=>$page_data]);
    }
    function store_mediclaim_check_list_master(Request $request)
    {
        if($post_data = $request->post())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  insert data //////////
            $db = new MediclaimCheckListMaster;
            $db->name = strtoupper($post_data['name']);
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->center_code = Auth()->User()->center_code;
            $db->timestamps = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function delete_mediclaim_check_list_master($id)
    {
        MediclaimCheckListMaster::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Data Deleted Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function edit_mediclaim_check_list_master(Request $request, $id)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = MediclaimCheckListMaster::where(['id'=>$id])->first();
        $page_data['list'] = MediclaimCheckListMaster::whereIn('status',[0,1])->paginate(global_pagination());
        if($post_data = $request->post())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $upDb['name'] = strtoupper($post_data['name']);
            MediclaimCheckListMaster::where(['id'=>$id])->update($upDb);
            return redirect('mediclaim/master/mediclaim-check-list-master')->with('success','Data Added Successfully.');
        }
        else
        {
            return view('mediclaim/mediclaim_check_list_master',['page_data'=>$page_data,'id'=>$id]);
        }
    }
    function company_mapping(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['company'] = DB::table('tpa_masters')->whereIn('status',[1])->get();
        $page_data['list'] = MediclaimCheckListMaster::whereIn('status',[1])->get();
        $page_data['mcm'] = MediclaimCompanyMapping::whereIn('status',[0,1])->paginate(global_pagination());
        return view('mediclaim/company_mapping',['page_data'=>$page_data]);
    }
    function surgical_package_master(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['results'] = Surgical_package_master::whereIn('status',[0,1])->orderBy('name','ASC')->get();
        return view('mediclaim/surgical_package_master',['page_data'=>$page_data]);
    }
    function store_surgical_package_master(Request $request)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'package_code'=>'required',
                'name'  => 'required',
                'billing_head_master_id'=>'required'
            ]);
            $result = Surgical_package_master::where(['name'=>$post_data['name']])->where('status','!=',2)->first();
            if($result==true)
            {
                return redirect()->back()->with('error','Data Alredy Exist.');
            }
            else
            {
                //////////  insert data //////////
                $serviceStatus = ($post_data['services']==true) ? $post_data['services'] : 0;
                $pharmacyStatus = ($post_data['pharmacy']==true) ? $post_data['pharmacy'] : 0;
                $status = ($post_data['status']==true) ? $post_data['status'] : 0;
                $db = new Surgical_package_master;
                $db->uid = get_uuid();
                $db->code = $post_data['package_code']; 
                $db->billing_head_master_id = $post_data['billing_head_master_id'];
                $db->billing_head_master_name = get_billing_head($post_data['billing_head_master_id'])->name;
                $db->name  = strtoupper($post_data['name']);
                $db->service_status = $serviceStatus;
                $db->pharmacy_status = $pharmacyStatus;
                $db->status = $status;
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->center_code = Auth()->User()->center_code;
                $db->time_stamps = time();
                $db->save();
                return redirect()->back()->with('success','Package Added Successfully.');
            }
        }
    }
    function update_surgical_package_master(Request $request,$uid)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = Surgical_package_master::where(['uid'=>$uid])->first();
        $page_data['results'] = Surgical_package_master::whereIn('status',[0,1])->orderBy('name','ASC')->get();
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            //////////  form validation //////////
            $request->validate([
                'package_code'=>'required',
                'name'  => 'required',
                'billing_head_master_id'=>'required'
            ]);
            $result = Surgical_package_master::where(['code'=>$post_data['package_code']])->where('uid','!=',$uid)->where('status','!=',2)->first();
            if($result)
            {
                return redirect()->back()->with('error','Package Code Alredy exist');
            }
            else
            {
                //////////  insert data //////////
                $serviceStatus = ($post_data['services']==true) ? $post_data['services'] : 0;
                $pharmacyStatus = ($post_data['pharmacy']==true) ? $post_data['pharmacy'] : 0;
                $status = ($post_data['status']==true) ? $post_data['status'] : 0;
                $db['code'] = $post_data['package_code']; 
                $db['billing_head_master_id'] = $post_data['billing_head_master_id'];
                $db['billing_head_master_name'] = get_billing_head($post_data['billing_head_master_id'])->name;
                $db['name']  = strtoupper($post_data['name']);
                $db['service_status'] = $serviceStatus;
                $db['pharmacy_status'] = $pharmacyStatus;
                $db['status'] = $status;
                Surgical_package_master::where(['uid'=>$uid])->update($db);
                return redirect("mediclaim/master/surgical-package-master")->with('success','Data Update Successfully.');
            }
        }
        return view('mediclaim/surgical_package_master',['page_data'=>$page_data,'uid'=>$uid]);
    }
    function delete_surgical_package_master(Request $request,$uid)
    {
        Surgical_package_master::where(['uid'=>$uid])->update(['status'=>2]);
        $response = "success";
        $message = "Data Deleted Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function surgicalPackage(Request $request)
    {
        $page_data = get_current_page_data();
        $results = TPA_Master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(1000);
        return view('mediclaim/surgicalPackage',['results'=>$results,'page_data'=>$page_data]);
    }
    function tpaSurgicalPackages($tpaId, $tpaTime)
    {
        $page_data = get_current_page_data();
        $results = MediclaimSurgicalPackage::where(['tpa_id'=>$tpaId])->whereIn('status',[0,1])->orderBy('package_name','asc')->paginate(1000);
        return view('mediclaim/tpaSurgicalPackages',['results'=>$results,'page_data'=>$page_data,'tpaId'=>$tpaId,'tpaTime'=>$tpaTime]);
    }
    function ipd_package_excel_import_export()
    {
        $page_data = get_current_page_data();
        $results = Surgical_package_master::where('status',1)->get();
        return view('mediclaim/master/ipd_package_excel_import_export',['page_data'=>$page_data,'results'=>$results]);
    }
    function ipd_package_bulk_export(Request $request)
    {
        if($post_data = $request->all())
        {
            $data = new MediclaimSurgicalPackageExport([
                'tpa_master_id'=>$post_data['tpa_master_id'],
                'ward_master_id'=>$post_data['ward_master_id'],
            ]);
            return Excel::download($data,'mediclaim_surgical_package.csv');
        }
    }
    function bulkUploadTpaSurgicalPackage(Request $request,$tpaId="", $tpaTime="")
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'excel_file' => 'required|max:10000|mimes:xlsx,xls',
                'tpa_master_id' => 'required',
                'ward_master_id' => 'required'
            ]);
            // dd($post_data);
            $data = [
                'tpa_master_id' => $post_data['tpa_master_id'], 
                'ward_master_id' => $post_data['ward_master_id'], 
            ];
            $qry = MediclaimSurgicalPackage::where(['tpa_id'=>$post_data['tpa_master_id'],'ward_master_id'=>$post_data['ward_master_id']])->delete();
            Excel::import(new MediclaimSurgicalPackageImport($data),request()->file('excel_file')); 
            return redirect()->back()->with('success','Data Upload Successfully.');

        }
    }
    function bulkUpdateTpaSurgicalPackage (Request $request)
    {
        if($post_data = $request->all())
        {
            $request->validate([
                'excel_file' => 'required|max:10000|mimes:xlsx,xls',
            ]);
            $data = Excel::toCollection(new MediclaimSurgicalPackageImport, $request->file('excel_file'));
            foreach($data[0] as $row)
            {
                // dd($row[1].' - '.$row[2].' - '.$row[3].' - '.$row[4].' - '.$row[5].' - '.$row[11]);
                MediclaimSurgicalPackage::where('id',$row[0])->update([
                    'package_price'=>$row[10]
                ]);
            }
            return redirect()->back()->with('success',' Excel Update Successfully');
        }
    }
    function storeTpaSurgicalPackage(Request $request,$tpaId, $tpaTime)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'billing_head_master_id'  => 'required',
                'package_code'  => 'required',
                'package_id'  => 'required',
                'ward_master_id'  => 'required',
                'package_price'  => 'required',
            ]);
            $result = MediclaimSurgicalPackage::where(['code'=>$post_data['package_code']])->where('status','!=',2)->first();
            if($result==true)
            {
                return redirect()->back()->with('error','Package Code Already Exist.');
            }
            else
            {
                $rowCheck = MediclaimSurgicalPackage::where(['tpa_id'=>$tpaId,'package_id'=>$post_data['package_id'],'ward_master_id'=>$post_data['ward_master_id']])->where('status','!=',2)->first();
                if($rowCheck==true)
                {
                    return redirect()->back()->with('error','Package Name with Ward Already Exist.');
                }
                else
                {
                    //////////  insert data //////////
                    $serviceStatus = ($post_data['services']==true) ? $post_data['services'] : 0;
                    $pharmacyStatus = ($post_data['pharmacy']==true) ? $post_data['pharmacy'] : 0;
                    $status = ($post_data['status']==true) ? $post_data['status'] : 0;
                    $db = new MediclaimSurgicalPackage;
                    $db->code = $post_data['package_code'];
                    $db->package_id = $post_data['package_id'];
                    $db->package_name = get_surgical_package_masters_row_by_id($post_data['package_id'])->name;
                    $db->ward_master_id = $post_data['ward_master_id'];
                    $db->ward_name = get_ward_master_by_id($post_data['ward_master_id'])->name;
                    $db->package_price = $post_data['package_price'];
                    $db->service_status = $serviceStatus;
                    $db->pharmacy_status = $pharmacyStatus;
                    $db->status = $status;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->center_code = Auth()->User()->center_code;
                    $db->time_stamp = time();
                    $db->tpa_id = $tpaId;
                    $db->tpa_name = get_company_by_id($tpaId)->credit_compay;;
                    $db->billing_head_master_id = $post_data['billing_head_master_id'];
                    $db->billing_head_master_name = get_billing_head($post_data['billing_head_master_id'])->name;
                    $db->save();
                    return redirect()->back()->with('success','Package Added Successfully.');
                }
            }
        }
    }
    function editSurgicalPackages(Request $request,$tpaId, $tpaTime, $packageId)
    {
        $page_data = get_current_page_data();
        $row = MediclaimSurgicalPackage::find($packageId);
        $results = MediclaimSurgicalPackage::where(['tpa_id'=>$tpaId])->whereIn('status',[0,1])->orderBy('id','DESC')->paginate(1000);
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'billing_head_master_id'  => 'required',
                'package_code'  => 'required',
                'package_id'  => 'required',
                'ward_master_id'  => 'required',
                'package_price'  => 'required',
            ]);
            $result = MediclaimSurgicalPackage::where(['code'=>$post_data['package_code'],'id'=>$packageId])->where('status','!=',2)->first();
            if($result==false)
            {
                return redirect()->back()->with('error','You Can not Change Package Code');
            }
            else
            {
                //////////  insert data //////////
                $serviceStatus = (@$post_data['services']==true) ? $post_data['services'] : 0;
                $pharmacyStatus = (@$post_data['pharmacy']==true) ? $post_data['pharmacy'] : 0;
                $status = (@$post_data['status']==true) ? $post_data['status'] : 0;
                $UpDb['package_id'] = $post_data['package_id'];
                $UpDb['package_name'] = get_surgical_package_masters_row_by_id($post_data['package_id'])->name;
                $UpDb['ward_master_id'] = $post_data['ward_master_id'];
                $UpDb['ward_name'] = get_ward_master_by_id($post_data['ward_master_id'])->name;
                $UpDb['package_price'] = $post_data['package_price'];
                $UpDb['service_status'] = $serviceStatus;
                $UpDb['pharmacy_status'] = $pharmacyStatus;
                $UpDb['status'] = $status;
                // $UpDb['tpa_id'] = $tpaId;
                // $UpDb['tpa_name'] = get_company_by_id($tpaId)->credit_compay;;
                $UpDb['billing_head_master_id'] = $post_data['billing_head_master_id'];
                $UpDb['billing_head_master_name'] = get_billing_head($post_data['billing_head_master_id'])->name;
                MediclaimSurgicalPackage::where(['code'=>$post_data['package_code'],'id'=>$packageId])->update($UpDb);
                return redirect("mediclaim/master/tpa-packages/$tpaId/surgical-packages/$tpaTime")->with('success','Package Update Successfully.');
            }
        }
        return view('mediclaim/tpaSurgicalPackages',['results'=>$results,'page_data'=>$page_data,'tpaId'=>$tpaId,'tpaTime'=>$tpaTime,'packageId'=>$packageId,'row'=>$row]);
    }
    function deleteurgicalPackages(Request $request,$tpaId, $tpaTime, $packageId)
    {
        MediclaimSurgicalPackage::where(['id'=>$packageId])->update(['status'=>2]);
        $response = "success";
        $message = "Data Deleted Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function tpa_package_billing_head($tpaId, $tpaTime)
    {
        $page_data = get_current_page_data();
        $results = Billing_head_master::where('status',1)->orderBy('id','DESC')->get();
        return view('mediclaim/tpa_package_billing_head',['results'=>$results,'page_data'=>$page_data,'tpaId'=>$tpaId,'tpaTime'=>$tpaTime]);
    }
    function tpa_package_billing_head_packages($tpaId, $tpaTime,$biiling_head_id)
    {
        $page_data = get_current_page_data();
        $results = Surgical_package_master::select('id','name')->where(['billing_head_master_id'=>$biiling_head_id])->where('status',1)->paginate(500);
        return view('mediclaim/tpa_package_billing_head_packages',['results'=>$results,'page_data'=>$page_data,'tpaId'=>$tpaId,'tpaTime'=>$tpaTime,'biiling_head_id'=>$biiling_head_id]);
    }
    function modify_tpa_billing_head_package_charge(Request $request)
    {
        $post_data = $request->all();
        // print_r($post_data); die();
        $result = MediclaimSurgicalPackage::where(['billing_head_master_id'=>$post_data['billing_head_id'],'tpa_id'=>$post_data['tpa_id'],'package_id'=>$post_data['package_id'],'ward_master_id'=>$post_data['ward_master_id']])->first();
        $package_master = Surgical_package_master::where(['id'=>$post_data['package_id']])->first();

        $serviceStatus = ($package_master->service_status==1) ? $package_master->service_status : 0;
        $pharmacyStatus = ($package_master->pharmacy_status==1) ? $package_master->pharmacy_status : 0;
        $status = ($package_master->status==1) ? $package_master->status : 0;
        if($result==true)
        {
            $UpData['code'] = $package_master->code;
            $UpData['package_price'] = $post_data['package_charge'];
            $UpData['service_status'] = $serviceStatus;
            $UpData['pharmacy_status'] = $pharmacyStatus;
            $UpData['status'] = $status;
            MediclaimSurgicalPackage::where(['billing_head_master_id'=>$post_data['billing_head_id'],'tpa_id'=>$post_data['tpa_id'],'package_id'=>$post_data['package_id'],'ward_master_id'=>$post_data['ward_master_id']])->update($UpData);
            echo "Package Update Successfully";
        }
        else
        {
            //////////  insert data //////////
            
            $db = new MediclaimSurgicalPackage;
            $db->code = $package_master->code;
            $db->package_id = $package_master->id;
            $db->package_name = get_surgical_package_masters_row_by_id($package_master->id)->name;
            $db->ward_master_id = $post_data['ward_master_id'];
            $db->ward_name = get_ward_master_by_id($post_data['ward_master_id'])->name;
            $db->package_price = $post_data['package_charge'];
            $db->service_status = $serviceStatus;
            $db->pharmacy_status = $pharmacyStatus;
            $db->status = $status;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->center_code = Auth()->User()->center_code;
            $db->time_stamp = time();
            $db->tpa_id = $post_data['tpa_id'];
            $db->tpa_name = get_company_by_id($post_data['tpa_id'])->credit_compay;;
            $db->billing_head_master_id = $post_data['billing_head_id'];
            $db->billing_head_master_name = get_billing_head($post_data['billing_head_id'])->name;
            $db->save();
            echo "New Package Added Successfully";
        }
    }
}
