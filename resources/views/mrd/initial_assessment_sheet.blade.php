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
                    <form method="post" action="<?php if(@$id){?><?php }else{?> <?php }?>" enctype='multipart/form-data'autocomplete="off">
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Chief Complain
                                    </label>
                                    <div class="col-lg-10 col-md-10">
                                        <textarea class="form-control" id="ph_generic_id">  </textarea>
                                    </div> 
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Details of the present complaints
                                    </label>
                                    <div class="col-lg-10 col-md-10">
                                        <textarea class="form-control" id="ph_generic_id">  </textarea>
                                    </div> 
                                </div>
                               
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Medical History  
                                    </label>
                                    <div class="col-lg-4 col-md-4">
                                       <textarea class="form-control" id="ph_generic_id">
                                        </textarea>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Surgical History</label>
                                    <div class="col-lg-4 col-md-4">
                                        <textarea class="form-control" id="ph_generic_id">
                                        </textarea>
                                    </div>
                                    
                                </div>
                                 <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">L.M.P.  
                                    </label>
                                    <div class="col-lg-3 col-md-3">
                                        <textarea class="form-control" id="ph_generic_id">
                                        </textarea>
                                    </div>
                                    <label class="col-lg-1 col-md-1 control-label">EDD </label>
                                    <div class="col-lg-2 col-md-2">
                                        <textarea class="form-control" id="ph_generic_id">
                                        </textarea>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Gravida/PARA <span class="required_asterisk">*</span></label>
                                    <div class="col-lg-2 col-md-2">
                                        <textarea class="form-control" id="ph_generic_id">
                                        </textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Family History
                                    </label>
                                    <div class="col-lg-10 col-md-10">
                                        <textarea class="form-control" id="ph_generic_id">  </textarea>
                                    </div> 
                                </div>
                                 <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Known Allergies
                                    </label>
                                    <div class="col-lg-10 col-md-10">
                                        <textarea class="form-control" id="ph_generic_id">  </textarea>
                                    </div> 
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Any Other Significant Information
                                    </label>
                                    <div class="col-lg-10 col-md-10">
                                        <textarea class="form-control" id="ph_generic_id">  </textarea>
                                    </div> 
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Local Examination
                                    </label>
                                    <div class="col-lg-10 col-md-10">
                                        <textarea class="form-control" id="ph_generic_id">  </textarea>
                                    </div> 
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Provisional Diagnosis
                                    </label>
                                    <div class="col-lg-10 col-md-10">
                                        <textarea class="form-control" id="ph_generic_id">  </textarea>
                                    </div> 
                                </div>
                                <?php if($row){
                                    $generics = explode(', ' , $row->ph_generic_id);
                                    $generic_strength = explode(', ' , $row->ph_generic_strength);
                                    $i=0;
                                    foreach($generics as $generic){

                                ?>
                                <div class="form-group row">
                                    <label class="col-lg-1 col-md-1 control-label">Generic  Name
                                    </label>
                                    <div class="col-lg-3 col-md-3">
                                        <select class="form-control" name="ph_generic_id[]" id="ph_generic_id">
                                            <option value="{{$generic}}">{{get_ph_generic_master_by_id($generic)->name}}</option>
                                            
                                        </select>
                                    </div>
                                    <label class="col-lg-1 col-md-1 control-label">Generic Strength <span class="required_asterisk">*</span></label>
                                    <div class="col-lg-3 col-md-3">
                                        <input type="text" class="form-control" name="ph_generic_strength[]" id="ph_generic_strength" value=<?php echo $generic_strength[$i++];?> readonly  required="required" >
                                    </div>
                                    
                                    
                                </div>
                                <?php } }?>
                                          
                             <div class="form-group row" align="right">
                                        <div class="col-md-3 offset-sm-9">
                                        <input type="button" class="btn btn-info" id="ph_add_item" value="Save"> <input type="button" class="btn btn-info" id="ph_add_item" value="Print">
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
