@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
               
            </div>
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){ error_reporting(0);?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?></div>
                                </div>
                            </div>
                        </div>
                        <form method="post" action="{{url('marketing/master/company-wise-commission/'.$page_data['row']->id)}}" >
                            @csrf
                            <div class="table-scrollable">
                                <table class="table table-hover table-checkable order-column full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th></th>
                                            <th> Company Name </th>
                                            <th> Service For </th>
                                            <th> Acion</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- <tr class="odd gradeX">
                                            <td>1</td>
                                            <td>{{$page_data['row']->credit_compay}}</td>
                                            <td>Hospital 
                                                <small style="float:right; color:#0d6efd">if check then hospital Incentive Active</small>
                                            </td>
                                            <td>
                                                <input type="hidden" name="incentive_for[]" value="hospital">
                                                <input type="checkbox" name="hospital_service_0" 
                                                <?php 
                                                    // if(count($page_data['incentives'])>0)
                                                    // {
                                                    //     if($page_data['incentives'][0]->incentive_for=='hospital' && $page_data['incentives'][0]->permission_status=='1'){echo "checked";}
                                                    // }
                                                ?>
                                                value="1">
                                            </td>
                                        </tr> -->
                                        <tr class="odd gradeX">
                                            <td>2</td>
                                            <td>{{$page_data['row']->credit_compay}}</td>
                                            <td>Medicine
                                                <small style="float:right; color:#0d6efd">if check then Medicine Incentive Deduction Active</small>
                                            </td>
                                            <td>
                                                <input type="checkbox" name="medicine" <?php echo ($page_data['commission']->medicine) ? 'checked' : '';?> value="1">
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td>3</td>
                                            <td>{{$page_data['row']->credit_compay}}</td>
                                            <td>Implant
                                            <small style="float:right; color:#0d6efd">if check then Implant Incentive Ddeduction Active</small>
                                            </td>
                                            <td>
                                                <input type="checkbox" name="implant" value="1" <?php echo ($page_data['commission']->implant) ? 'checked' : '';?>>
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td>3</td>
                                            <td>{{$page_data['row']->credit_compay}}</td>
                                            <td>Free/ Paid
                                            <small style="float:right; color:#0d6efd">if check then Paid, if uncheck then unpaid</small>
                                            </td>
                                            <td>
                                                <input type="checkbox" name="paid_free_status" value="Paid" <?php echo ($page_data['commission']->paid_free_status=='Paid') ? 'checked' : '';?>>
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td>3</td>
                                            <td>{{$page_data['row']->credit_compay}}</td>
                                            <td>Commission Amount Or Percent %
                                            <small style="float:right; color:#0d6efd">Commission Amount will be Calculate as per Free and Paid Status</small>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control allow_only_mobile_number" style="width:100px" name="commission_percent" value="<?php echo ($page_data['commission']->commission_percent) ? $page_data['commission']->commission_percent : '';?>">
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                            <button type="submit" data-bs-dismiss="modal"
                                            aria-label="Close" class="btn btn-info m-r-20" id="extra_submit">Submit</button>
                                            <a href="{{url('incentive/master/company-incentive')}}" data-bs-dismiss="modal"
                                            aria-label="Close" class="btn btn-info m-r-20" id="extra_submit">Back</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
    </div>
</div>
@endsection()