<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class CustomController extends Controller
{
    function states_by_country(Request $request)
    {
        $country_id = $request->get('country_id');
        $states = DB::table('states')->where('country_id',$country_id)->get();
        $output = '<option value="">~~ Select State ~~</option>';
        foreach($states as $state)
        {
            $output .= '<option value="'.$state->id.'">'.$state->name.'</option>';
        }
        echo $output;

    }
    function city_by_state(Request $request)
    {
        
        $state_id = $request->get('state_id');
        $citys = DB::table('cities')->where('state_id',$state_id)->get();
        $output = '<option value="">~~ Select City ~~</option>';
        foreach($citys as $city)
        {
            $output .= '<option value="'.$city->id.'">'.$city->name.'</option>';
        }
        echo $output;
    }
    function area_by_city(Request $request)
    {
        
        $city_id = $request->get('city_id');
        $city_qry = DB::table('cities')->where('id',$city_id)->first();
        // echo $city_qry->name;
        $posts = DB::table('post_with_pin_tbl')->where('City',$city_qry->name)->get();
        $output = '<option value="">~~ Select Post ~~</option>';
        foreach($posts as $post)
        {
            $output .= '<option value="'.$post->id.'">'.$post->PostOfficeName.'</option>';
        }
        echo $output;
    }
    function area_by_area_id(Request $request)
    {        
        $area_id = $request->get('area_id');
        $area_qry = DB::table('post_with_pin_tbl')->where('id',$area_id)->first();
        echo $area_qry->Pincode;
    }
    function insert_data() 
    {
        $qry = DB::table('demo_patients')->limit(4199)->get();
        $output = '';
       
        $output .= '<table class="table table-dark" style="width:100%">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>UHID</th>
                        <th>Patient</th>
                        <th>Age/sex	</th>
                        <th>DOB</th>
                       
                        <th>Date	</th>
                        <th>Month	</th>
                        <th>Year</th>
                        <th>New Date</th>
                        <td>Created At</td>
                    </tr>
                    </thead>
                    <tbody>';
                    $i=0;
                    foreach($qry as $value){
                        if($value->id>=3500){
                        $date = substr(str_replace('UHID/','',$value->patient_code), 0, 2);
                        $month = substr(str_replace('UHID/','',$value->patient_code), 2, 2);
                        $year = '20'.substr(str_replace('UHID/','',$value->patient_code), 4, 2);
                        $new_date = date($year.'-'.$month.'-'.$date.' H:i:s');
                        
                        $ins['patient_code'] = $value->patient_code;
                        $ins['first_name'] = $value->first_name;
                        $ins['dob'] = $value->dob;
                        $ins['age'] = $value->age;
                        $ins['mobile'] = $value->mobile;
                        $ins['local_address'] = $value->local_address;
                        $ins['country_id'] = $value->country_id;
                        $ins['state_id'] = $value->state_id;
                        $ins['city_id'] = $value->city_id;
                        $ins['scheme_id'] = $value->scheme_id;
                        $ins['created_by_name'] = $value->created_by_name;
                        $ins['created_at'] =$new_date;
                        $ins['updated_at'] = $new_date;
                        DB::table('patients')->insert($ins); 
                        
        $output .='
                    <tr>
                        <th>'.$value->id.'</th>
                        <td>'.$value->patient_code.'</td>
                        <td>'.$value->first_name.'</td>
                        <td>'.$value->age.'</td>
                        <td>'.$value->dob.'</td>
                       
                        <td>'.$date.'</td>
                        <td>'.$month.'</td>
                        <td>'.$year.'</td>
                        <td>'. (str_replace('UHID/','',$value->patient_code)).'</td>
                        <td>'.date($date.'-'.$month.'-'.$year.' H:i:s').'</td>
                    </tr>';
                        }
                    }
        $output .='           
                    </tbody>
                </table>';
        echo $output;


    }
}
