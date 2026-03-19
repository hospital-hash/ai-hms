@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'List';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> List</li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> List</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group pull-right">
                                    <a href="{{url($page_data['page_url'])}}" id="addRow"
                                        class="btn btn-info btn-circle add_btn" data-add_data="Add New <?php echo @$page_data['page_title'];?>" >
                                        Add New <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th></th>
                                        <th> Item Code </th>
                                        <th> Item Name </th>
                                        <th> Formula Name </th>
                                        <!-- <th> Strength Name </th> -->
                                        <th> SGST </th>
                                        <th> CGST </th>
                                        <th> IGST </th>
                                        <th> Item Type </th>
                                        <th>Package </th>
                                        <th> Category </th>
                                        <th> Company </th>
                                        <th> Create At </th>
                                        <!-- <th> Status </th> -->
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap="nowrap">{{@$i++}}</td>
                                        <td nowrap="nowrap">{{@$result->item_code}}</td>
                                        <td>{{@$result->name}}</td>
                                        <td nowrap="nowrap">
                                            <?php
                                                $formulas = explode(', ',@$result->ph_generic_name);
                                                for($i=0; $i<count($formulas); $i++)
                                                {
                                                    echo $formulas[$i].'<br>';
                                                }
                                                // print_r($formulas);
                                            ?>
                                        </td>
                                        <!-- <td>{{@$result->ph_generic_strength}}</td> -->
                                        <td nowrap="nowrap">{{@$result->sgst}}</td>
                                        <td nowrap="nowrap">{{@$result->cgst}}</td>
                                        <td nowrap="nowrap">{{@$result->igst}}</td>
                                        <td nowrap="nowrap">{{@get_ph_item_type_masters(@$result->ph_item_type_id)->name}}</td>
                                        <td nowrap="nowrap">{{@get_ph_packageing_masters(@$result->ph_packaging_id)->name}}</td>
                                        <td nowrap="nowrap">{{@get_ph_category_master_by_id(@$result->ph_category_id)->name}}</td>
                                        <td nowrap="nowrap">{{@get_ph_company_masters(@$result->company_id)->company_name}}</td>
                                        <td nowrap="nowrap">{{@$result->created_at}}</td>
                                        <!-- <td>
                                            <form method="post" action="javascript:void(0)">
                                            
                                                <input type="hidden" name="id" value="{{@$result->id}}"> -->
                                                <?php 
                                                    // if(@$result->status==1)
                                                    // {
                                                    //     $class = 'label label-sm label-success';
                                                    //     $class_name = 'Active';
                                                    //  }
                                                    //  else
                                                    //  {
                                                    //      $class="label label-sm label-danger";
                                                    //      $class_name = 'Inactive';
                                                    //  }
                                                ?>
                                                <!-- <button type="submit" class=""></button>
                                            </form>
                                        </td> -->
                                        <td nowrap="nowrap">
                                            
                                            <form method="post" action="javascript:void(0)">
                                            @csrf
                                                <a href="{{url('pharmacy/update-item-master/'.$result->item_code)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <!-- <input type="hidden" name="id" value="{{@$result->id}}">
                                                <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash-o "></i></button> -->
                                            </form>
                                        </td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <div class="row pagination" >
                            {{ $results->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
       
    </div>
</div>
@endsection()
