@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<style>
    .container {
  border: 2px solid #dedede;
  background-color: #f1f1f1;
  border-radius: 5px;
  padding: 10px;
  margin: 10px 0;
}

.darker {
  border-color: #ccc;
  background-color: #ddd;
}

.container::after {
  content: "";
  clear: both;
  display: table;
}

.container img {
  float: left;
  max-width: 60px;
  width: 100%;
  margin-right: 20px;
  border-radius: 50%;
}

.container img.right {
  float: right;
  margin-left: 20px;
  margin-right:0;
}

.time-right {
  float: right;
  color: #aaa;
}

.time-left {
  float: left;
  color: #999;
}
</style>

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" <?php if($uuid){?> action="{{url('complain/master/update-department-master/'.$uuid)}}" <?php }else{?> action="{{url('complain/transaction/store-manage-complain')}}" <?php }?> autocomplete="off">
                            @csrf
                            <div class="table-scrollable" id="sale_print_receipt">
                                <table class="table table-striped table-hover full-width" id="example4">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap> Ticket No		</th>
                                            <th nowrap> Exact Location		</th>
                                            <th nowrap> From User		</th>
                                            <th nowrap> FUser Mobile		</th>
                                            <th nowrap> Maintenance Dept.		</th>
                                            <th nowrap> To User		</th>
                                            <th nowrap> Status		</th>
                                            <th nowrap> Created At		</th>
                                            <th nowrap> View		</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($page_data['results'] as $result){?>
                                        <tr>
                                            <td>{{++$i}}</td>
                                            <td nowrap>{{$result->ticket_no}}</td>
                                            <td nowrap>{{$result->title}}</td>
                                            <td nowrap>{{get_user_by_id($result->from_user_id)->name}}</td>
                                            <td nowrap>{{get_user_by_id($result->from_user_id)->mobile}}</td>
                                            <td nowrap>{{get_complain_type_master_by_id($result->complain_type_master_id)->name}}</td>
                                            <td nowrap>{{get_user_by_id($result->to_user_id)->name}}</td>
                                            <td nowrap>
                                                @if($result->status==0) Unresolved @endif
                                                @if($result->status==1) Unresolved @endif
                                                @if($result->status==2) Unresolved @endif
                                                @if($result->status==3) Permanent @endif
                                            </td>
                                            <td nowrap>{{$result->created_at}}</td>
                                            <td nowrap> 
                                                <a href="javascript:void(0)" 
                                                class="btn btn-info m-r-20 view_complain_details"
                                                data-compain_id="{{$result->id}}"
                                                data-response_status="respondent"
                                                data-url="{{url('complain/transaction/my-compain-details')}}"
                                                data-bs-toggle="modal" data-bs-target="#complain_model"
                                                >View</a>
                                                @if($result->status==3)
                                                <a href="javascript:void(0)" 
                                                class="btn btn-info m-r-20 view_complain_details"
                                                data-compain_id="{{$result->id}}"
                                                data-response_status="respondent"
                                                data-url="{{url('complain/transaction/my-compain-details')}}"
                                                data-bs-toggle="modal" data-bs-target="#complain_close_model"
                                                >Close</a>
                                                @endif
                                            </td>
                                           
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

<!-- complain model start here -->
<div class="modal fade" id="complain_model" tabindex="-1" role="dialog" aria-labelledby="complain_model_example" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="complain_model_example">Complain Details</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-scrollable">
                    <div class="card">
                        <div class="card-body ">
                            <form method="post" action="{{url('complain/transaction/manage-complain-response')}}" autocomplete="off" class="response_form">
                                <input type="hidden" name="response_status" value="respondent">
                                <input type="hidden" name="complain_ticket_id" class="complain_ticket_id">
                                @csrf
                                <div class="card-body " id="bar-parent5">
                                    <div class="row">
                                        
                                        <div class="form-group row">
                                            <div class="col-lg-6 col-md-6">
                                                <select name="status" class="form-control allStatus"  required id="allStatus">
                                                    <option value="">~~ Select Status ~~</option>
                                                    <option value="2">Temporary</option>
                                                    <option value="3">Permanent</option>
                                                </select>
                                                <select name="status" class="form-control" required id="parmamentStatus">
                                                    <option value="3">Permanent</option>
                                                </select>
                                                @if($errors->has('status'))
                                                    <div class="validation_error">{{ $errors->first('status') }}</div>
                                                @endif
                                            </div>
                                            <div class="col-lg-6 col-md-6">
                                                <textarea name="remkars" id="remkars" class="form-control" placeholder="Remarks" required></textarea>
                                                @if($errors->has('remkars'))
                                                    <div class="validation_error">{{ $errors->first('remkars') }}</div>
                                                @endif
                                            </div>
                                            
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-lg-12 col-md-12">
                                                 
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-lg-10 col-md-10"></div>
                                            <div class="col-lg-2 col-md-2">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="response_class"></div>


                    <!-- <div class="container">
                        <img src="/w3images/bandmember.jpg" style="width:100%;">
                        <p>Hello. How are you today?</p>
                        <span class="time-right">11:00</span>
                    </div>

                    <div class="container darker">
                        <img src="/w3images/avatar_g2.jpg" class="right" style="width:100%;">
                        <p>Hey! I'm fine. Thanks for asking!</p>
                        <span class="time-left">11:01</span> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- complain model colse here -->
<!-- close complain model start here -->
<div class="modal fade" id="complain_close_model" tabindex="-1" role="dialog" aria-labelledby="complain_close_model_example" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="complain_close_model_example">Close Complain</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-scrollable">
                    <div class="card">
                        <div class="card-body ">
                            <form method="post" action="{{url('complain/transaction/manage-complain-response')}}" autocomplete="off" class="">
                                <input type="hidden" name="response_status" value="respondent">
                                <input type="hidden" name="complain_ticket_id" class="complain_ticket_id">
                                @csrf
                                <div class="card-body " id="bar-parent5">
                                    <div class="row">
                                        <div class="form-group row">
                                            <div class="col-lg-6 col-md-6">
                                                <input type="hidden" name="title" class="form-control" required placeholder="Complain Title">
                                                <input type="text" name="otp" class="form-control allow_only_mobile_number" required placeholder="OTP">
                                            </div>
                                            <div class="col-lg-6 col-md-6">
                                                <select name="status" class="form-control" required>
                                                    <option value="2">Permanent</option>
                                                </select>
                                                @if($errors->has('status'))
                                                    <div class="validation_error">{{ $errors->first('status') }}</div>
                                                @endif
                                            </div>
                                            
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-lg-12 col-md-12">
                                                <textarea name="remkars" id="remkars" class="form-control" placeholder="Remarks" required></textarea>
                                                @if($errors->has('remkars'))
                                                    <div class="validation_error">{{ $errors->first('remkars') }}</div>
                                                @endif 
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-lg-10 col-md-10"></div>
                                            <div class="col-lg-2 col-md-2">
                                                <button type="submit" name="submit_btn" value="close_complain" class="btn btn-info m-r-20">Submit</button>
                                            </div>
                                        </div>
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
<!-- close complain model colse here -->

@endsection()
