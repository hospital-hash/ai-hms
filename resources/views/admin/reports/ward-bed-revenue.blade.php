@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$request_data['from_date']){echo @$request_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$request_data['to_date']){echo @$request_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Ward</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control searchWithDropDown" name="ward_master_id">
                                                <option value="">All</option>
                                                <?php 
                                                    $sub_wards = DB::table('ward_masters')->where('status',1)->get();
                                                    
                                                    foreach($sub_wards as $sub_ward){?>
                                                <option value="{{@$sub_ward->id}}" <?php if(@$request_data['ward_master_id']==@$sub_ward->id){echo 'selected';}?> >{{$sub_ward->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        {{-- <label class="col-lg-2 col-md-2 control-label">Beds</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control searchWithDropDown" name="bed_master_id">
                                                <option value="">All</option>
                                                <?php 
                                                    $results = DB::table('bed_masters')->orderBy('bed_number')->whereIn('status',[0,1,2])->get();
                                                    foreach($results as $result){?>
                                                <option value="{{@$result->id}}" <?php if(@$request_data['bed_master_id']==@$result->id){echo 'selected';}?> >{{$result->bed_number}}</option>
                                                <?php }?>
                                            </select>
                                        </div> --}}
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        {{-- Summary Cards --}}
                        <div class="row">
                            @php
                                $colors = ['bg-blue', 'bg-red', 'bg-green', 'bg-orange', 'bg-purple', 'bg-yellow', 'bg-teal', 'bg-cyan'];
                            @endphp
                            
                            @foreach($ward_category_summary as $index => $summary)
                            <div class="col-xl-3 col-md-6 col-12">
                                <div class="info-box {{ $colors[$index % count($colors)] }}">
                                    <div class="info-box-content">
                                        <span class="info-box-text">{{ $summary['ward_master_name'] }}</span>
                                        <span class="info-box-number">₹ {{ number_format($summary['total_charges'], 2) }}</span>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 100%"></div>
                                        </div>
                                        <span class="progress-description">
                                            Beds: {{ $summary['bed_count'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        {{-- <div class="card">
                            <h3>{{ $summary['ward_master_name'] }}</h3>
                            <p>₹ {{ number_format($summary['total_revenue'], 2) }}</p>
                            <p>Beds: {{ $summary['bed_count'] }}</p>
                        </div> --}}
                        
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            <?php if($post_data){?>
                            <div class="row">
                                <div class="form-group row">
                                    <?php
                                        foreach($post_data as $key => $data){
                                            if($key!='_token' && $data!=''){
                                    ?>
                                    <label class="col-lg-2 col-md-2 control-label">{{strtoupper(str_replace('_',' ',$key))}}</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  value="{{$data}}" readonly>
                                    </div> 
                                        <?php } } ?>
                                </div>
                            </div>
                            <?php }?>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap>Sr No	</th>
                                        <th nowrap>Ward Category	 </th>
                                        <th nowrap>Ward	Name </th>
                                        <th nowrap>Bed Number </th>
                                        <th nowrap>Total Bill	 </th>
                                        {{-- <th nowrap>Total Discount	</th>
                                        <th nowrap>Total Paid	 </th>
                                        <th nowrap>Total Out Standing	 </th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php  foreach($data as $result){   ?>
                                    <tr>
                                      <td nowrap>{{++$i}}</td>
                                      <td nowrap>{{$result['ward_master_name']}}</td>
                                      <td nowrap>{{$result['sub_ward_name']}}</td>
                                      <td nowrap>{{$result['bed_number']}}</td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_charges'],2)}}</strong></td>
                                      {{-- <td nowrap align="right"><strong>{{number_format($result['total_discount'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_paid'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format(($result['total_charges'] - $result['total_discount'] - $result['total_paid']),2)}}</strong></td> --}}
                                    <?php } ?>
                                    {{-- <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="1"></td>
                                        <td><span style="float:right;">Total</span></td>
                                        <td><span style="float:right;">{{number_format($opd_count,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($ipd_count,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_bill,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_discount,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_paid,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_out_standing,2)}}</span></td>
                                    </tr> --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
