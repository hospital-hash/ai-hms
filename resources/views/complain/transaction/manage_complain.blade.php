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
                        <form method="post" <?php if($uuid){?> action="{{url('complain/master/update-department-master/'.$uuid)}}" <?php }else{?> action="{{url('complain/transaction/store-manage-complain')}}" <?php }?> autocomplete="off">
                            @csrf
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Maintenance Dept *</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="complain_type" class="form-control searchWithDropDown" required>
                                                <option value="">~~ Select Complain ~~</option>
                                                @foreach($page_data['complainTypes'] as $complainType)
                                                <option value="{{$complainType->id}}">{{$complainType->name}}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('complain_type'))
                                                <div class="validation_error">{{ $errors->first('complain_type') }}</div>
                                            @endif
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Department Location *</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control searchWithDropDown" name="intra_store_department_id" required>
                                                <option value="">All</option>
                                                <?php 
                                                    $departments = DB::table('ph_intra_stores')->get();
                                                    foreach($departments as $department){?>
                                                <option value="{{@$department->id}}" <?php if(@$post_data['intra_store_department_id']==@$department->id){echo 'selected';}?> >{{$department->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Exact Location  *</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="compain_title" class="form-control" required>
                                            @if($errors->has('compain_title'))
                                                <div class="validation_error">{{ $errors->first('compain_title') }}</div>
                                            @endif
                                        </div>
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Description *</label>
                                        <div class="col-lg-6 col-md-6">
                                            <textarea class="form-control" name="complain_description" required></textarea>
                                        </div>
                                        <div class="col-lg-2 col-md-2"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="" class="btn btn-default">Reset</a>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            
                            <div class="table-scrollable" id="sale_print_receipt" style="500px; overflow-y: scroll; overflow-x: scroll;">
                                <table class="table table-striped table-hover full-width" id="example4">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap> Ticket No		</th>
                                            <th nowrap> Exact Location		</th>
                                            <th nowrap> From User		</th>
                                            <th nowrap> Maintenance Dept.		</th>
                                            <th nowrap> To User		</th>
                                            <th nowrap> OTP		</th>
                                            <th nowrap> Status		</th>
                                            <th nowrap> Status By Maintenance Dept.</th>
                                            <th nowrap> Date		</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($page_data['results'] as $result){?>
                                        <tr>
                                            <td nowrap>{{++$i}}</td>
                                            <td nowrap>{{$result->ticket_no}}</td>
                                            <td nowrap>{{$result->title}}</td>
                                            <td nowrap>{{get_user_by_id($result->from_user_id)->name}}</td>
                                            <td nowrap>{{get_complain_type_master_by_id($result->complain_type_master_id)->name}}</td>
                                            <td nowrap>{{get_user_by_id($result->to_user_id)->name}}</td>
                                            <td nowrap>{{$result->otp}}</td>
                                            <td nowrap>
                                                @if($result->status==0) Unresolved @endif
                                                @if($result->status==1) Unresolved @endif
                                                @if($result->status==2) Unresolved @endif
                                                @if($result->status==3) Permanent @endif
                                            </td>
                                            <td nowrap>
                                                @if($result->status==0) Unresolved @endif
                                                @if($result->status==1) Unresolved @endif
                                                @if($result->status==2) Unresolved @endif
                                                @if($result->status==3) Permanent @endif
                                            </td>
                                            
                                            <td nowrap>{{$result->created_at}}</td>
                                           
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

@endsection()
