@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'List';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> List</li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                
                <div class="card">
                    <form method="post" action="{{url(@$page_data['store_url'])}}" enctype='multipart/form-data' class="submit_form">
                        @csrf
                        <?php 
                            $curday=time();
                            $nextdate= time() + (24*60*60); 
                            date_default_timezone_set("Asia/Kolkata");  
                            $start_date = date('Y-m-d').' 00:00:00'; 
                            $end_date =  date('Y-m-d').' 23:59:59';
                            $total_collection = DB::table('ph_counter_collections')->where('created_at','>', $start_date)->where('created_at','<', $end_date)->get();
                            if(count($total_collection)>0)
                            {
                                $statment_no = count($total_collection)+1;
                            }
                            else
                            {
                                $statment_no = 1;
                            }
                    ?>
                        <div class="card card-box">
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                        <label>Statement No</label>
                                        <input type="text" class="form-control" value="<?php echo 'PCO/'.date('dmy').'/000'.$statment_no;?>" readonly name="statement_no" required>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                        <label>User</label>
                                        <input type="text" class="form-control" value="{{Auth()->User()->name}}" readonly name="user_name" required>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                        <label>From Date</label>
                                        <input type="text" class="form-control" value="{{date('d-m-Y h:i:s A',@$counter_account->timestamp)}}" readonly name="from_date" required>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                        <label>To Date</label>
                                        <input type="text" class="form-control" value="{{date('d-m-Y h:i:s A',$curday)}}" readonly name="to_date" required>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                        <label><br><br></label>

                                    </div>
                                                                
                                </div>
                            </div>
                        </div>
                        <div class="card-body ">
                            <div class="table-scrollable" style="height: 292px;  overflow-y: scroll;">
                                <table class="table-hover table-checkable order-column full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th> Denomination </th>
                                            <th>  No </th>
                                            <th> Rs </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <input type="hidden" name="denomination[]" value="2000">2000
                                            </td>
                                            <td><input type="text" class="form-control ph_number_two_thousend" name="number[]" id="ph_number_two_thousend"></td>
                                            <td><input type="text" name="amount[]" class="form-control ph_amount_two_thousend" readonly value="0"></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <input type="hidden" name="denomination[]" value="1000">1000
                                            </td>
                                            <td><input type="text" class="form-control ph_number_one_thousend" name="number[]" id="ph_number_one_thousend"></td>
                                            <td><input type="text" name="amount[]" class="form-control ph_amount_one_thousend" readonly value="0"></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <input type="hidden" name="denomination[]" value="500">500
                                            </td>
                                            <td><input type="text" class="form-control ph_number_five_hundred" name="number[]" id="ph_number_five_hundred"></td>
                                            <td><input type="text" name="amount[]" class="form-control ph_amount_five_hundred" readonly value="0"></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <input type="hidden" name="denomination[]" value="100">100
                                            </td>
                                            <td><input type="text" class="form-control ph_number_one_hundred" name="number[]" id="ph_number_one_hundred"></td>
                                            <td><input type="text" name="amount[]" class="form-control ph_amount_one_hundred" readonly value="0"></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <input type="hidden" name="denomination[]" value="50">50
                                            </td>
                                            <td><input type="text" class="form-control ph_number_fifteen" name="number[]" id="ph_number_fifteen"></td>
                                            <td><input type="text" name="amount[]" class="form-control ph_amount_fifteen" readonly value="0"></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <input type="hidden" name="denomination[]" value="20">20
                                            </td>
                                            <td><input type="text" class="form-control ph_number_twenty" name="number[]" id="ph_number_twenty"></td>
                                            <td><input type="text" name="amount[]" class="form-control ph_amount_twenty" readonly value="0"></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <input type="hidden" name="denomination[]" value="10">10
                                            </td>
                                            <td><input type="text" class="form-control ph_number_ten" name="number[]" id="ph_number_ten"></td>
                                            <td><input type="text" name="amount[]" class="form-control ph_amount_ten" readonly value="0"></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <input type="hidden" name="denomination[]" value="5">5
                                            </td>
                                            <td><input type="text" class="form-control ph_number_five" name="number[]" id="ph_number_five"></td>
                                            <td><input type="text" name="amount[]" class="form-control ph_amount_five" readonly value="0"></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <input type="hidden" name="denomination[]" value="1">1
                                            </td>
                                            <td><input type="text" class="form-control ph_number_one" name="number[]" id="ph_number_one"></td>
                                            <td><input type="text" name="amount[]" class="form-control ph_amount_one" readonly value="0"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <br>
                            <div class="table-scrollable">
                                <table style="float:right; font-size: 14px;">
                                    <thead>
                                        
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Total Cash Deposited</td>
                                            <td></td>
                                            <td><input type="hidden" name="ph_total_cash_deposit" class="ph_total_cash_deposit" required>
                                            <span class="ph_total_cash_deposit">0.00</span>
                                        </td>
                                        </tr>
                                        <tr>
                                            <td>Total System Calculated Amount</td>
                                            <td></td>
                                            <td>
                                                <input type="hidden" name="ph_total_system_amt" class="ph_total_system_amt" value="{{Auth()->User()->pharmacy_cash}}">
                                                <span class="ph_total_system_amt">{{round(Auth()->User()->pharmacy_cash)}}.00</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Pending Amount From Current Statement</td>
                                            <td></td>
                                            <td>
                                                <input type="hidden" name="ph_pending_amount_XXX" class="ph_pending_amount_XXX" value="">
                                                <span class="ph_pending_amount_XXX">0.00</span>
                                        </td>
                                        </tr>
                                        <tr>
                                            <td>Total Pending Handover</td>
                                            <td></td>
                                            <td>0.00</td>
                                        </tr>
                                        <tr>
                                            <td>Collection Details</td>
                                            <td></td>
                                            <td>0.00</td>
                                        </tr>
                                        <tr>
                                            <td>Total Bill Amount</td>
                                            <td></td>
                                            <td>0.00</td>
                                        </tr>
                                        <tr>
                                            <td>Total Receipt Amount</td>
                                            <td></td>
                                            <td>0.00</td>
                                        </tr>
                                        <tr>
                                            <td>Total Refund Amount</td>
                                            <td></td>
                                            <td>0.00</td>
                                        </tr>
                                        <tr>
                                            <td>Balance</td>
                                            <td></td>
                                            <td>0.00</td>
                                        </tr>
                                        <tr>
                                            <td>Remarks</td>
                                            <td></td>
                                            <td><textarea name="remarks" class="from-control"></textarea>
                                        </tr>
                                        <tr>
                                            <td colspan="3">
                                                <input type="hidden" name="user_id" id="user_id" value="{{Auth()->User()->id}}">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection()