@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
               
            </div>
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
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
                        <form method="post" action="{{url('incentive/master/company-incentive/'.$page_data['row']->id)}}" >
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
                                        <input type="hidden" name="incentive_for[]" value="hospital">
                                        <input type="hidden" name="hospital_service_0" >
                                        <tr class="odd gradeX">
                                            <td>2</td>
                                            <td>{{$page_data['row']->credit_compay}}</td>
                                            <td>Pharmacy
                                                <small style="float:right; color:#0d6efd">if check then Pharmacy Incentive Active</small>
                                            </td>
                                            <td>
                                                <input type="hidden" name="incentive_for[]" value="pharmacy">
                                                <input type="checkbox" name="pharmacy_service_1"
                                                <?php 
                                                    if(count($page_data['incentives'])>0)
                                                    {
                                                        if($page_data['incentives'][1]->incentive_for=='pharmacy' && $page_data['incentives'][1]->permission_status=='1'){echo "checked";}
                                                    }
                                                    ?> 
                                                value="1">
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td>3</td>
                                            <td>{{$page_data['row']->credit_compay}}</td>
                                            <td>Implant
                                            <small style="float:right; color:#0d6efd">if check then Implant Incentive Active</small>
                                            </td>
                                            <td>
                                                <input type="hidden" name="incentive_for[]" value="implant">
                                                <input type="checkbox" name="implant_service_2"
                                                <?php 
                                                    if(count($page_data['incentives'])>0)
                                                    {
                                                        if($page_data['incentives'][2]->incentive_for=='implant' && $page_data['incentives'][2]->permission_status=='1'){echo "checked";}
                                                    }
                                                ?>
                                                value="1">
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td>3</td>
                                            <td>{{$page_data['row']->credit_compay}}</td>
                                            <td>Free/ Paid
                                            <small style="float:right; color:#0d6efd">if check then Paid, if uncheck then unpaid</small>
                                            </td>
                                            <td>
                                                Paid &nbsp;<input type="radio" name="free_paid_service_3" value="1"
                                                <?php 
                                                    if(count($page_data['incentives'])>0)
                                                    {
                                                        if($page_data['incentives'][3]->incentive_for=='free_paid' && $page_data['incentives'][3]->permission_status=='1'){echo "checked";}
                                                    }
                                                ?>
                                                >&nbsp;&nbsp;&nbsp;&nbsp;
                                                Free &nbsp;<input type="radio" name="free_paid_service_3" value="0"
                                                <?php 
                                                    if(count($page_data['incentives'])>0)
                                                    {
                                                        if($page_data['incentives'][3]->incentive_for=='free_paid' && $page_data['incentives'][3]->permission_status=='0'){echo "checked";}
                                                    }
                                                ?>
                                                >
                                                <input type="hidden" name="incentive_for[]" value="free_paid">
                                                <!-- <input type="checkbox" name="free_paid_service_3"
                                                <?php 
                                                    // if(count($page_data['incentives'])>0)
                                                    // {
                                                    //     if($page_data['incentives'][3]->incentive_for=='free_paid' && $page_data['incentives'][3]->permission_status=='1'){echo "checked";}
                                                    // }
                                                ?>
                                                value="1"> -->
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