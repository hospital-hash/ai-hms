@extends('layouts/app')

@section('body_container')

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
                            <form method="post" action="{{url('pharmacy/transaction/intra-store/intra-store-return-report')}}" autocomplete="off">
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
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Search</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php if(count($results)>0){?>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>

                                        <tr class="theade_tr_style">
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap>Issue No		</th>
                                            <th nowrap> Created Date	</th>
                                            <th nowrap> Department </th>
                                            <th nowrap> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i=1; foreach($results as $result){?>
                                        <tr>
                                            <td>{{$i++}}</td>
                                            <td>{{$result->request_no}}</td>
                                            <td>{{$result->created_at}}</td>
                                            <td>{{$result->store_name}}</td>
                                            <td>
                                                <a href="{{url('pharmacy/transaction/intra-store/'.$result->id.'/intra-store-return-invoice/'.$result->request_no)}}" class="btn btn-info m-r-20" target="blank">Print</a>
                                            </td>
                                        </tr>
                                        <?php }?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
@endsection()
