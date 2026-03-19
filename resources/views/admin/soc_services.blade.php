@extends('layouts/app')
<style>
    table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 1px solid #ddd;
    }

    th, td {
    text-align: left;
    padding: 8px;
    }

    tr:nth-child(even){background-color: #f2f2f2}
</style>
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
                    <li><a class="parent-item"
                            href="{{url('admin/soc-master')}}">SOC Master</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item"
                            href="{{url('/admin/soc-billing-head/'.@$page_data['tpa_id'])}}">Billing Head</a>&nbsp;<i class="fa fa-angle-right"></i>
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
        <div class="row btn_list">
            <div class="col-md-12">
               
                <div class="card">
                    <form method="post" action="{{url($page_data['store_url'])}}">
                        @csrf
                        <div class="card-body ">
                            <div class="row table-padding">
                                <div class="col-md-3 col-sm-3 col-xs-3">
                                    <div class="btn-group">
                                        <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> List</div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-scrollable">
                                <table class=""
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th  style="width: 30%;">Service </th>
                                            <th  style="width: 30%;">Code </th>
                                            <?php  
                                                $wards = DB::table('ward_masters')->where('status',1)->orderBy('priority','ASC')->get();
                                                foreach($wards as $ward){?>
                                            <th> <?php echo $ward->name;?> </th>
                                            <?php }?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=0; if(count($results)>0){foreach($results as $result){
                                                $i++;
                                        ?>
                                        
                                        <tr class="odd gradeX">
                                            <td style="width: 200%;" nowrap>{{$i}}
                                                {{@$result->service_name}}
                                                <input type="hidden" name="tpa_id" value="{{$page_data['tpa_id']}}">
                                                <input type="hidden" name="billing_head_id" value="{{$page_data['billing_head_id']}}">
                                                <input type="hidden" name="service_head_id" value="{{$page_data['service_head_id']}}">
                                            </td>
                                            <td>
                                            <?php $soc_services_code = DB::table('soc_services')->select('code')->where(['company_id'=>$page_data['tpa_id'],'billing_head_id'=>$page_data['billing_head_id'],'service_head_id'=>$page_data['service_head_id'],'service_master_id'=>$result->id])->first();

                                            ?>
                                                <input type="text" style="width:80px" class="soc_service_charge" name="soc_service_charge[]" data-tpa_id="{{$page_data['tpa_id']}}" data-billing_head_id="{{$page_data['billing_head_id']}}" data-service_master_id="{{$result->id}}" data-service_head_id="{{$page_data['service_head_id']}}" data-ward_id="0" data-serviceFor="code" value="{{$soc_services_code->code}}">
                                            </td>
                                            <?php $j= 0; foreach($wards as $ward){?>
                                            <td>

                                                <input type="hidden" name="service_master_id[]" value="{{$result->id}}">
                                                <input type="hidden" name="ward_id[]" value="{{$ward->id}}">
                                                <?php $soc_services = DB::table('soc_services')->select('soc_charge')->where(['company_id'=>$page_data['tpa_id'],'billing_head_id'=>$page_data['billing_head_id'],'service_head_id'=>$page_data['service_head_id'],'service_master_id'=>$result->id,'ward_id'=>$ward->id])->first();
                                                if($soc_services==true)
                                                {
                                                    echo '<input type="text" style="width:80px" name="soc_service_charge[]" class="soc_service_charge" data-tpa_id="'.$page_data['tpa_id'].'" data-billing_head_id="'.$page_data['billing_head_id'].'" data-service_master_id="'.$result->id.'" data-service_head_id="'.$page_data['service_head_id'].'" data-ward_id="'.$ward->id.'" value="'.$soc_services->soc_charge.'" data-serviceFor="price">';
                                                }
                                         
                                                else
                                                {?>
                                                  
                                                <input type="text" style="width:80px" class="soc_service_charge" name="soc_service_charge[]" data-tpa_id="{{$page_data['tpa_id']}}" data-billing_head_id="{{$page_data['billing_head_id']}}" data-service_master_id="{{$result->id}}" data-service_head_id="{{$page_data['service_head_id']}}" data-ward_id="{{$ward->id}}" data-serviceFor="price">
                                                <?php 
                                                }
                                                ?>
                                            </td>
                                            <?php }?>
                                        </tr>
                                        <?php } }else{?>
                                        <tr>
                                            <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                        </tr>
                                        <?php }?>
                                    </tbody>
                                </table>
                                {!! $results->links() !!}
                            </div>
                            <div class="row pagination" >
                    
                            </div>
                            <div class="row">
                                
                                <!-- <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                </div> -->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
        
        </div>
        <!-- close form here -->
    </div>
</div>

@endsection()