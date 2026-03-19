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
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <label class='col-md-2' id="grn_no">Status</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="status" id="status" class="form-control">
                                                <option value="">All</option>
                                                <option value="Unresolved">Unresolved</option>
                                                <option value="Temporaily">Temporaily</option>
                                                <option value="Permanently">Permanently</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                       
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Ticket No	</th>
                                        <th nowrap>Department Location	</th>
                                        <th nowrap>Exact Location	</th>
                                        <th nowrap>Description Location	</th>
                                        <th nowrap> Maintenance Dept </th>
                                        <th nowrap> From User	</th>
                                        <th nowrap> Mobile	</th>
                                        <th nowrap> To User	</th>
                                        <th nowrap> Status	</th>
                                        <th nowrap> Created At</th>
                                        <th nowrap> Closed At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if($results)
                                        {
                                            foreach($results as $result)
                                            {
                                        
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result['ticket_no']}}</td>
                                        <td nowrap>{{get_ph_intra_store_by_id($result['ph_intra_store_id'])->name}}</td>
                                        <td nowrap>{{$result['title']}}</td>
                                        <td nowrap>{{$result['description']}}</td>
                                        <td nowrap>{{get_complain_type_master_by_id($result['complain_type_master_id'])->name}}</td>
                                        <td nowrap>{{get_user_by_id_with_selected_column($result['from_user_id'])->name}}</td>
                                        <td nowrap>{{get_user_by_id_with_selected_column($result['from_user_id'])->mobile}}</td>
                                        <td nowrap>{{get_user_by_id_with_selected_column($result['to_user_id'])->name}}</td>
                                        <td nowrap>
                                            <?php 
                                                if($result['status']==0 || $result['status']==1){echo "Unresolved";}
                                                if($result['status']==2){echo "Temporarily Resolved";}
                                                if($result['status']==3){echo "Permanently Resolved";}
                                                if($result['status']==4){echo "Permanently Resolved";}
                                            ?>
                                        </td>
                                        <td nowrap>{{substr($result['created_at'], 0,20)}}</td>
                                        <td nowrap>{{($result['status']==4) ? substr($result['updated_at'], 0,20) : ''}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="17" align="center">No Data Found!</td>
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
