<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Admin\Country;
use App\Models\Admin\State;
use App\Models\Admin\City;
use App\Models\Admin\Area_with_pin_code;
class WorldRecordController extends Controller
{
    function country_master(Request $request)
    {
        $page_data = array("page_title" => "Country", "page_url" => "admin/country-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
                
            ]);
            //////////  insert data //////////
            $db = new Country;
            $db->name = $post_data['name'];
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Country::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            return view('admin/country_master',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function update_country(Request $request,$id)
    {
        $page_data = array("page_title" => "Country", "page_url" => "admin/country-master","update_url"=>"admin/country-master/update/".$id);
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db['name'] = $post_data['name'];
            Country::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Country::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = Country::where('id',$id)->first();
            return view('admin/country_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function delete_country(Request $request,$id)
    {
        Country::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Country Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ########## model for state
    function state_master(Request $request)
    {
        $page_data = array("page_title" => "State", "page_url" => "admin/state-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
                'country_id' => 'required'
                
            ]);
            //////////  insert data //////////
            $db = new State;
            $db->name = $post_data['name'];
            $db->country_id = $post_data['country_id'];
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = State::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            return view('admin/state_master',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function update_state(Request $request,$id)
    {
        $page_data = array("page_title" => "Country", "page_url" => "admin/state-master","update_url"=>"admin/state-master/update/".$id);
        if($post_data = $request->all())
        {
            $request->validate([
                'country_id'  => 'required',
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db['country_id'] = $post_data['country_id'];
            $db['name'] = $post_data['name'];
            State::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = State::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = State::where('id',$id)->first();
            return view('admin/state_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function delete_state(Request $request,$id)
    {
        State::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "State Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ########## model for citys
    function city_master(Request $request, $state_id)
    {
        $page_data = array("page_title" => "City", "page_url" => "admin/city-master/".$state_id);
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',                
            ]);
            //////////  insert data //////////
            $db = new City;
            $db->name = $post_data['name'];
            $db->state_id = $state_id;
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = City::whereIn('status',[0,1])->where('state_id',$state_id)->orderBy('id','DESC')->paginate(15);
            return view('admin/city_master',['results'=>$results,'page_data'=>$page_data,'state_id'=>$state_id]);
        }
    }
    function update_city(Request $request,$id)
    {
        $page_data = array("page_title" => "City", "page_url" => "admin/city-master","update_url"=>"admin/city-master/update/".$id);
        if($post_data = $request->all())
        {
            $request->validate([
                'country_id'  => 'required',
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db['country_id'] = $post_data['country_id'];
            $db['name'] = $post_data['name'];
            City::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = City::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = City::where('id',$id)->first();
            return view('admin/state_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function delete_city(Request $request,$id)
    {
        City::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "State Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ########## model for area with pin
    function area_with_pin_master(Request $request, $state_id, $city_id)
    {
        $page_data = array("page_title" => "Area with Pin", "page_url" => "admin/area-with-pin-master/".$state_id.'/'.$city_id);
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
                'pin_code'  => 'required',                
            ]);
            //////////  insert data //////////
            $db = new Area_with_pin_code;
            $db->area_name = $post_data['name'];
            $db->pin_code = $post_data['pin_code'];
            $db->city_id = $city_id;
            $db->state_id = $state_id;
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Area_with_pin_code::whereIn('status',[0,1])->where('city_id',$city_id)->orderBy('id','DESC')->paginate(15);
            return view('admin/area_with_pin',['results'=>$results,'page_data'=>$page_data,'state_id'=>$state_id,'city_id'=>$city_id]);
        }
    }
    function update_area_with_pin(Request $request,$id)
    {
        $page_data = array("page_title" => "City", "page_url" => "admin/city-master","update_url"=>"admin/city-master/update/".$id);
        if($post_data = $request->all())
        {
            $request->validate([
                'country_id'  => 'required',
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db['country_id'] = $post_data['country_id'];
            $db['name'] = $post_data['name'];
            City::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = City::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = City::where('id',$id)->first();
            return view('admin/state_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function delete_area_with_pin(Request $request,$id)
    {
        City::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "State Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
}

