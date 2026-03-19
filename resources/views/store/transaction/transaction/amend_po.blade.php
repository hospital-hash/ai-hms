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
                            <form method="post" action="" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">  PO
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <select class="select_class" name="item_type_name" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="ss">
                                              sss 
                                             </option>
                                            </select>
                                        </div>
                                       
                                         <label class="col-lg-1 col-md-1 control-label">
                                        </label>
                                        <div class="col-lg-1 col-md-1">
                                             <a href="javascript:void(0)" class="btn btn-info">Edit Item</a>
                                        </div>
                                       
                                    </div>
                                   
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label"><strong><u>Vendor Details</u></strong>
                                        </label>
                                         
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Vendor Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <?php echo @$post_data['name'];?>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> PO Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <?php echo @$post_data['remarks'];?>
                                        </div>   
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Vendor Code
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php echo @$post_data['name'];?>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> PO No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php echo @$post_data['remarks'];?>
                                        </div>   
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Address
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <?php echo @$post_data['name'];?>
                                        </div>
                                         
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">  City
                                        </label>
                                         <div class="col-lg-2 col-md-2">
                                           <?php echo @$post_data['name'];?>
                                        </div>
                                          
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Contact
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <?php echo @$post_data['name'];?>
                                        </div>
                                          
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"><strong><u>Contact Person Details</u></strong>
                                        </label>
                                       
                                       
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">  Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Number
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="remarks" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                         <label class="col-lg-2 col-md-2 control-label"> Email
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="remarks" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                       
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Extra Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div>
                                        
                                       
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Gross Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php echo @$post_data['name'];?>
                                        </div>
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Discount Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php echo @$post_data['name'];?>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Tax Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php echo @$post_data['name'];?>
                                        </div>
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Net Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Extra Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div>
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Final Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Paid Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div>
                                    </div>
                                   
                                   <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Payment Mode
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="radio" name="name" required>Cash
                                             <input type="radio" name="name" required>Cheque
                                              <input type="radio" name="name" required>Online
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Delivery Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Ref. Quatation
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div>
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Impotent Note
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <textarea class="form-control" name="name" required></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Delivery Period
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label">
                                            <select class="select_class" name="item_type_name" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="ss">
                                              sss 
                                             </option>
                                            </select>
                                        </label>
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Warrenty Note</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Payment Terms
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <textarea class="form-control" name="name" required></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label"> 
                                        </label>
                                        <div class="col-lg-3 col-md-3" align="right">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt">
                            <table class="table table-striped table-hover full-width"  id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No    </th>
                                        <th nowrap> PO No.      </th>
                                        <th width="500px"> Vendor    </th>
                                        <th nowrap> PO Date </th>
                                        <th nowrap> Contact No. </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                    ?>
                                    <tr>
                                        <td>{{$i++}}</td>
                                        <td>{{$result->po_no}}</td>
                                        <td>{{$result->vendor}}</td>
                                        <td>{{$result->po_date}}</td>
                                         <td>{{$result->contact_no}}</td>
                                        
                                    </tr>
                                    <?php } }?>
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
