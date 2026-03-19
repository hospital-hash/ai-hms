<?php error_reporting(0);?>
<!DOCTYPE html>
<html>
    <title>{{website_setting()->title}} || {{$page_data['page_title']}}</title>
<style>
    body
    {
        font-size:15px;
    }
/* table, 
{
    border:1px solid #000000";
    cellspacing:0;
    width:100%
} */
</style>
<?php error_reporting(0)?>
<body>
        <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
            <tbody>
                <tr>
                    <td colspan="5" style=" border-bottom:1px solid #000000;">
                        <div class="logo-sec">
                            <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/receipt_header.png"  style="height: 70px; width: auto; margin-top: 5px;">
                        </div>
                    </td>
                    <td colspan="2"  style=" border-bottom:1px solid #000000;">
                        <div class="logo-sec">
                            <img src="{{ url(website_setting()->assets.'/qr_code/storeIndentReceive/'.$page_data['indentRec']->qr_code)}}"  style="height: 70px; width: auto; margin-top: 5px;">
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style=" border-bottom:1px solid #000000;">
                        
                    </td>
                    <td style=" border-bottom:1px solid #000000;"></td>
                    <td style=" border-bottom:1px solid #000000;"></td>
                    <td style=" border-bottom:1px solid #000000;">
                        <span style="font-size:30px;">
                            Indent Receive
                        </span>
                    </td>
                    <td style=" border-bottom:1px solid #000000;"></td>
                    <td style=" border-bottom:1px solid #000000;"></td>
                    <td style=" border-bottom:1px solid #000000;">
                    
                    </td>
                </tr>
                <tr>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                </tr>
                <tr>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                </tr>
                <tr>
                    <td width="20%" >Date of Request.<td>
                    <td width="30%" >: {{$page_data['indentRec']->date_of_request}}<td>
                    <td width="20%" >Date of Receive<td>
                    <td width="30%" >: {{$page_data['indentRec']->created_at}}<td>
                    
                </tr>
                <tr>
                    <td width="20%" >PR No.<td>
                    <td width="30%" >: {{$page_data['indentRec']->indent_pr_no}}<td>
                    <td width="20%" >Receive No.<td>
                    <td width="30%" >: {{$page_data['indentRec']->receive_no}}<td>
                </tr>
                <tr>
                    <td width="20%" > Department<td>
                    <td width="30%" >: {{$page_data['indentRec']->store_name}}<td>
                    <td width="20%" >Created By<td>
                    <td width="30%" >: {{$page_data['indentRec']->created_by_name}}<td>
                </tr>
            </tbody>
        </table>
        <table class="table" style=" width:100%;">
            <thead>
                <tr class="">
                    <th style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;"> Sr. No	 </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Item </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Qty </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> PTR </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Total Amount </th>
                </tr>
            </thead>
            <tbody>
            @foreach($page_data['indentRecCart'] as $item)
            
                <tr class="odd gradeX">
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$i++}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->item_name}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->receive_qty}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{get_store_grn_batch_by_item_id($item->item_id)->ptr_amt}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->receive_qty * get_store_grn_batch_by_item_id($item->item_id)->ptr_amt}}</td>
                    
                </tr>
                @endforeach
            </tbody>
        <table>
</body>
</html>