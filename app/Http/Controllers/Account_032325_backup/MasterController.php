<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Account\MasterExpenseController;
use Illuminate\Http\Request;

use DB;
use Dompdf\Dompdf;
use PDF;
use QRCode;
error_reporting(0);

class MasterController extends MasterExpenseController
{
    public $qr_code_name = '';
    public $current_time_stamps = '';
    public $current_date_time = '';
    public $row_limit = 1000;

    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
        $this->current_time_stamps = time();
        $this->current_date_time = date('Y-m-d H:i:s');
    }
    function manage_expense_head(Request $request)
    {
        $page_data = get_current_page_data();
        $results = $this->get_results('expense_heads','name',$this->row_limit);
        return view('account/master/manage_expense_head',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_manage_expense_head(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'name' => 'required',
            ]);
            $status = ($post_data['status']==1) ? $post_data['status'] : 0 ;

            $db['name'] = $post_data['name'];
            $db['center_code'] = Auth()->User()->center_code;
            $db['created_by_id'] = Auth()->User()->id;
            $db['created_by_name'] =  Auth()->User()->name;
            $db['status'] = $status;
            $db['time_stamps'] = $this->current_time_stamps;
            $db['created_at'] = $this->current_date_time;
            $db['updated_at'] = $this->current_date_time;
            DB::table('expense_heads')->insert($db);
           
        }
        return redirect()->back()->with('success',"Data Inserted successfully.");
    }
    function update_expense_head(Request  $request, $id, $timestamp)
    {
        $page_data = get_current_page_data();
        $results = $this->get_results('expense_heads','name',$this->row_limit);
        $page_data['row'] = $this->get_result_row('expense_heads',['id'=>$id, 'time_stamps'=>$timestamp]);
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'name' => 'required',
            ]);
            $status = ($post_data['status']==1) ? $post_data['status'] : 0 ;

            $db['name'] = $post_data['name'];
            $db['status'] = $status;
            $this->update_result_row('expense_heads',['id'=>$id, 'time_stamps'=>$timestamp], $db);
            return redirect('account/master/manage-expense-head')->with('success',"Data Update successfully.");
        }
        else
        {
             return view('account/master/manage_expense_head',['results'=>$results,'page_data'=>$page_data, 'id'=>$id,'timestamp'=>$timestamp]);
        }
    }

    function delete_expense_head(Request $request, $id, $timestamp)
    {
        $this->update_result_row('expense_heads',['id'=>$id, 'time_stamps'=>$timestamp], ['status'=>2]);
        return redirect('account/master/manage-expense-head')->with('sucess',"Data deleted sucessfully.");

    }
}
