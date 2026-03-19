@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-22">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                     <div class="form-group row">
                                        <div class="col-lg-2 col-md-2">
                                            <a href="javascript:void(0)" class="btn btn-info">New</a>
                                            <a href="javascript:void(0)" class="btn btn-info">List</a>
                                            <a href="javascript:void(0)" class="btn btn-info">Edit</a>
                                        </div> 
                                    </div><hr>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">  Tax Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                              <select class="select_class" name="item_type_name" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="ss">
                                              sss 
                                             </option>
                                            </select>
                                        </div>
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Apply On
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                              <select class="select_class" name="item_type_name" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="ss">
                                              sss 
                                             </option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Operator
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                              <select class="select_class" name="item_type_name" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="ss">
                                              sss 
                                             </option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">  Value
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                              <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div> 
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                              <textarea class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required></textarea>
                                        </div> 
                                         
                                         <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Add</button>
                                            <button type="submit" class="btn btn-info m-r-20">Clear</button>
                                           
                                        </div> 
                                </div>
                                 <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 offset-sm-9" align="right">
                                            <button type="submit" class="btn btn-info m-r-20">Save</button>
                                            <button type="submit" class="btn btn-info m-r-20">Reset</button>
                                           
                                        </div> 
                                </div>
                                
                                </div>
                            </form>
                        </div>
                         
                                    <div class="table-scrollable" id="sale_print_receipt">
                            <table class="table table-striped table-hover full-width"  id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        
                                        <th nowrap> Sr.No      </th>
                                        <th nowrap> Formula </th>
                                         <th nowrap> Edit </th>    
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
                                        <td>{{$result->formula}}</td>
                                        <td><button type="submit" class="btn btn-info m-r-20">Edit</button></td>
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
