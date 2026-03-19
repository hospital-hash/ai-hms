@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
           
        </div>
        @include('return_response_msessage')
        
        <!-- open form here -->
        
        <div class="row">
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="{{url('admin/transaction/approval/manage-scheme-discount')}}" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label class="col-lg-2 col-md-2 control-label">Type
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="type"  id="type" required>
                                        <option value="">~~ Select One ~~</option>
                                        <option value="OPD" <?php if($postData['type']=='OPD'){echo "selected";}?>  >OPD</option>
                                        <option value="IPD" <?php if($postData['type']=='IPD'){echo "selected";}?> >IPD</option>
                                        
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="opid_ipid" value="{{$postData['opid_ipid']}}" required>
                                </div>
                                <div class="col-lg-3 col-md-3">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- close form here -->
        <!-- open charge here -->
        <div class="row ">
            <div class="col-md-12">
                <form method="post" action="{{url('admin/transaction/approval/manage-scheme-discount')}}" enctype='multipart/form-data'>
                    @csrf
                    <div class="card" >
                        <div class="card-body ">
                            <div class="table-scrollable">
                            
                                <h4> Hospital Scheme Discount</h4>
                                <table class="table-hover table-checkable order-column full-width" id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th nowrap> UHID </th>
                                            <th nowrap> IPID </th>
                                            <th nowrap> Patient Name </th>
                                            <th nowrap> Company </th>
                                            <th nowrap> Department </th>
                                            <th nowrap> Age</th>
                                            <th nowrap>  Bed </th>
                                            <th nowrap> Admission Date</th>
                                            <th nowrap> User </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td nowrap>{{$ipdConsult->member_code}}</td>
                                            <td nowrap>{{$ipdConsult->ip_id}}</td>
                                            <td nowrap>{{$ipdConsult->patient_full_name}}</td>
                                            <td nowrap>{{$ipdConsult->company_name}}</td>
                                            <td nowrap>{{$ipdConsult->department_name}}</td>
                                            <td nowrap>{{$ipdConsult->age}}</td>
                                            <td nowrap>{{$ipdConsult->bed_name}}</td>
                                            <td nowrap>{{$ipdConsult->created_at}}</td>
                                            <td nowrap>{{$ipdConsult->user_name}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table-hover table-checkable order-column full-width" id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th nowrap> Sr. No </th>
                                            <th nowrap> UHID </th>
                                            <th nowrap> ID </th>
                                            <th nowrap> Service Head </th>
                                            <th nowrap> Service Name </th>
                                            <th nowrap> Charge (₹) </th>
                                            <th nowrap> Sch Dist (%)</th>
                                            <th nowrap> Sch Dist (₹) </th>
                                            <th nowrap> Net Charge(₹) </th>
                                            <th nowrap> Date </th>
                                            <th nowrap> User </th>
                                            <th nowrap> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <input type="hidden" name="ipid" value="{{$postData['opid_ipid']}}">
                                    <?php 
                                            $i=1;
                                            $totalServiceCharge = 0; $totalSchemeDiscount = 0;
                                            foreach($hospitalDiscounts as $hospitalDiscount){
                                            $totalServiceCharge += $hospitalDiscount->service_charge;
                                            $netSchemeDiscount = $hospitalDiscount->service_charge - $hospitalDiscount->ipd_service_charge;
                                            $netSchemeDiscount = ($netSchemeDiscount) ? $netSchemeDiscount : 0 ; 
                                            $serviceCharge = ($hospitalDiscount->service_charge) ? $hospitalDiscount->service_charge : 0 ;
                                            $totalSchemeDiscount += $netSchemeDiscount;
                                            if($netSchemeDiscount==0 || $serviceCharge==0)
                                            {
                                                $discount_percent = 0;
                                            }
                                            else
                                            {
                                                $discount_percent = ($netSchemeDiscount / $serviceCharge) * 100;
                                            }
                                            
                                        ?>
                                        <tr class="odd gradeX">
                                            <td nowrap>{{$i++}}</td>
                                            <td nowrap>{{$hospitalDiscount->uhid}} </td>
                                            <td nowrap>{{$hospitalDiscount->ipid}}</td>
                                            <td nowrap>{{get_service_head($hospitalDiscount->service_head_id)->name}}</td>
                                            <td nowrap>{{get_service_master_code($hospitalDiscount->service_master_id)->service_name}}</td>
                                            <td nowrap><strong style="float:right">{{round($hospitalDiscount->service_charge)}}.00</strong></td>
                                            <td nowrap>
                                                <input type="text" 
                                                name="scheme_discount_percent" 
                                                value="{{$discount_percent}}" 
                                                class="form-control scheme_discount_percent" 
                                                data-service_cart_id="{{$hospitalDiscount->id}}"
                                                data-ipid="{{$postData['opid_ipid']}}"
                                                data-url="{{url('admin/transaction/approval/update-scheme-discount')}}"

                                                style="width:100px;">
                                                <!-- <strong style="float:right">{{$discount_percent}} %</strong> -->
                                            </td>
                                            <td nowrap><strong style="float:right" id="scheme_discount_amount_{{$hospitalDiscount->id}}">{{round($netSchemeDiscount)}}.00</strong></td>
                                            <td nowrap><strong style="float:right" id="scheme_discount_amount_{{$hospitalDiscount->id}}"><span>{{round($hospitalDiscount->service_charge - $netSchemeDiscount)}}</span>.00</strong></td>
                                            <td nowrap>{{$hospitalDiscount->created_at}}</td>
                                            <td nowrap>{{$hospitalDiscount->user_name}}</td>
                                            <td nowrap>
                                            <a href="javascript:void(0)"
                                            class="btn btn-info m-r-20 cancel_opd_ipd_service"
                                            data-service_type="ipd" 
                                            data-service_cart_id="{{$hospitalDiscount->id}}"
                                            data-ipid="{{$postData['opid_ipid']}}"
                                            data-url="{{url('admin/transaction/approval/cancel-opd-ipd-service')}}"
                                            >Delete</a>
                                            </td>
                                            
                                        </tr>
                                        <?php }?>
                                        <tr>
                                            <td colspan="5"></td>
                                            <td><strong style="float:right;">{{round($totalServiceCharge)}}.00</strong></td>
                                            <td></td>
                                            <td><strong style="float:right;">{{round($totalSchemeDiscount)}}.00</strong></td>
                                            <td><strong style="float:right;">{{round($totalServiceCharge - $totalSchemeDiscount)}}.00</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="form-group row">
                        <div class="col-lg-11 col-md-11"></div>
                        <div class="col-lg-1 col-md-1">
                            <button type="submit" class="btn btn-info m-r-20">Update</button>
                        </div>
                    </div> -->
                </form>
                
                <!-- session services close -->
            </div>
        </div>
        

        <!-- close charge here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()