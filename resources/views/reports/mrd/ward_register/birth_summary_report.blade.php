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
                            <form method="post" action="{{url($page_data['page_url'])}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.patient_type')
                                    </div>
                                    <div class="form-group row">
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
                        <div class="table-scrollable" id="sale_print_receipt">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Date	</th>
                                        <th nowrap>Normal </th>
                                        <th nowrap> LSCS	 </th>
                                        <th nowrap> Other </th>
                                        <th nowrap> Total	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            $total_normal=0;$total_lscs=0;$total_other=0;$total_all=0;
                                            foreach($results as $result)
                                            {
                                                $total_normal += $result['normal_count'];
                                                $total_lscs += $result['lscs_count'];
                                                $total_other += $result['other_count'];
                                                $total_all += $result['normal_count'] + $result['lscs_count'] + $result['other_count'];
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result['date']}}</td>
                                        <td nowrap>{{$result['normal_count']}}</td>
                                        <td nowrap>{{$result['lscs_count']}}</td>
                                        <td nowrap>{{$result['other_count']}}</td>
                                        <td nowrap>{{$result['normal_count'] + $result['lscs_count'] + $result['other_count']}}</td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td></td>
                                        <td align="left"><strong>Total:</strong></td>
                                        <td align="left"><strong>{{$total_normal}}</strong></td>
                                        <td align="left"><strong>{{$total_lscs}}</strong></td>
                                        <td align="left"><strong>{{$total_other}}</strong></td>
                                        <td align="left"><strong>{{$total_all}}</strong></td>
                                    </tr>
                                    <?php  }else{?>
                                    <tr>
                                        <td colspan="13" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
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
