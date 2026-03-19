@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div>
                            <?php if($post_data){echo "";}else{?>
                            <form method="post"
                             @if($timestamps!=null && $id!=null)
                             action="{{url('admin/transaction/expenses/'.$type.'-expense-update/'.$row->id.'/'.$row->timestamp)}}" 
                             @else
                             action="{{url('admin/transaction/expenses/store-'.$type.'-expense')}}" 
                             @endif
                             autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	 Expense For <span class="class_required">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="expense_head_id" required>
                                                <option value=""> ~~ Select One ~~</option>
                                                @foreach($page_data['expenseHeads'] as $expensehead)
                                                <option value="{{$expensehead->id}}" <?php if($expensehead->id==$row->expense_head_id){ ?> selected <?php } ?>>{{$expensehead->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	 Narration
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="narration" value="{{$row->narration}}" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	 Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="date" id="date" value="<?php if(@$row->date){echo @$row->date;}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                       
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="amount" value="{{$row->amount}}" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Account No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="account_no" value="{{$row->account_no}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Remarks
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="remarks" value="{{$row->remarks}}" required>
                                        </div>
                                    </div>
                                    @include('payment_mode_module')
                                    <div class="form-group row">
                                        
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                             <button type="submit" class="btn btn-info m-r-20">Save</button>
                                             <a href="javascript:void(0)" class="btn btn-info">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <?php }?>
                            <hr>
                            <form method="post" action="{{url('admin/transaction/expenses/search-'.$type.'-expense')}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label">	From Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="from_date" id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">	 To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        
                                        <label class="col-lg-1 col-md-1 control-label">	User</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="user_id">
                                                <option value="">All</option>
                                                <?php 
                                                    $users = DB::table('users')->get();
                                                    
                                                    foreach($users as $user){?>
                                                <option value="{{@$user->id}}" <?php if(@$post_data['user_id']==@$user->id){echo 'selected';}?> >{{$user->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">	 Expense Head</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="expense_head_id">
                                                <option value=""> ~~ All ~~</option>
                                                @foreach($page_data['expenseHeads'] as $expensehead)
                                                <option value="{{$expensehead->id}}">{{$expensehead->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-10 col-md-10"></div>
                                        
                                        <div class="col-lg-2 col-md-2">
                                             <button type="submit" class="btn btn-info m-r-20">Search</button>
                                             <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                             <a href="{{url('admin/transaction/expenses/manage-'.$type.'-expense')}}" class="btn btn-info m-r-20">Back</a>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </form>
                        </div>
                        
                        <div class="table-scrollable" id="sale_print_receipt">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No</th>
                                        <th nowrap>Date</th>
                                        <th nowrap>Expense For</th>
                                        <th nowrap>Narration</th>
                                        <th nowrap>Expense Date</th>
                                        <th nowrap>Amount</th>
                                        <th nowrap>Remarks</th>
                                        <th nowrap>Created By</th>
                                        <th nowrap> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($page_data['expenses'])>0)
                                        {
                                            $total_amt = 0;
                                            foreach($page_data['expenses'] as $result)
                                            {
                                                $total_amt += $result->amount;
                                    ?>  
                                    <tr>
                                        <td>{{$i++}}</td>
                                        <td>{{$result->created_at}}</td>
                                        <td>{{$result->expense_head_name}}</td>
                                        <td>{{$result->narration}}</td>
                                        <td>{{$result->date}}</td>
                                        <td><span style="float:right">{{number_format($result->amount)}}.00</span></td>
                                        <td>{{$result->remarks}}</td>
                                        <td>{{$result->created_by_name}}</td>
                                        <td>
                                           <a class="btn btn-info" href="{{url('admin/transaction/expenses/'.$type.'-expense-update/'.$result->id.'/'.$result->timestamp)}}" >Edit</a>
                                           <a class="btn btn-info" target="blank" href="{{url('admin/transaction/expenses/'.$type.'-expense-slip/'.$result->id.'/'.$result->timestamp)}}" >Print</a>
                                        </td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td colspan="4"></td>
                                        <td><strong>Total</strong></td>
                                        <td><strong style="float:right">{{number_format($total_amt)}}.00</strong></td>
                                    </tr>
                                 <?php } ?>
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

@endsection()
