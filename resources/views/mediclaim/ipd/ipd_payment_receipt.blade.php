@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')

<?php 
if($transaction->debit_amount==0)
{ 
    $tds_amount = ($transaction->credit_amount * $transaction->tds_percnet)/100;
    $amount = $transaction->credit_amount - $tds_amount; 
    // $amount = $transaction->credit_amount;
    $receipt_type = "Cash Receipt";
}
if($transaction->credit_amount==0)
{
    
    $amount = $transaction->debit_amount;
    $receipt_type = "Refund Receipt";
} ?>
@section('headerTitle', $receipt_type)
<?php error_reporting(0);?>
<style>
/* table, 
{
    border:1px solid #000000";
    cellspacing:0;
    width:100%
} */
</style>
    <table class="table" style=" width:100%;">
        <tbody>        
            <!-- <tr>
                <td width="25%" >Receipt No<td>
                <td width="25%" >: {{$transaction->receipt_no}}<td>
                <td width="25%" >Date<td>
                <td width="25%" >: {{$transaction->created_at}}<td>
            </tr> -->
            <tr>
                <td width="25%">Receipt No</td>
                <td width="25%">: {{$transaction->receipt_no}}</td>
                <td width="25%">Date</td>
                <td width="25%">: {{$transaction->created_at}}</td>
            </tr>
            <tr>
                <td width="25%">UHID</td>
                <td width="25%">: {{$result->member_code}}</td>
                <td width="25%">IPID</td>
                <td width="25%">: {{$result->ip_id}}</td>
            </tr>
            <tr>
                <td width="25%">Patient Name</td>
                <td width="25%">: {{ucwords(get_patlent_selected_rows_by_patient_code($result->member_code)->title.' '.get_patlent_selected_rows_by_patient_code($result->member_code)->first_name.' '.get_patlent_selected_rows_by_patient_code($result->member_code)->middle_name.' '.get_patlent_selected_rows_by_patient_code($result->member_code)->last_name)}}</td>
                <td width="25%">Age</td>
                <td width="25%">: {{get_patlent_selected_rows_by_patient_code($result->member_code)->age}}</td>
            </tr>
            <tr>
                <td width="25%">Company </td>
                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}</td>
                <td width="25%">Patient Type</td>
                <td width="25%">: N/A</td>
            </tr>
            <tr>
                <td width="25%">Occuption</td>
                <td width="25%">: </td>
                <td width="25%">Marital Status</td>
                <td width="25%">: </td>
            </tr>
            <tr>
                <td width="25%">Address</td>
                <td width="25%" colspan="3">: {{get_patlent_selected_rows_by_patient_code($result->member_code)->local_address}}</td>
                
            </tr>
            <tr>
                <td width="25%">Mobile 1</td>
                <td width="25%">: {{get_patlent_selected_rows_by_patient_code($result->member_code)->mobile}}</td>
                <td width="25%">Mobile 2</td>
                <td width="25%">: {{$result->other_mobile}}</td>
            </tr>
            <tr>
                <td width="25%">Ref Letter No</td>
                <td width="25%">: {{$result->ref_letter_no}}</td>
                <td width="25%">Patient ID Card</td>
                <td width="25%">: {{$result->id_card_no}}</td>
            </tr>
        </tbody>
    </table>
    <hr>
    <table style=" width:100%;">
        <tr>
            <td colspan="4" style="float:right;" >
                <div>
                    <br>
                    <strong>Net Amount: </strong>{{$amount}}<br>
                    <strong>In Words(Rs) : {{convertnumberTowords($amount)}}</strong>
                </div>
            </td>
        </tr>
    </table>
    <div><strong>Operator :</strong>  {{$transaction->user_name}}</div>
    @endsection()