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
                        <div class="card-body d-none" id="bar-parent5">
                            <form method="post" action="{{url('incentive/transaction/doctor-incentive-approval')}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                       
                                    </div>
                                   
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <!-- <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a> -->
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @if(count($results)>0)
                        <form method="post" action="{{url('incentive/transaction/store-doctor-incentive-approval')}}" autocomplete="off">
                            @csrf
                            <div class="table-scrollable" id="sale_print_receipt">
                                <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap>Doctor Name	</th>
                                            <th nowrap>Month/ Year of Incentive </th>
                                            <th nowrap> Total patients	 </th>
                                            <th nowrap> Ot Share </th>
                                            {{-- <th nowrap> Total Share </th> --}}
                                            <th nowrap> Total Share </th>
                                            <th nowrap> Manual or Auto	</th>
                                            <th nowrap> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; 
                                            
                                                foreach($results as $result)
                                                {
                                                    $settleJanhitAmount =
                                                    ($result->other_commission_amount > 0)
                                                        ? round($result->other_commission_amount)
                                                        : round($result->net_janhit_incentive);
                                                    $status = ($result->other_commission_amount > 0)
                                                        ? 'Manual'
                                                        : 'Auto';

                                        ?>
                                        <tr>
                                            <td nowrap>{{$i++}}</td>
                                            <td nowrap>{{$result->doctor_name}}</td>
                                            @php
                                                $monthName = '';
                                                if ($date = \DateTime::createFromFormat('!m', $result->month)) {
                                                    $monthName = $date->format('F');
                                                }
                                            @endphp
                                            <td nowrap>{{ $monthName }}/ {{ $result->year }}</td>
                                            <td nowrap>{{$result->incentiveCart->count()}}</td>
                                            <td nowrap>{{$result->total_ot_incentive_amount}}</td>
                                            {{-- <td nowrap>{{$result->original_share_amount}}</td> --}}
                                            {{-- <td nowrap>{{$result->total_incentive}}</td> --}}
                                            <td nowrap>{{number_format($result->total_incentive + ($settleJanhitAmount -$result->net_janhit_incentive) ,2)}}</td>
                                            <td nowrap>{{ $status }}</td>
                                            <td nowrap><input type="checkbox" name="orderId[]" value="{{$result->id}}"></td>
                                        </tr>
                                
                                        <?php }?>
                                    </tbody>
                                </table>
                            </div>
                            <br><br>
                            <div class="form-group row">
                                <label class="col-lg-6 col-md-6 control-label">	  </label>
                                <label class="col-lg-2 col-md-2 control-label">Remarks</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" name="remarks" class="form-control" required>
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" name="submitType" value="accept" class="btn btn-info m-r-20">Accept</button>
                                    <button type="submit" name="submitType" value="reject" class="btn btn-info m-r-20">Reject</button>
                                </div>
                            </div>
                        </form>
                        @endif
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
