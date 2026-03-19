<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use App\Models\User;
use App\Models\User_role_management;
use App\Models\OPD\OPD_Service_cart;
use App\Models\OPD\OPD_Service;
use App\Models\IPD\IPD_service;
use App\Models\IPD\IPD_service_cart;
use App\Models\Admin\TPA_Master;
use App\Models\Admin\Billing_head_master;
use App\Models\Admin\Service_head;
use App\Models\Admin\Service_master;
use App\Models\IPD\Bed_Master;
use Illuminate\Support\Facades\Hash;

class MCIController extends Controller
{
    function external_patient(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {

        }
        else
        {
            return view('admin/reports/mci/external_patient',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function bed_occupancy_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $query = Bed_Master::query();
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            $results = $query->groupBy('department_id')->get();
            return view('admin/reports/mci/bed_occupancy_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('admin/reports/mci/bed_occupancy_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
}
