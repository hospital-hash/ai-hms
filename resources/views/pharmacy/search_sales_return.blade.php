@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'Report';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> Report</li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol>
            </div>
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
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?></div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Patient ID
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="member_code" value="<?php echo @$post_data['member_code'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Receipt No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="receipt_no" value="<?php echo @$post_data['receipt_no'];?>">
                                        </div>
                                        
                                        <label class="col-lg-2 col-md-2 control-label">	Patient Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="patient_name" value="<?php echo @$post_data['patient_name'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        @if(@$results)
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Date	</th>
                                        <th nowrap> Bill / Receipt No		 </th>
                                        <th nowrap> Patient Name	 </th>
                                        <th nowrap> ID </th>
                                        <th nowrap> Discount	 </th>
                                        <th nowrap> Amount	 </th>
                                        <th nowrap> Bill Type	 </th>
                                        <th nowrap> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($results)>0)
                                    @foreach($results as $result)
                                    <tr>
                                        <td>{{++$i}}</td>
                                        <td>{{$result->bill_date}}</td>
                                        <td>
                                            <form method="post" action="{{url('pharmacy/transaction/sale/seles-return')}}">
                                                @csrf
                                                <input type="hidden" value="{{$result->member_code}}" name="member_code">
                                                <input type="hidden" value="{{$result->receipt_no}}" name="receipt_no" />
                                                <input type="submit" class="btn btn-round btn-info" value="{{substr($result->receipt_no,0,9).$result->id}}"/>
                                            </form>
                                        </td>
                                        <td>{{$result->patient_name}}</td>
                                        <td>{{$result->member_code}}</td>
                                        <td>{{$result->discount_amt}}</td>
                                        <td>{{$result->collect_amt}}</td>
                                        <td>{{$result->payment_mode}}</td>
                                        <td><a class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{url('pharmacy/transaction/sale/grn-sale-print/'.$result->receipt_no)}}" target="blank">Print</a></td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="9" align="center"> No data Available.</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
<br><br>
@endsection()
