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
                        <form method="post" action="{{url('pharmacy/transaction/intra-store/store-return-from-patient')}}" autocomplete="off" class="submit_form">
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
                                        <input class="form-control uhid" readonly="readonly"  name="uhid" id="uhid" placeholder="UHID" >
                                    </div>
                                </div>
                                <div class="form-group row">
                                    
                                    <label class=" col-lg-2  col-lg-2 control-label">IPID  </label>
                                    <div class=" col-lg-2  col-lg-2">
                                    <input type="text" class="form-control ipid" required name="ipid" id="ipid" placeholder="IPID"  value="">
                                    <div class="ipd_list"></div>
                                    </div>
                                    <label class=" col-lg-2  col-lg-2 control-label">Patient  </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control ipd_patient_name" name="ipd_patient_name " id="ipd_patient_name"  readonly="readonly" placeholder="Patient Name">
                                    </div>
                                    <label class=" col-lg-2  col-lg-2 control-label">Patient Addr   
                                    </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control" readonly="readonly" name="patient_addr" id="patient_addr" placeholder="Patient Address" >
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class=" col-lg-2  col-lg-2 control-label">Store  
                                    </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <select name="intra_store_id" id="return_intra_store_id" class="select_class">
                                            <option value="">~~ Select One ~~</option>
                                            @foreach($results as $result)
                                            <option value="{{$result->intra_store_id}}">{{ph_intra_stores_by_id($result->intra_store_id)->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <label class=" col-lg-2  col-lg-2 control-label">Doctor  </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control doctor_code" name="doctor_code" id="doctor_code"  readonly="readonly" placeholder="Doctor Name">
                                    </div>
                                    <label class=" col-lg-2  col-lg-2 control-label">TPA Company   
                                    </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control" readonly="readonly" name="company_name" id="company_name" placeholder="Company Name" >
                                    </div>
                                    
                                </div>
                                
                            </div>
                            <br>
                            <div class="show_issue_item">
                                
                            </div>
                            <div class="row">
                                <div class="form-group row">
                                    <div class=" col-lg-8 col-lg-8"></div>
                                    <label class=" col-lg-2  col-lg-2 control-label">Gross Amount  </label>
                                    <div class=" col-lg-2  col-lg-2">
                                        <input class="form-control" name="gross_amt" id="gross_amt" readonly value="">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class=" col-lg-8 col-lg-8"></div>
                                    <label class=" col-lg-2 col-lg-2 control-label">Tax Amount  </label>
                                    <div class=" col-lg-2 col-lg-2">
                                        <input class="form-control" name="tax_amount" id="tax_amount" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class=" col-lg-8  col-lg-8"></div>
                                    <label class=" col-lg-2 col-lg-2 control-label">Round off  </label>
                                    <div class=" col-lg-2 col-lg-2">
                                        <input class="form-control" name="round_of" id="round_of" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class=" col-lg-8 col-lg-8"></div>
                                    <label class="col-lg-2 col-lg-2 control-label">Net Amount  </label>
                                    <div class=" col-lg-2 col-lg-2">
                                        <input class="form-control" name="net_amount" id="net_amount" readonly >
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class=" col-lg-8 col-lg-8"></div>
                                    <label class=" col-lg-2 col-lg-2 control-label"> </label>
                                    <div class=" col-lg-2 col-lg-2">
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
