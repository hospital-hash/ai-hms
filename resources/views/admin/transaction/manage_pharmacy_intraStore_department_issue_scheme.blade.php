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
                        <div class="row table-padding">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <form method="post" action="{{url('admin/transaction/approval/manage-pharmacy-intraStore-department-issue-scheme')}}" enctype='multipart/form-data'>
                                    @csrf
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Scheme Type </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control"  id="scheme_type" name="scheme_type">
                                                <option value='percent' <?php if($page_data['schemes']->scheme_type=='percent'){echo 'selected';}?> >Percent (%)</option>
                                                <option value='fixed' <?php if($page_data['schemes']->scheme_type=='fixed'){echo 'selected';}?> >Fixed (INR)</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Scheme Type Amount </label>
                                        <div class="col-lg-2 col-md-2">
                                           <input type="text" name="scheme_type_amt" class="form-control" value="{{$page_data['schemes']->scheme_type_amt}}" >
                                        </div>
                                       
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Change</button>
                                        </div>
                                    </div>
                                    
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()