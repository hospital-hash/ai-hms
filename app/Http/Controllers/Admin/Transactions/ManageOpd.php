<?php

namespace App\Http\Controllers\Admin\Transactions;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;

class ManageOpd extends Controller
{
    function manage_patient(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $flag=0;
            $query = Patient::query();
            if($post_data['patient_role'] != '')
            {
                $flag=1;
                $query->where(['patient_code'=>$post_data['patient_role']]);
            }
            if($post_data['first_name'] != '')
            {
                $flag=1;
                $query->where(['first_name'=>$post_data['first_name']]);
            }
            if($post_data['middle_name'] != '')
            {
                $flag=1;
                $query->where(['middle_name'=>$post_data['middle_name']]);
            }
            if($post_data['last_name'] != '')
            {
                $flag=1;
                $query->where(['last_name'=>$post_data['last_name']]);
            }
            if($post_data['gnder_id'] != '')
            {
                $flag=1;
                $query->where(['gender_id'=>$post_data['gnder_id']]);
            }
            if($post_data['marital_id'] != '')
            {
                $flag=1;
                $query->where(['marital_id'=>$post_data['marital_id']]);
            }
            if($post_data['country_id'] != '')
            {
                $flag=1;
                $query->where(['country_id'=>$post_data['country_id']]);
            }
            if($post_data['state_id'] != '')
            {
                $flag=1;
                $query->where(['state_id'=>$post_data['state_id']]);
            }
            if($post_data['city_id'] != '')
            {
                $flag=1;
                $query->where(['city_id'=>$post_data['city_id']]);
            }
            if($post_data['area'] != '')
            {
                $flag=1;
                $query->where(['area'=>$post_data['area']]);
            }
            if($post_data['scheme_id'] != '')
            {
                $flag=1;
                $query->where(['scheme_id'=>$post_data['scheme_id']]);
            }
            if($post_data['email'] != '')
            {
                $flag=1;
                $query->where(['email'=>$post_data['email']]);
            }
            if($post_data['mobile'] != '')
            {
                $flag=1;
                $query->where(['mobile'=>$post_data['mobile']]);
            }
            if($post_data['other_mobile'] != '')
            {
                $flag=1;
                $query->where(['other_mobile'=>$post_data['other_mobile']]);
            }
            if($post_data['id_type'] != '')
            {
                $flag=1;
                $query->where(['id_type'=>$post_data['id_type']]);
            }
            if($post_data['id_number'] != '')
            {
                $flag=1;
                $query->where(['id_number'=>$post_data['id_number']]);
            }
            if($flag==1)
            {
                $results = $query->orderBy('id','DESC')->get();
            }
            else
            {
                $results = [];
            }
            return view('admin/transaction/manageopd/manage_patient',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();$post_data=[];
            return view('admin/transaction/manageopd/manage_patient',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    
    }
}
