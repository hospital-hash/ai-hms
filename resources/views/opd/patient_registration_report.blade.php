@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="{{url(@$page_data['search_url'])}}" id="save_grn_purchase_cart">
                        @csrf
                        <div class="row">
                            <div class="form-group row">
                                @include('search_filters.from_date')
                                @include('search_filters.to_date')
                                @include('search_filters.company')
                            </div>
                            <div class="form-group row">
                                @include('search_filters.users')
                                @include('search_filters.patient_type')
                                <div class="col-lg-4 col-md-4">
                                    @include('modules.buttons.submit')
                                    @include('modules.buttons.print')
                                    @include('modules.buttons.excel')
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width" id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap>UHID</th>
                                        <th nowrap> Patient </th>
                                        <th nowrap>  Age/sex </th>
                                        <th nowrap> DOB </th>
                                        <th nowrap> Address </th>
                                        <th nowrap> City </th>
                                        <th nowrap> State </th>
                                        <th nowrap> Country </th>
                                        <!-- <th nowrap> Mobile </th> -->
                                        <th nowrap> Email </th>
                                        <th nowrap> Company </th>
                                        <th nowrap> User </th>
                                        <th nowrap> Create At </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>{{@$result->patient_code}}</td>
                                        <td nowrap>{{@$result->title.' '.@$result->first_name.' '.@$result->middle_name.' '.@$result->last_name}}</td>
                                        <td nowrap>{{@$result->age}}/
                                            {{@get_gender_by_id($result->gender_id)->name}} </td>
                                        <td nowrap>{{@$result->dob}}</td>
                                        <td nowrap>{{@$result->local_address}}</td>
                                        <td nowrap>{{@get_city_by_id($result->city_id)->name}}</td>
                                        <td nowrap>{{@get_state_by_id($result->state_id)->name}}</td>
                                        <td nowrap>{{@get_country_by_id($result->country_id)->name}}</td>
                                        <!-- <td nowrap>{{@$result->mobile}}</td> -->
                                        <td nowrap>{{@$result->email}}</td>
                                        <td nowrap>{{@get_company_by_id($result->scheme_id)->credit_compay}}</td>
                                        <td nowrap>{{@$result->created_by_name}}</td>
                                        <td nowrap>{{@$result->created_at}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="14" align="center"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection()