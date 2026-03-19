<?php

namespace App\Http\Controllers\Admin\Transactions;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Admin\Expense;
use App\Models\{
    ExpenseHead,
};

class ExpenseController extends Controller
{
    function manage_expense($type)
    {
        if($type=='hospital' || $type=='pharmacy')
        {
            $page_data = get_current_page_data();
            // $page_data['expenses'] = Expense::where(['expense_for'=>$type])->get();
            $page_data['expenseHeads'] = ExpenseHead::where('status',1)->get();
            $from_date = date("Y-m-d 00:00:00", strtotime(date('d-m-Y')));
            $to_date = date("Y-m-d 23:59:59", strtotime(date('d-m-Y')));
            $page_data['expenses'] = Expense::where(['expense_for'=>$type])->whereBetween('created_at',[$from_date,$to_date])->get();
            return view('admin/transaction/manage_expense',['page_data'=>$page_data,'type'=>$type]);
        }
    }
    function store_expense(Request $request,$type)
    {
        if($type=='hospital' || $type=='pharmacy')
        {
            if($post_data = $request->post())
            {
                $type_code = ($type=='hospital') ? 'HVOC' : 'PVOC';
                $voucher_no = get_today_order_id($type_code, 'expenses');
                $request->validate([
                    'expense_head_id' =>"required",
                    'narration' =>"required",
                    'date' =>'required',
                    'amount' => 'required',
                ]);
                // variable for insert data
                $timestamps  = time();
                // insert data
                $db = new Expense;
                $db->expense_for = $type;
                $db->voucher_no = $voucher_no;
                $db->expense_head_id = $post_data['expense_head_id'];
                $db->expense_head_name = get_expense_head_by_id($post_data['expense_head_id'])->name;
                $db->narration = $post_data['narration'];
                $db->date = $post_data['date'];
                $db->amount = $post_data['amount'];
                $db->account_no = @$post_data['account_no'];
                $db->remarks = $post_data['remarks'];
                $db->payment_mode = @$post_data['payment_mode'];
                $db->bank_id = @$post_data['bank_id'];
                $db->cheque_date = @$post_data['cheque_date'];
                $db->check_number = @$post_data['check_number'];
                $db->online_payment_type_id = @$post_data['online_payment_type_id'];
                $db->online_card_number = @$post_data['online_card_number'];
                $db->online_bank_id = @$post_data['online_bank_id'];
                $db->online_reference_no = @$post_data['online_reference_no'];
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->center_code = Auth()->User()->center_code;
                $db->timestamp = $timestamps;
                $db->save();
                $other_url = $type.'-expense-slip/'.$db->id.'/'.$timestamps;
                return redirect()->back()->with(['success'=>ucfirst($type).' Expense Added Added Successfully.','other_url'=>$other_url]);
            }
        }
    }
    function expense_slip($type,$id,$timestamps)
    {
        if($type=='hospital' || $type=='pharmacy')
        {
            $page_data = get_current_page_data();
            $page_data['expense'] = Expense::where(['expense_for'=>$type,'id'=>$id,'timestamp'=>$timestamps])->first();
            return view('admin/transaction/expense_slip',['page_data'=>$page_data,'type'=>$type]);
        }
    }
    function expense_update(Request $request, $type,$id,$timestamps)
    {
        if($type=='hospital' || $type=='pharmacy')
        {
            $page_data['expenseHeads'] = ExpenseHead::where('status',1)->get();
            $page_data['expenses'] = Expense::where(['expense_for'=>$type])->get();
            $row =  Expense::where(['expense_for'=>$type,'id'=>$id,'timestamp'=>$timestamps])->first();
            if($post_data = $request->post())
            {
                // validation
                $request->validate([
                    'narration' =>"required",
                    'date' =>'required',
                    'amount' => 'required',
                ]);
                // updat data
                $db['expense_for'] = $type;
                $db['narration'] = $post_data['narration'];
                $db['date'] = $post_data['date'];
                $db['amount'] = $post_data['amount'];
                $db['account_no'] = @$post_data['account_no'];
                Expense::where(['expense_for'=>$type,'id'=>$id,'timestamp'=>$timestamps])->update($db);
                $other_url = $type.'-expense-slip/'.$id.'/'.$timestamps;
                return redirect('admin/transaction/expenses/manage-'.$type.'-expense')->with(['success'=>ucfirst($type).' Expense Added Added Successfully.','other_url'=>$other_url]);
            }
            else
            {
                return view('admin/transaction/manage_expense',['page_data'=>$page_data,'type'=>$type,'row'=>$row,'id'=>$id,'timestamps'=>$timestamps]);
            }
        }
    }
    function search_expanse(Request $request, $type)
    {
        if($post_data = $request->post())
        {
            $page_data = get_current_page_data();
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Expense::query();
            if($post_data['user_id']!=null)
            {
                $query->where(['created_by_id'=>$post_data['user_id']]);
            }
            if($post_data['expense_head_id']!=null)
            {
                $query->where(['expense_head_id'=>$post_data['expense_head_id']]);
            }
            $page_data['expenses'] = $query->where(['expense_for'=>$type])->whereBetween('created_at',[$from_date,$to_date])->get();
            $page_data['expenseHeads'] = ExpenseHead::where('status',1)->get();
            return view('admin/transaction/manage_expense',['page_data'=>$page_data,'type'=>$type,'post_data'=>$post_data]);
        }
    }
}
