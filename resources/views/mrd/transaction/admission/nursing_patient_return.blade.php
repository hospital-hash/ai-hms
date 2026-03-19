@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <!-- open patient information  -->
        <div class="row">    
            <?php error_reporting(0);?>
            <form action="{{url('pharmacy/transaction/intra-store/store-return-from-patient')}}" method="post">
                @csrf()
                <input type="hidden" name="source" value="nursing">
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_uhid" name="uhid"  id="uhid" readonly value="{{$page_data['ipdConsultation']->member_code}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" 
                                class="form-control get_ipid_patient_on_key_up" 
                                name="ipid" 
                                id="ipid" 
                                readonly
                                autocomplete="off" 
                                data-url="{{url('get_ipid_patient_on_key_up')}}" 
                                value="{{$page_data['ipdConsultation']->ip_id}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label"><div class="return_response_msg"></div> </label>
                            
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_patient_name" name="ipd_patient_name" value="{{$page_data['ipdConsultation']->patient_full_name}}"  id="ipd_patient_name" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Gender & Age </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly value="{{$page_data['ipdConsultation']->patient_full_name}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Ward/ Bed  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ward_bed" name="ward_bed"  id="ward_bed" readonly  value="{{$page_data['ipdConsultation']->subWard->name}}/ {{$page_data['ipdConsultation']->bed->bed_number}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label" for="company_name">Company </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control company_name"  readonly value="{{$page_data['ipdConsultation']->company_name}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label" for="department_name">Department </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control department_name" value="{{$page_data['ipdConsultation']->department_name}}" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Admission Date  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control admission_date" readonly  value="{{$page_data['ipdConsultation']->created_at}}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <!-- session services open -->
                    <div class="card" >
                        <div class="card-body ">
                            <div class="table-scrollable opd_cart_list">
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th> Item Name </th>
                                            <th> Batch </th>
                                            <th> Exp	 </th>
                                            <th> PTR </th>
                                            <th> MRP </th>
                                            <th> Loose Qty </th>
                                            <th> Rtn Qty(Loose) </th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart_tbody">
                                        @forelse($page_data['ipdConsultation']['Ph_intra_store_issue_to_patient_cart'] as $cart)
                                            <tr class="odd gradeX">
                                                <td>{{++$i}}</td>
                                                <td>{{ $cart->item_name }}</td>
                                                <td>{{ $cart->batch_no }}</td>
                                                <td>{{ $cart->exp_date }}</td>
                                                <td align="right">{{ number_format($cart->item_ptr,2) }}</td>
                                                <td align="right">{{ number_format($cart->item_mrp,2) }}</td>
                                                <td align="right">{{ round($cart->loose_quantity) }}.00</td>
                                                <td>
                                                    <input type="hidden" name="total_rows" value="{{count($page_data['ipdConsultation']['Ph_intra_store_issue_to_patient_cart'])}}">
                                                    <input type="hidden" name="id_{{$i}}" id="id_{{$i}}" value="{{$cart->id}}">
                                                    <input type="hidden" name="item_unit_{{$i}}" id="item_unit_{{$i}}" value="{{$cart->item_unit}}">
                                                    <input type="hidden" name="item_mrp_{{$i}}" id="item_mrp_{{$i}}" value="{{$cart->item_mrp}}">
                                                    <input type="hidden" name="loose_qty_{{$i}}" id="loose_qty_{{$i}}" value="{{$cart->loose_quantity}}">
                                                    <input type="text" name="return_loose_qty_{{$i}}" id="return_loose_qty_{{$i}}" class="form-control return_loose_qty allow_only_mobile_number" data-order_id="{{$i}}" value="0" style="width: 112px;" onchange="validateQuantity(this, {{$i}})">
                                                    <input type="hidden" name="return_amount_{{$i}}" id="return_amount_{{$i}}" class="return_amount" value="0">
                                                    <input type="hidden" name="item_tax_amt{{$i}}" id="item_tax_amt{{$i}}" class="item_tax_amt" value="{{$cart->sale_tax_amt}}">
                                                </td>
                                        
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8">No patient carts found for this consultation.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                <div class="col-md-4 show_items">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br><br>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">
                            <div class="col-lg-10 col-md-10"> </div>
                            <div class="col-lg-2 col-md-2"> 
                                <button type="submit" class="btn btn-info m-r-20" name="submit">Submit</button>
                                <a href="{{url('mrd/transaction/admission/nursing-patients/return')}}" class="btn btn-info m-r-20">Reset</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </form>
        </div>
        
        <!-- close ipd bill details form -->
    </div>
</div>
<!-- script code goes here -->
<script>
function validateQuantity(inputElement, index) {
  // Get the maximum allowed quantity from the hidden input
  const maxQtyElement = document.getElementById('loose_qty_' + index);
  const maxQty = parseInt(maxQtyElement.value);

  // Get the value entered by the user
  const enteredQty = parseInt(inputElement.value);

  // Check if the entered value is a valid number and not greater than the max
  if (isNaN(enteredQty) || enteredQty > maxQty || enteredQty < 0) {
    // Show an alert to the user
    get_warning_alert_msg(`Invalid quantity. The maximum allowed quantity is ${maxQty}.`)
    
    // Reset the input field to its default value (e.g., 0)
    inputElement.value = "0";
  }
}
</script>


@endsection()