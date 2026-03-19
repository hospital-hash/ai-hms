@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  '';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><a href="{{url('admin/doctor-charge-master')}}"><?php echo @$page_data['page_title'];?></a> </li>
                    <li class="active previous_btn"> > Company wise Doctor Charge</li>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <!-- open form here -->
        <form method="post" action="{{$page_data['store_url']}}">
            @csrf
            <div class="row">
                <?php error_reporting(0);?>
                <div class="col-md-12 col-sm-12">
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Company</label>
                                            <div class="col-sm-8">
                                                <?php $company = DB::table('tpa_masters')->where('id',$page_data['id'])->first();?>
                                                <input type="text" class="form-control"  value="<?php echo $company->credit_compay;?>" readonly="readonly">
                                                <input type="hidden" class="form-control" name="company_id" id="company_id" required value="<?php echo $company->id;?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Effective Date</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control mdl-textfield__input" name="effective_date"  id="date" value="<?php if(@$post_data['effective_date']){echo @$post_data['effective_date'];}else{echo date('d-m-Y',time());}?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit" class="btn btn-info m-r-20">Save</button>
                                                <a href="{{url('admin/doctor-charge-master')}}" class="btn btn-default">Back</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- close form here -->
            <div class="row btn_list">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            
                            <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                                <table class="table table-striped table-hover full-width">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th nowrap> Doctor Name	 </th>
                                            <?php 
                                                $doc_consultations = DB::table('consultation_types')->where('status',1)->get();
                                                foreach($doc_consultations as $doc_consultation){
                                            ?>
                                            <th> <?php echo $doc_consultation->name;?> <br>Fee/ Dist. Type/ Dist. Amt</th>
                                            <?php }?>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=0; if(count($results)>0){foreach($results as $result){
                                            $doctor_charge = DB::table('doctor_charge_masters')->where(['company_id'=>$page_data['id'],'member_code'=>$result->member_code])->first();?>
                                        
                                        <tr>
                                            <td>{{$i++}}</td>
                                            <td nowrap>Dr. <?php echo ucfirst($result->first_name.' '.$result->middle_name.' '.$result->last_name);?></td>
                                            
                                            <?php foreach($doc_consultations as $doc_consultation){?>
                                                <input type="hidden" name="member_code[]" value="<?php echo $result->member_code;?>">
                                                <input type="hidden" name="doc_consultations_id[]" value="<?php echo $doc_consultation->id;?>">
                                            <td>
                                                <?php 
                                                $doc_charge_mstr = DB::table('doctor_charge_masters')->where(["member_code"=>$result->member_code,"doc_consultations_id"=>$doc_consultation->id,'company_id'=>$company_id])->first();
                                                if($doc_consultation->id==1)
                                                {
                                                    $doctor_charge = 100;     $doctor_disocunt = 0;
                                                }
                                                if($doc_consultation->id==2)
                                                {
                                                    $doctor_charge = 500;     $doctor_disocunt = 0;
                                                }
                                                if($doc_consultation->id==3)
                                                {
                                                    $doctor_charge = 300;     $doctor_disocunt = 0;
                                                }
                                                if($doc_consultation->id==4)
                                                {
                                                    $doctor_charge = 0;     $doctor_disocunt = 0;
                                                }
                                                if($doc_consultation->id==5)
                                                {
                                                    $doctor_charge = 500;     $doctor_disocunt = 0;
                                                }
                                                if($doc_consultation->id==7)
                                                {
                                                    $doctor_charge = 0;     $doctor_disocunt = 0;
                                                }
                                                ?>
                                                    <input type="text"   name="consultation_fee[]" placeholder="fee" value="<?php if($doc_charge_mstr->consultation_fee){ echo $doc_charge_mstr->consultation_fee;}else{echo 0;}?>" class="allow_only_mobile_number doctor_consult_fee"  style="width:31%"
                                                    data-member_code="{{$result->member_code}}"
                                                    data-doc_consultations_id="{{$doc_consultation->id}}"
                                                    data-company_id={{$company_id}}
                                                    data-fee_type="doctor_fee"
                                                    />
                                                    <select name="discount_type[]" class="doct_const_discount_type"  style="width:28%; height: 27px;"
                                                    data-member_code="{{$result->member_code}}"
                                                    data-doc_consultations_id="{{$doc_consultation->id}}"
                                                    data-company_id={{$company_id}}
                                                    data-fee_type="discount_type"
                                                    >
                                                        <option value="percent" <?php if($doc_charge_mstr->discount_type=='percent'){ echo 'selected';}?> >Percent</option>
                                                        <option value="fixed" <?php if($doc_charge_mstr->discount_type=='percent'){ echo 'selected';}?>>Fixed</option>
                                                    </select>
                                                    <input type="text" class="allow_only_mobile_number discount_type_amount" 
                                                    data-member_code="{{$result->member_code}}"
                                                    data-doc_consultations_id="{{$doc_consultation->id}}"
                                                    data-company_id={{$company_id}}
                                                    data-fee_type="discount_type_amount"
                                                    name="discount_amt[]" placeholder="discount_amt" value="<?php if($doc_charge_mstr->discount_amt){ echo $doc_charge_mstr->discount_amt;}else{echo 0;}?>" style="width:31%"  />
                                            </td>
                                            <?php }?>
                                        </tr>
                                        <?php } }else{?>
                                        <tr>
                                            <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                        </tr>
                                        <?php }?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row pagination" >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection()