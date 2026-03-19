@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Category
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="category_id" id="category_id">
                                                <option value="">All</option>
                                                @foreach($page_data['category'] as $category)
                                                <option value="{{@$category->id}}">{{@$category->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                       
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Item
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <!-- <select class="form-control" name="item_id">
                                                <option value="">All</option>
                                                @foreach($page_data['batch_item'] as $batch_item)
                                                <option value="{{@$batch_item->item_id}}">{{@$batch_item->item_name}}</option>
                                                @endforeach
                                            </select> -->
                                                <input list="browsers" name="item_id" id="item_id" class="select_class" placeholder="All">
                                                <datalist id="browsers">
                                                @foreach($page_data['batch_item'] as $batch_item)
                                                    <option value="{{@$batch_item->item_name}}">
                                                @endforeach
                                                </datalist>
                                            
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Department
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="store_id">
                                                <option value="">All</option>
                                                @foreach($page_data['intra_store'] as $intra_store)
                                                    <option value="{{@$intra_store->id}}">{{@$intra_store->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-4 col-md-4">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt"  >
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr No	 </th>
                                        <th> Item </th>
                                        <th> Opening</th>
                                        <th> Opening Total Amount		 </th>
                                        <th> Purchase </th>
                                        <th> Purchase Total Amount	</th>
                                        <th> Purchase Return		 </th>
                                        <th> Purchase Return Total Amount	 </th>
                                        <th> Intra Store Issue	</th>
                                        <th> Issue Total Amount			 </th>
                                        <th> Intra Store Return	 </th>
                                        <th> Return Total Amount		</th>
                                        <th> Sale		 </th>
                                        <th> Sale Amount	 </th>
                                        <th> Sale Return	</th>
                                        <th> Sale Return Amount				 </th>
                                        <th> Stock Adjustment		 </th>
                                        <th> Stock Adjustment Amount			</th>
                                        <th> Closing		 </th>
                                        <th> Closing Total Amount	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $j=1; foreach($results as $result){?>
                                    <tr>
                                        <td>{{$j++}}</td>
                                        <td>{{$result->item_name}}</td>
                                        <td>{{$result->opening_stock_quantity}}</td>
                                        <td>{{$result->opening_stock_total_amount}}</td>
                                        <td>{{$result->purchase_quantity}}</td>
                                        <td>{{$result->purchase_quantity_total_amount}}</td>
                                        <td>{{$result->purchase_return_quantity}}</td>
                                        <td>{{$result->purchase_return_quantity_total_amount}}</td>
                                        <td>{{$result->intra_store_issue_quantity}}</td>
                                        <td>{{$result->intra_store_issue_quantity_total_amount}}</td>
                                        <td>{{$result->intal_store_return_quantity}}</td>
                                        <td>{{$result->intal_store_return_quantity_total_amount}}</td>
                                        <td>{{$result->sale_quantity}}</td>
                                        <td>{{$result->sale_quantity_total_amount}}</td>
                                        <td>{{$result->sale_retrun_quantity}}</td>
                                        <td>{{$result->sale_retrun_quantity_total_amount}}</td>
                                        <td>{{$result->stock_adjustiement_quantity}}</td>
                                        <td>{{$result->stock_adjustiement_quantity_total_amount}}</td>
                                        <td>{{$result->closing_quantity}}</td>
                                        <td>{{$result->closing_quantity_total_amount}}</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
@endsection()
