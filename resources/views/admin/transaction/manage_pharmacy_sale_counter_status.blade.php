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
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <form method="post" action="{{url('admin/transaction/approval/manage-pharmacy-sale-counter-status')}}" enctype='multipart/form-data'>
                                    @csrf
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-md-4 control-label">Pharmacy Sale Counter Status </label>
                                        <div class="col-lg-6 col-md-6">
                                            <select class="form-control"  id="counter_status" name="counter_status">    
                                                <option value='DirectSale' <?php if($page_data['result']->permission=='DirectSale'){echo 'selected';}?> >Direct Sale</option>
                                                <option value='RequestToCounter' <?php if($page_data['result']->permission=='RequestToCounter'){echo 'selected';}?> >Request To Counter</option>
                                            </select>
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