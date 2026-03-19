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
                        
                            <div class="row">
                             <div class="form-group row">
                                    <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>Sr. no</th>
                                            <th> Content </th>
                                            <th> Sub-Content</th>
                                            <th> Staff Nurse</th>
                                            <th> Co-Ordinators </th>
                                            <th>MRD Staff </th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody id="cart_tbody">
                                        <?php 
                                            $total_amt = 0;
                                            $service_total_amt = 0;
                                            $service_session_id = Session::get('service_session_id');
                                            $opd_carts = [];
                                            $i=1; if(count($opd_carts)>0){foreach($opd_carts as $opd_cart){
                                            $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$opd_cart->company_id)->first();
                                            $billing = DB::table('billing_head_masters')->select('id','name')->where('id',$opd_cart->billing_head_id)->first();
                                            $service_head = DB::table('service_heads')->select('id','name')->where('id',$opd_cart->service_head_id)->first();
                                            $service_master = DB::table('service_masters')->select('id','service_name')->where('id',$opd_cart->service_master_id)->first();
                                            $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$opd_cart->doctor_code)->first();
                                        ?>
                                        <tr class="odd gradeX">
                                            <td>{{$i++}}</td>
                                            <td>Discharge Summary</td>
                                            <td>{{$billing->name}}</td>
                                            //<td><input type="checkbox" name=""></td>
                                            //<td><input type="checkbox" name=""></td>
                                            //<td><input type="checkbox" name=""></td>
                                            <td>{{$opd_cart->qunatity}}</td>
                                            <td>{{$opd_cart->service_charge}}</td>
                                            <input type="hidden" class="sum_total_amt" value="<?php $service_total_amt += $opd_cart->opd_service_charge;?>" >
                                            <input type="hidden" class="sum_total_amt" value="<?php $total_amt += $opd_cart->service_charge;?>" >
                                            
                                            
                                            <td width="10%">
                                                <!-- <a href="javascript:void(0)"  class="btn btn-primary btn-xs update_opd_session_cart" id="update_opd_session_cart" 
                                                data-cart_id="{{$opd_cart->id}}"
                                                >
                                                    <i class="fa fa-edit"></i>
                                                </a> -->
                                                
                                                <a href="javascript:void(0)"   class="btn btn-danger btn-xs remove_opd_session_cart" id="remove_opd_session_cart" data-cart_id="{{$opd_cart->id}}">

                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        
                                        <?php } }else{?>
                                        <tr>
                                            <td colspan="9"><span>No Data Added Yet!!!</span></td>
                                        </tr>
                                        <?php }?>
                                       
                                        
                                    </tbody>
                                </table>
                                </div>
                            </div>
                             <div class="form-group row">
                                        <div class="col-sm-2 offset-sm-10">
                                        <input type="button" class="btn btn-info" id="ph_add_item" value="Save">
                                        <input type="button" class="btn btn-info" id="ph_add_item" value="Reset">
                                        <input type="button" class="btn btn-info" id="ph_add_item" value="Print">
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
