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
                <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?> <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2"></div>
                                <label class="col-lg-2 col-md-2 control-label">UHID</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control uhid" name="uhid"  id="uhid" required>
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <input type="checkbox" name="duplicate"  id="duplicate">
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Go</button>
                                </div>
                                <div class="col-lg-2 col-md-2"></div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
        <!-- open charge here -->
        <!-- close charge here -->
        <div class="row btn_list">
            <!-- <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap> UHID</th>
                                        <th nowrap> OPID	</th>
                                        <th nowrap>Patient</th>
                                        <th nowrap> Department</th>
                                        <th nowrap> Charge</th>
                                        <th nowrap> Paid</th>
                                        <th nowrap> Discount</th>
                                        <th nowrap> Refund</th>
                                        <th nowrap> Deduction</th>
                                        <th nowrap> Write Off	</th>
                                        <th nowrap> Outstanding</th>
                                        <th nowrap> Company</th>
                                        <th nowrap> Bill No	</th>
                                        <th nowrap> Bill Date	</th>
                                        <th nowrap> Days</th>
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    <tr class="odd gradeX">
                                        <td colspan="16" align="center">No Data Available Yet!</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
        <!-- open form here -->
        
        
        <!-- close form here -->
        
    </div>
</div>
@endsection()