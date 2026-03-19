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
                                        <label class="col-lg-2 col-md-2 control-label">Item
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input list="browsers" name="item_id" id="item_id" class="select_class" placeholder="All">
                                            <datalist id="browsers">
                                            @foreach($page_data['batch_item'] as $batch_item)
                                                <option value="{{@$batch_item->item_name}}">
                                            @endforeach
                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="form-group row">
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
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].'_'.date('d/m/Y :h:i:A');?>')">Excel</a>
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
                                        <th> Sr No	 </th>
                                        <th> Department </th>
                                        <th> IPID</th>
                                        <th> UHID		 </th>
                                        <th> Patient Name</th>
                                        <th> Item Name </th>
                                        <th> Item Type	</th>
                                        <th> Drug </th>
                                        <th> Unit</th>
                                        <th> Batch</th>
                                        <th> Exp </th>
                                        <th> Quantity</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j=1; 
                                        if(count($results)>0){
                                        $total_quantity=0;$total_price=0;$total_discount_amt=0;$total_net_amt=0;
                                        foreach($results as $result){
                                            $batch = DB::table('ph_grn_batches')->select('item_id','batch_no','expiry_date','ptr','mrp')->where(['item_id'=>$result->item_id,'batch_no'=>$result->batch_no])->first();
                                            $total_quantity += $result->loose_quantity;
                                            $total_price += $result->sale_item_amount;
                                            $total_discount_amt += $result->discount_amount;
                                            $total_net_amt += $result->sale_item_amount - $result->discount_amount;
                                            $pack_ptr_amount = ($batch->ptr/$result->item_unit) * $result->loose_quantity;
                                            
                                    ?>
                                    <tr>
                                        <td nowrap>{{$j++}}</td>
                                        <td nowrap>{{$result->store_name}}</td>
                                        <td nowrap>{{$result->ip_id}}</td>
                                        <td nowrap>{{$result->uh_id}}</td>
                                        <td nowrap>
                                            {{get_patient_selected_row_by_patient_code($result->uh_id)->title}} 
                                            {{get_patient_selected_row_by_patient_code($result->uh_id)->first_name}} 
                                            {{get_patient_selected_row_by_patient_code($result->uh_id)->middle_name}} 
                                            {{get_patient_selected_row_by_patient_code($result->uh_id)->last_name}} 
                                        </td>
                                        <td nowrap>{{$result->item_name}}</td>
                                        <td nowrap>{{$result->item_type_name}}</td>
                                        <td nowrap>{{$result->ph_schdule_drug_name}}</td>
                                        <td nowrap>{{$result->item_unit}}</td>
                                        <td nowrap>{{$result->batch_no}}</td>
                                        <td nowrap>{{$result->exp_date}}</td>
                                        <td nowrap><span style="float:right">{{$result->loose_quantity}}</span></td>
                                    </tr>
                                    <?php } ?>
                                    <tr>
                                    </tr>
                                    <?php }else{?> 
                                    <tr>
                                        <td colspan="15" align="center"><strong>No Record Found!!!</strong></td>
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
