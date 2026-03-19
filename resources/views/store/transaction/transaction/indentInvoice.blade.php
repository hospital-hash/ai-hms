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
                            <img src="{{ url(website_setting()->assets.'/qr_code/storeIndent/'.$page_data['indent']->qr_code)}}"  style="height: 70px; width: auto; margin-top: 5px;">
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
                            Intra {{$page_data['indent']->issue_type}} Issue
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
                    <td width="30%" >: {{$page_data['indent']->date_of_request}}<td>
                    <td width="20%" >Issue No.<td>
                    <td width="30%" >: {{$page_data['indent']->request_no}}<td>
                </tr>
                <tr>
                    <td width="20%" >From Department<td>
                    <td width="30%" >: {{$page_data['indent']->intra_store_name}}<td>
                    <td width="20%" >Reference No.<td>
                    <td width="30%" >: {{$page_data['indent']->refrance_no}}<td>
                </tr>
                <tr>
                    <td width="20%" >Created By<td>
                    <td width="30%" >: {{$page_data['indent']->issue_by_name}}<td>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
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
            @foreach($page_data['indent_cart'] as $item)
            
                <tr class="odd gradeX">
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$i++}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->item_name}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->approve_qty}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{get_store_grn_batch_by_item_id($item->item_id)->ptr_amt}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->approve_qty * get_store_grn_batch_by_item_id($item->item_id)->ptr_amt}}</td>
                    
                </tr>
                @endforeach
            </tbody>
        <table>
</body>
</html>