@extends('layouts/app')

@section('body_container')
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
        <div class="row <?php if(@$id){echo "";}else{echo 'form';}?> ">
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?>{{url('diagnostics/master/'.$id.'/update-template-master/'.$timestamp)}}<?php }else{ ?>{{url('diagnostics/master/store-template-master')}}<?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2">
                                    <a href="{{url('diagnostics/master/template-list')}}" class="btn btn-info m-r-20">List</a>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Service Head  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class diagnostic_service_head_id" name="service_head_id" required  data-post_url="{{url('diagnostics/get_diagnostic_service_master_by_service_head_id')}}">
                                    <option value="">~~ Select One ~~</option>
                                        <?php //$array_service_head = explode(', ',$page_data['template']->service_head_id);?>
                                        @foreach($results['service_head'] as $service_head)
                                        <option value="{{$service_head->id}}" @if($service_head->id==$page_data['template']->service_head_id)) selected @endif >{{$service_head->name}} </option>
                                        @endforeach
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Service  </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class response_class" required name="service_master_id">
                                    <?php if($page_data['template']){?>
                                    <option value="{{$page_data['template']->service_master_id}}">{{$page_data['template']->service_master_name}}</option>
                                    <?php }else{?>
                                    <option value="">~~ Select One ~~</option>
                                    <?php }?>
                                    <?php 
                                        // $array_service_master_code = explode(', ',$page_data['template']->service_master_id);
                                        // $array_service_master_name = explode(', ',$page_data['template']->service_master_name);
                                        // for($smaster = 0; $smaster<count($array_service_master_code); $smaster++)
                                        // {
                                            // echo '<option value="'.$array_service_master_code[$smaster].'" selected>'.$array_service_master_name[$smaster].'</option>';
                                        // }
                                    ?>
                                    
                                       
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Template Title  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" required name="template_title"  id="template_title" value="{{$page_data['template']->template_title}}">
                                </div>
                            </div>
                            <!-- <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Template Title  
                                </label>
                                <div class="col-lg-4 col-md-4">
                                    <input type="text" class="form-control" required name="template_title"  id="template_title" value="{{$page_data['template']->template_title}}">
                                </div>
                            </div> -->
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Template Detail </label>
                            </div>
                            <hr>
                            <div class="form-group row">
                                <div class="col-lg-12 col-md-12">
                                    <!-- <textarea name="template_details" required id="formsummernote" cols="10" rows="5"> {{$page_data['template']->template_details}}</textarea> -->
                                    <textarea id="editor" class="form-control" name="template_details" required>
                                        {{$page_data['template']->template_details}}
                                    </textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-10 col-md-10 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                    <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Reset</a>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
        
        <!-- close form here -->
        
    </div>
</div>
@endsection()