@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-12" style="border:1px solid;">
                <div>
                <?php 
                    $session_type =  Session::get('mrd_patient_type');
                    $mrd_session_id = Session::get('mrd_patient_id');
                    if($session_type=='ipd')
                    {
                        $rows = DB::table('ipd_consultations')->where(['ip_id'=>$mrd_session_id])->first();
                    }
                    if($session_type=='opd')
                    {
                        $rows = DB::table('opd_consultations')->where(['op_id'=>$mrd_session_id])->first();
                    }
                ?>
                <form method="post" action="" autocomplete="off">
                @csrf
                    @include('mrd.global_patient_details_for_mrd')
                    @if(true)
                    <div> 
                        <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{?> {{url($page_data['store_url'])}}<?php }?>" enctype='multipart/form-data'autocomplete="off">
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                             <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Date of Birth  
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="date" class="form-control cgst" name="cgst" id="cgst"  required="required" value="{{@$row->cgst}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Time of Birth </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control cgst" name="cgst" id="cgst"  required="required" value="{{@$row->cgst}}">
                                    </div>
                                     <label class="col-lg-2 col-md-2 control-label">Mode Of Delivery </label>
                                    <div class="col-lg-2 col-md-2">
                                       <select class="form-control" id="ph_generic_id">
                                            <option value="">~~ Select One ~~</option>
                                        </select>
                                    </div>
                                   
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Sex of Baby  
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                         <select class="form-control" id="chief_com">
                                            <option value="">~~ Select Item ~~</option>
                                            
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Birth Weight </label>
                                    <div class="col-lg-1 col-md-1">
                                         <input type="text" class="form-control final_diagnosis" name="final_diagnosis" id="final_diagnosis" placeholder="" required="required" value="{{@$row->sgst}}">
                                    </div>
                                    <div class="col-lg-1 col-md-1">
                                         <input type="text" class="form-control final_diagnosis" name="final_diagnosis" id="final_diagnosis" placeholder="" required="required" value="{{@$row->sgst}}">
                                    </div>

                                     <label class="col-lg-2 col-md-2 control-label">Mode Of Delivery </label>
                                    <div class="col-lg-2 col-md-2">
                                       <input type="text" class="form-control final_diagnosis" name="final_diagnosis" id="final_diagnosis" placeholder="" required="required" value="{{@$row->sgst}}">
                                    </div>
                                   
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Mother's Blood Group  
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                         <select class="form-control" id="chief_com">
                                            <option value="">~~ Select Item ~~</option>
                                            
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Baby's Blood Group </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" id="chief_com">
                                            <option value="">~~ Select Item ~~</option>
                                            
                                        </select>
                                    </div>

                                    <div class="form-group row">
                                <label class="col-md-2 control-label">Events in OT/Labour Room  
                                </label>
                                <div class="col-md-3 col-sm-3"> 
                                    <input type="checkbox">Poor cry with chest retraction after birth  
                                </div>

                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                 <input type="checkbox">C/R/A moderate
                                </div>

                            </div>

                            <div class="form-group row">
                                <label class="col-md-2 control-label">  
                                </label>
                                <div class="col-md-3 col-sm-3">
                                  <input type="checkbox">Breathing regular
                              </div>

                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                   <input type="checkbox">Chest- B/L CLEAR
                                </div>
                            </div>
                             <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">  
                                </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                   <input type="checkbox">CVS-NAD
                                    </div>
                            </div>
                              </div>

                              <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Routine Examination  
                                    </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control cgst" name="cgst" id="cgst"  required="required" value="{{@$row->cgst}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Immunization </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control cgst" name="cgst" id="cgst"  required="required" value="{{@$row->cgst}}">
                                    </div>
                            </div>
                            <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Investigations  
                                    </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control cgst" name="cgst" id="cgst"  required="required" value="{{@$row->cgst}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Course of Treatment in Hospital </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control cgst" name="cgst" id="cgst"  required="required" value="{{@$row->cgst}}">
                                    </div>
                            </div>
                             <div class="form-group row">
                               <label class="col-lg-2 col-md-2 control-label">Weight at Discharge </label>
                                    <div class="col-lg-1 col-md-1">
                                         <input type="text" class="form-control final_diagnosis" name="final_diagnosis" id="final_diagnosis" placeholder="" required="required" value="{{@$row->sgst}}">
                                         
                                    </div><div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                 kgs
                                </div>

                                    <div class="col-lg-1 col-md-1">
                                         <input type="text" class="form-control final_diagnosis" name="final_diagnosis" id="final_diagnosis" placeholder="" required="required" value="{{@$row->sgst}}">
                                          
                                    </div><div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                 gms
                                </div>
                            </div>
                             <div class="form-group row">
                               <label class="col-lg-2 col-md-2 control-label">Advice on Discharge: </label>
                               <div class="col-lg-10 col-md-10">
                                        <textarea class="form-control" id="ph_generic_id">
                                            
                                        </textarea>
                                    </div> 
                                   
                            </div>


                            </div>
                             <div class="form-group row">
                                        <div class="col-sm-3 offset-sm-9">
                                        <input type="button" class="btn btn-info" id="ph_add_item" value="Save">
                                        <input type="button" class="btn btn-info" id="ph_add_item" value="Reset">
                                       
                                       </div>
                                    </div>
                        </div>
                    </form>
                </div>
            </div>
                       
                   </div>    
                   @endif   
                </form>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

<!-- open model for add new category -->
<div class="modal fade" id="date_of_discharge" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Item Master</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-item-type-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="name" name="name"  placeholder="Item Type Name" value="{{@$row->name}}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Prefix<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="prefix" name="prefix"  placeholder="Item Prefix" value="{{@$row->prefix}}" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new item type -->
<!-- open model for add new generic -->
<div class="modal fade" id="new_born_baby" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Generic</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-generic-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3">Generic Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="generic_name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new generic -->
<!-- open model for add new company -->
<div class="modal fade" id="chief_complain" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Company</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-company-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3">Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="hidden"  name="company_code"  value="<?php if($id){?>{{@$row->company_code}}<?php }else{ echo time();} ?> " required readonly>
                            <input type="text" class="form-control" id="name" name="company_name"  placeholder="Company Name" value="{{@$row->company_name}}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Mobile<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="name" name="company_mobile"  placeholder="Company Mobile Number" value="{{@$row->contact_number}}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Address<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="name" name="company_address"  placeholder="Company Address" value="{{@$row->address}}" required>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new company -->
<!-- open model for add new package -->
<div class="modal fade" id="present_complains" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Package</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-package-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="package_name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new package -->
<!-- open model for add new category -->
<div class="modal fade" id="medical_history" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Cagetory</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-category-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="category_name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new category -->
<!-- open model for add new category -->
<div class="modal fade" id="surgical_history" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Cagetory</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-category-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="category_name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new category -->  
<!-- open model for add new category -->
<div class="modal fade" id="family_history" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Cagetory</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-category-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="category_name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new category --> 
<!-- open model for add new category -->
<div class="modal fade" id="local_examination" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Cagetory</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-category-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="category_name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new category -->   
@endsection()
