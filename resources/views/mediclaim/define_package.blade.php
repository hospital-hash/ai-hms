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
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="
                    <?php if(@$id){?>
                        {{url('mediclaim/master/'.@$id.'/edit-define-package')}}
                    <?php }else{ ?>
                        {{url('mediclaim/master/store-define-package')}}
                    <?php }?>
                    " group_codeenctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            @include('mediclaim/package_manager_menu')
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Group Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class group_code" name="group_code"  required>
                                        <option value="">~~ Select One ~~</option>
                                        @foreach($page_data['define_group'] as $define_group)
                                        <option value="{{$define_group->group_code}}" <?php if($result_row->group_code==$define_group->group_code){ ?>selected <?php }?>}>{{$define_group->group_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Package Head</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class package_head_id" name="package_head_id" required>
                                        <option value="">~~ Select One ~~</option>
                                        <?php 
                                            $packageHead = DB::table('mediclaim_package_heads')->where(['id'=>$result_row->package_head_id])->first();
                                            if($packageHead){
                                        ?>
                                        <option value="{{$packageHead->id}}" selected>{{$packageHead->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Package Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <input class="form-control" name="package_name" required value="{{$result_row->package_name}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-10 col-md-10 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20 form_submit_button">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
        <!-- open charge here -->
        <div class="row service_charge">
            <div class="col-md-12">
                <!-- session services open -->
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable opd_cart_list">
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th> Group Name	 </th>
                                            <th> Package Head Name	 </th>
                                            <th> Package Name	 </th>
                                            <th> Status </th>
                                            <th> Created At </th>
                                            <th width="10%"> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart_tbody">
                                        @php $i=1; @endphp
                                        @forelse($page_data['define_package'] as $define_package)
                                        <tr class="odd gradeX">

                                            <td>{{$i++}}</td>
                                            <td>{{$define_package->group_name}}</td>
                                            <td>{{$define_package->package_head_name}}</td>
                                            <td>{{$define_package->package_name}}</td>
                                            <td>
                                                <a href="{{url('mediclaim/master/'.$define_package->id.'/define-package-status')}}">
                                                    @if($define_package->status==1)
                                                        Active
                                                    @else
                                                        In-Active
                                                    @endif
                                                </a>
                                            </td>
                                            <td>{{$define_package->created_at}}</td>
                                            <td><a href="{{url('mediclaim/master/'.$define_package->id.'/edit-define-package')}}" class="btn btn-info m-r-20">Edit</a></td>
                                        </tr>
                                        @empty
                                        
                                        <tr>
                                            <td colspan="9"><span>No Data Added Yet!!!</span></td>
                                        </tr>
                                        @endforelse
                                        <?php ?>
                                        
                                    </tbody>
                                </table>
                        </div>
                    </div>
                </div>
                <!-- session services close -->
            </div>
        </div>
        <!-- close charge here -->
    </div>
</div>
@endsection()