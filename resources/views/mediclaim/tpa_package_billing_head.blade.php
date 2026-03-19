@extends('layouts/app')

@section('body_container')


<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title">Surgical Package List</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item"
                            href="{{url('mediclaim/master/surgical-package')}}">Surgical Package TPA</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn">  Billing Heads</li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <form method="post" action="">
                        @csrf
                        <div class="card-body ">
                            <div class="row table-padding">
                                <div class="col-md-3 col-sm-3 col-xs-3">
                                    <div class="btn-group">
                                        <div class="btn_title" style="font-size:20px;">Surgical Package Billing Heads</div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-scrollable">
                                <table class="table table-hover table-checkable order-column full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th></th>
                                            <th> Billing Head </th>
                                            <th> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; if(count($results)>0){foreach($results as $result){
                                        ?>
                                        <tr class="odd gradeX">
                                            <td>{{@$i++}}</td>
                                            <td>{{@$result->name}}</td>
                                            <td>
                                                <a href="{{url('mediclaim/master/tpa-packages/'.$tpaId.'/tpa-package-billing-head-packages/'.$tpaTime.'/'.$result->id)}}" class="btn btn-primary btn-xs">
                                                Packages
                                                </a>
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
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php }?>

    </div>
</div>


@endsection()