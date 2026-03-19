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
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="" id="issue_to_patient" autocomplete="off" class="submit_form">
                            @csrf
                            <div class="row">
                                <div class="form-group row">
                                    <label class=" col-lg-2  col-lg-2 control-label">Receipt No  </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control" name="receipt_no" id="receipt_no" value="<?php echo 'UNI'.time();?>" readonly required>
                                    </div>
                                    <label class=" col-lg-2  col-lg-2 control-label">Bill Date   
                                    </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input type="text" class="form-control" name="bill_date" readonly="readonly" id="bill_date" placeholder="Item Code " required="required" value="<?php echo date('d-m-Y',time()); ?>">
                                    </div>
                                    <label class=" col-lg-2  col-lg-2 control-label">UHID   
                                    </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control uhid" readonly="readonly"  name="uhid" id="uhid">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class=" col-lg-2  col-lg-2 control-label">IPID  </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input type="text" class="form-control ipid" required name="ipid" id="ipid" value="">
                                        <div class="ipd_list" style="margin-left: -32px; width:186px;"></div>
                                    </div>
                                    <label class=" col-lg-2  col-lg-2 control-label">Patient  </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control ipd_patient_name" name="ipd_patient_name " id="ipd_patient_name"  readonly="readonly">
                                    </div>
                                    <label class=" col-lg-2  col-lg-2 control-label">Patient Addr   
                                    </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control local_address" readonly="readonly" name="local_address" id="local_address">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class=" col-lg-2  col-lg-2 control-label">Doctor  </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control doctor_name" name="doctor_name" id="doctor_name"  readonly="readonly">
                                    </div>
                                    <label class=" col-lg-2  col-lg-2 control-label">TPA Company   
                                    </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control company_name" readonly="readonly" name="company_name" id="company_name">
                                    </div>
                                    <label class=" col-lg-2  col-lg-2 control-label">Ward  
                                    </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control ward_name" readonly="readonly" name="ward_name" id="ward_name">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class=" col-lg-2  col-lg-2 control-label">User  </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control" name="doctor_name" id="doctor_name"  readonly="readonly" value="{{Auth()->user()->name}}">
                                    </div>
                                    <label class=" col-lg-2  col-lg-2 control-label">Store  
                                    </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <select name="intra_store_id" id="intra_store_id" class="select_class">
                                            <option value="">~~ Select One ~~</option>
                                            @foreach($results as $result)
                                            <option value="{{$result->intra_store_id}}">{{ph_intra_stores_by_id($result->intra_store_id)->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                            </div>
                            <br>
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th> Sr No	 </th>
                                            <th> Item </th>
                                            <th> Unit </th>
                                            <th> Category </th>
                                            <th> Batch </th>
                                            <th> Exp Date </th>
                                            <th>MRP </th>
                                            <th> Pack Qty </th>
                                            <th> Loose Qty </th>
                                            <th> SGST</th>
                                            <th> CGST </th>
                                            <th> Tax Amt </th>
                                            <th> Amt </th>
                                            <th>  </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="odd gradeX">
                                            <td>1</td>
                                            <td>
                                                <input type="text" name="sale_item_name" autocomplete="off" id="sale_item_name" class=" form-control pharmacy_purchase_sale_input intra_store_item_name" style="width:250px;">
                                                <input type="hidden" name="item_id" id="item_id" class=" form-control pharmacy_purchase_sale_input item_id">
                                            </td>
                                            <td>
                                                <input type="text" name="item_unit" id="item_unit" class="form-control  pharmacy_purchase_sale_input item_unit" readonly style="width:35px">
                                            </td>
                                            <td>
                                                <input type="text" name="item_category" id="item_category" class="form-control pharmacy_purchase_sale_input item_category" readonly style="width: 75px;">
                                            </td>
                                            <td>
                                                <input type="text" name="batch_no" id="batch_no" class="form-control pharmacy_purchase_sale_input batch_no" style="width: 75px;"  readonly>
                                                <input type="hidden" name="batch_id" class="batch_id">
                                            </td>
                                            <td>
                                                <input type="text" name="exp_date" id="exp_date" class="form-control pharmacy_purchase_sale_input exp_date" placeholder="DD/YYYY" required style="width: 143px;" readonly>
                                            </td>
                                            <td>
                                                <input type="text" name="item_mrp" id="item_mrp" class="form-control pharmacy_purchase_sale_input item_mrp" placeholder="MRP" readonly>
                                            </td>
                                            
                                            <td>
                                                <input type="hidden" value="" class="item_sys_qty" id="item_sys_qty">
                                                <input type="text" name="pack_quantity" id="store_pack_quantity" class="form-control pharmacy_purchase_sale_input store_pack_quantity" placeholder="Pack Qty">
                                            </td>
                                            <td>
                                                <input type="hidden"  class="form-control pharmacy_purchase_sale_input item_loose_qty">
                                                <input type="text" name="loose_quantity" id="store_loose_quantity" class="form-control pharmacy_purchase_sale_input store_loose_quantity" placeholder="Loose Qty">
                                            </td>
                                            <td>
                                                <input type="text" name="item_sgst" id="item_sgst" class="form-control pharmacy_purchase_sale_input item_sgst" placeholder="0" readonly style="width:35px">
                                            </td>
                                            <td>
                                                <input type="text" name="item_cgst" id="item_cgst" class="form-control pharmacy_purchase_sale_input item_cgst" placeholder="0" readonly style="width:35px">
                                            </td>
                                            <td>
                                                <input type="text" name="sale_tax_amt" id="sale_tax_amt" class="form-control pharmacy_purchase_sale_input sale_tax_amt" placeholder="0" readonly >
                                            </td>
                                            <td>
                                                <input type="text" name="sale_item_amount" id="sale_item_amount" class="form-control pharmacy_purchase_sale_input sale_item_amount" placeholder="0" readonly>
                                            </td>
                                            <td>
                                                <input type="hidden" name="store_id" class="store_id" required>
                                                <input type="submit" name="add_btn" id="add_btn" class="btn btn-info m-r-20" value="Add">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="col-md-6 intra_store_items">
                                </div>
                            </div>
                            <br><br>
                            <div class="show_issue_item">
                                <?php
                                    $issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_session_carts')->where(['session_id'=>Session::get('issue_to_patient_session_id')])->get();
                                    if(count($issue_to_patient_carts)>0){ $i=1;
                                        $base_amt = 0; $tax_amt = 0; $round_of = 0; $net_amount = 0;
                                ?>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width">
                                        <thead>
                                            <tr class="theade_tr_style">
                                                <th> Sr No	 </th>
                                                <th> Item </th>
                                                <th> Unit </th>
                                                <th> Category </th>
                                                <th> Batch </th>
                                                <th> Exp Date </th>
                                                <th> MRP </th>
                                                <th> Loose Qty </th>
                                                <th> SGST</th>
                                                <th> CGST </th>
                                                <th> Tax Amt </th>
                                                <th> Amt </th>
                                                <th>  </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($issue_to_patient_carts as $issue_to_patient_cart)
                                            @php
                                                @$base_amt += $issue_to_patient_cart->sale_item_amount;
                                                @$tax_amt += $issue_to_patient_cart->sale_tax_amt;
                            
                                            @endphp
                                            <tr class="odd gradeX">
                                                <td>{{$i++}}</td>
                                                <td>{{$issue_to_patient_cart->item_name}}</td>
                                                <td>{{$issue_to_patient_cart->item_unit}}</td>
                                                <td>{{$issue_to_patient_cart->item_category}}</td>
                                                <td>{{$issue_to_patient_cart->batch_no}}</td>
                                                <td>{{$issue_to_patient_cart->exp_date}}</td>
                                                <td>{{$issue_to_patient_cart->item_mrp}}</td>
                                                <td>{{$issue_to_patient_cart->loose_quantity}}</td>
                                                <td>{{$issue_to_patient_cart->item_sgst}}</td>
                                                <td>{{$issue_to_patient_cart->item_cgst}}</td>
                                                <td>{{$issue_to_patient_cart->sale_tax_amt}}</td>
                                                <td>{{$issue_to_patient_cart->sale_item_amount}}</td>
                                                <td>
                                                    <a href="javascript:void(0)" class="btn btn-info m-r-20 remove_issue_item" data-id="{{$issue_to_patient_cart->id}}" >Delete</a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <?php }
                                    $total_net_amt = @$base_amt + @$tax_amt;
                                ?>
                                <br><br>
                                </form>
                               
                                <div class="row">
                                    <div class="form-group row">
                                        <div class=" col-lg-8  col-lg-8"></div>
                                        <label class=" col-lg-2  col-lg-2 control-label">Base Amount  </label>
                                        <div class=" col-lg-2  col-lg-2">
                                            <input class="form-control" name="base_amount" id="base_amount" readonly required value="{{(is_float(@$base_amt)) ? @$base_amt : @$base_amt.'.00'}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class=" col-lg-8  col-lg-8"></div>
                                        <label class=" col-lg-2  col-lg-2 control-label">Tax Amount  </label>
                                        <div class=" col-lg-2  col-lg-2">
                                            <input class="form-control" name="tax_amount" id="tax_amount" readonly required value="{{(is_float(@$tax_amt)) ? @$tax_amt : @$tax_amt.'.00'}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class=" col-lg-8  col-lg-8"></div>
                                        <label class=" col-lg-2  col-lg-2 control-label">Round off  </label>
                                        <div class=" col-lg-2  col-lg-2">
                                            <input class="form-control" name="round_of" id="round_of" readonly required value="{{substr($total_net_amt, 2)}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class=" col-lg-8  col-lg-8"></div>
                                        <label class=" col-lg-2  col-lg-2 control-label">Net Amount  </label>
                                        <div class=" col-lg-2  col-lg-2">
                                            <input class="form-control" name="net_amount" id="net_amount" readonly required value="{{(is_float(@$total_net_amt)) ? @$total_net_amt : @$total_net_amt.'.00'}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <form method="post" action="{{url('pharmacy/transaction/intra-store/store-issue-to-patient')}}" id="" autocomplete="off" class="submit_form">
                            @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <div class=" col-lg-9  col-lg-9"></div>
                                        <label class=" col-lg-1  col-lg-1 control-label"> </label>
                                        <div class=" col-lg-2  col-lg-2">
                                            <input type="hidden" name="ipid" class="ipid" required>
                                            <input type="hidden" name="uhid" class="uhid" required>
                                            <input type="hidden" name="store_id" class="store_id" required>
                                            <button type="reset" style="float:right;" class="btn btn-info m-r-20">Reset</button>
                                            <button type="submit" class="btn btn-info m-r-20" style="float:right;">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
@endsection()
