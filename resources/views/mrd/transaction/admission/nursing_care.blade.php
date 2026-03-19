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
            <form action="{{url('mrd/transaction/admission/nursing-care/'.$page_data['ipdConsultation']->appointment_number)}}" method="post">
                @csrf()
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
                    <div class="form-group row">
                        <div class="col-lg-4 col-md-4">
                            <a href="{{url('ipd/ipd-services/nursing')}}" class="btn btn-info m-r-20 ipd_patient">IPD Services</a>
                            <a href="{{url('mrd/transaction/admission/nursing-patients')}}" class="btn btn-info m-r-20 ipd_patient">My Patients</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="bp">BP  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="bp" id="bp">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="pulse">Pulse  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="pulse" id="pulse">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="temperature">Temperature  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="temperature" id="temperature">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="weight">Weight  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="weight" id="weight">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="sugar">Sugar  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="sugar" id="sugar">
                                </div>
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
                                            <th> Medicine Name </th>
                                            <th> Formula </th>
                                            <th> Dosage	 </th>
                                            <th> Days </th>
                                            <th> Quantity </th>
                                            <th> Special Instruction </th>
                                            <th> Remarks </th>
                                            <th> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart_tbody">
                                        <tr class="odd gradeX">
                                            
                                            <td>1</td>
                                            <td>
                                                <input type="text" name="item_name" autocomplete="off" autofill="off" id="item_name" value="{{$qry->item_name}}" class=" form-control pharmacy_purchase_sale_input item_name" style="width:200px;" data-itemFor="nursing_care">
                                                <input type="hidden" name="item_id" id="item_id" class=" form-control pharmacy_purchase_sale_input item_id" value="{{$qry->item_id}}">
                                            </td>
                                            <td>
                                                <input type="text" style="width:250px;" name="generic_name" id="generic_name" class=" form-control pharmacy_purchase_sale_input generic_name" readonly>
                                            </td>
                                            <td>
                                            <select name="dosage" id="dosage" class="select_class dosage">
                                                <option value="">~~ Select One ~~</option>
                                                <option value="OD">OD</option>
                                                <option value="BD">BD</option>
                                                <option value="TDS">TDS</option>
                                                <option value="SOS">SOS</option>
                                                <option value="AC">AC</option>
                                                <option value="DC">DC</option>
                                            </select>
                                            </td>
                                            <td><input type="text" name="days" id="days" class="form-control allow_only_mobile_number"></td>
                                            <td><input type="text" name="quantity" id="quantity" class="form-control allow_only_mobile_number"></td>
                                            <td>
                                                <select name="special_instruction" id="special_instruction" class="select_class special_instruction">
                                                    <option value="">~~ Select One ~~</option>
                                                    <option value="Instruction_1">BEFORE MEAL </option>
                                                    <option value="Instruction_2">AFTER MEAL </option>
                                                    <option value="Instruction_3">AT BED TIME </option>
                                                    <option value="Instruction_4">ONE HOUR BEFORE FOOD </option>
                                                    <option value="Instruction_5">HALF HOUR BEFORE FOOD </option>
                                                    <option value="Instruction_5">EMPTY STOMACH  </option>
                                                </select>
                                            </td>
                                            <td><input type="text" name="remarks" id="remarks" class="form-control"></td>
                                            <td><button type="button" href="javascript:void(0)" class="btn btn-info m-r-20" id="submitCart">Add</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="col-md-4 show_items">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="cart show_cart_item table-scrollable">
                        <?php 
                            $grn_session_cart = Session::get('grn_session_cart');
                            $get_grn_session_carts = DB::table('ph_grn_purchase_session_carts')->where(['cart_session_id'=>$grn_session_cart])->orderBy('id','DESC')->get();
                            if(count($get_grn_session_carts)>0)
                            {
                        ?>
                                <table class="table table-striped table-hover full-width"
                                id="example4" style="width:100%;">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Item </th>
                                        <th nowrap> Formula </th>
                                        <th nowrap> Dosage </th>
                                        <th nowrap> Days </th>
                                        <th nowrap> Quantity </th>
                                        <th nowrap> Special Instruction </th>
                                        <th nowrap> Remarks </th>
                                        <th nowrap> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php 
                                $i=1;
                                foreach($get_grn_session_carts as $get_grn_session_cart){
                            ?>
                                    <tr class="odd gradeX">
                                        <td>{{$i++}}</td>
                                        <td nowrap>{{$get_grn_session_cart->item_name}}</td>
                                        <td nowrap>{{get_ph_item_master($get_grn_session_cart->item_id)->ph_generic_name}}</td>
                                        <td>{{$get_grn_session_cart->dosage}}</td>
                                        <td>{{$get_grn_session_cart->days}}</td>
                                        <td>{{$get_grn_session_cart->item_grn_qty}}</td>
                                        <td>{{$get_grn_session_cart->special_instruction}}</td>
                                        <td>{{$get_grn_session_cart->remarks}}</td>
                                        <td nowrap>
                                            <!-- <a href="{{url('pharmacy/transaction/purchase/edit-pharmacy-grn-session-cart-item/'.$get_grn_session_cart->id)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a> -->
                                            <a href="{{url('pharmacy/transaction/purchase/'.$get_grn_session_cart->id.'/remove_grn_session_cart')}}" class="btn btn-danger btn-xs remove_grn_session_cart" data-cartid="{{$get_grn_session_cart->id}}" onclick="return confirm('want to delete!')"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php }?>
                                    
                                </tbody>
                            </table>
                        <?php }?>
                    <!-- session services close -->
                </div>
            </div>
            <br><br>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">
                           
                            <!-- <label class="col-lg-2 col-md-2 control-label">Remarks  </label>
                            <div class="col-lg-6 col-md-6">
                                <input type="text" class="form-control" name="remarks" id="remarks"  value="">
                                <div class="ipd_list"></div>
                            </div> -->
                            <div class="col-lg-10 col-md-10"> </div>
                            <div class="col-lg-2 col-md-2"> 
                                <button type="submit" class="btn btn-info m-r-20" name="submit">Submit</button>
                                <button type="submit" class="btn btn-info m-r-20" name="submit" value="reset">Reset</button>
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
@endsection()