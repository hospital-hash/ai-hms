<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class GlobalChildControllerforJquery extends Controller
{
    function get_batch_by_item(Request $request)
    {
        $output = '';
        $data = $request->all();
        $items = DB::table('ph_grn_batches')->where(['item_id'=>$data['item_id']])->get();
        $output .= '
            <table class="table table-striped table-hover full-width"  style="display: inline-block;  overflow: auto;">
            <thead>
                <tr class="theade_tr_style">
                    <th nowrap> Sr.No.</th>
                    <th nowrap> Item Name </th>
                    <th nowrap> Batch </th>
                    <th nowrap> Unit </th>
                    <th nowrap> Category </th>
                    <th nowrap> MRP </th>
                    <th nowrap> Sale Rs </th>
                    <th nowrap> SysQty. </th>
                    <th nowrap> Exp Date </th>
                    <th nowrap> PTR </th>
                </tr>
            </thead>
            <tbody>';
            $i=1;
            if($items){
            foreach($items as $item){
                if($data['itemFor']=='purchase')
                {
                    $checkQuantity = true;
                }
                else
                {
                    $checkQuantity = $item->loose_qty>0;
                }
                if($checkQuantity){
                    // $date = date('Y-m-d').' 00:00:00';
                    // $current_date = date("Ym", strtotime($date));
                    // $exp_date = date("Ym", strtotime($item->expiry_date));
                    // if($exp_date>$current_date){
                    $current_date = date('Y-m-d');
                    $exp_last_day = date("Y-m-t", strtotime($item->expiry_date . '-01'));

                    if($exp_last_day >= $current_date){
            $output .= '
                <tr class="odd gradeX">
                    <td>'.$i++.'</td>
                    <td nowrap><a href="javascript:void(0)" class="get_batch_row" 
                    data-batch_id="'.$item->id.'" 
                    data-item_id="'.$item->item_id.'"
                    data-itemFor="'.@$data['itemFor'].'"
                    data-item_name="'.$item->item_name.'"
                    data-batch_no="'.$item->batch_no.'"
                    data-item_unit="'.$item->unit.'"
                    data-batch_mrp="'.$item->mrp.'"
                    data-batch_sale_rs="'.$item->sale_rs.'"
                    data-sys_qty="'.$item->loose_qty.'"
                    data-expiry_date="'.$item->expiry_date.'"
                    data-ptr="'.$item->ptr.'"
                    >'.$item->item_name.'</a></td>
                    <td nowrap>'.$item->batch_no.'</td>
                    <td nowrap>'.$item->unit.'</td>
                    <td nowrap>'.$item->category.'</td>
                    <td nowrap>'.$item->mrp.'</td>
                    <td nowrap>'.$item->sale_rs.'</td>
                    <td nowrap>'.$item->loose_qty.'</td>
                    <td nowrap>'.$item->expiry_date.'</td>
                    <td nowrap>'.$item->ptr.'</td>
                    
                </tr>
                ';
            } } } }else{
            $output .= '
                <tr class="odd gradeX">
                    <td colspan="9">No Data Found!!!</td>
                </tr>
            ';
            }
            $output .= '
            </tbody>
        </table>';
        echo $output;
    }   
}
?>
<script  src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>   
    $(document).ready(function(){
        $('.get_batch_row').click(function(){
            $batch_id = $(this).attr('data-batch_id');
            $item_id = $(this).attr('data-item_id');
            $item_name = $(this).attr('data-item_name');
            $batch_no = $(this).attr('data-batch_no');
            $batch_mrp = $(this).attr('data-batch_mrp');
            $item_unit = $(this).attr('data-item_unit');
            $batch_sale_rs = $(this).attr('data-batch_sale_rs');
            $sys_qty = $(this).attr('data-sys_qty');
            $expiry_date = $(this).attr('data-expiry_date');
            $ptr = $(this).attr('data-ptr');
            $('.batch_no').val($batch_no);
            $('.batch_id').val($batch_id);
            $('.exp_date').val($expiry_date);
            $('.item_mrp').val($batch_mrp);
            $('.item_sale_rs').val($batch_sale_rs);
            $('.item_ptr').val($ptr);
            $('.show_items').hide();
            $('.item_sys_qty').val($sys_qty);
        });
    });
</script>


