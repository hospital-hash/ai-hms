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
       
        <a href="{{url('diagnostics/master/template-master')}}" class="btn btn-info m-r-20 list_button">Add New</a><p></p>
        <div class="row <?php if(@$id){echo "list";}else{echo '';}?> ">
            <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                <table class="table table-striped table-hover full-width"  id="excel_export_data">
                    <thead>
                        <tr class="theade_tr_style" style="font-size: 12px;">
                            <th nowrap> Sr No    </th>
                            <th nowrap>Template </th>
                            <th nowrap>Service Head	 </th>
                            <th nowrap>Service </th>
                            <th nowrap> Action  </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($results['template_master'] as $tmp_master)
                        <tr>
                            <td>{{@++$i;}}</td>
                            <td>{{$tmp_master->template_title}}</td>
                            <td>
                                <?php echo $tmp_master->service_head_name;
                                    // $service_head = explode(', ',$tmp_master->service_head_id);
                                    // for($j=0; $j < count($service_head); $j++){
                                    //     echo get_service_head($service_head[$j])->name.', ';
                                    // }
                                ?>
                            </td>
                            <td>
                                <?php echo $tmp_master->service_master_name;
                                    // $service_master = explode(', ',$tmp_master->service_master_id);
                                    // for($i=0; $i < count($service_master); $i++){
                                    //     echo get_service_master_code($service_master[$i])->service_name.', ';
                                    // }
                                ?>
                            </td>
                            <td nowrap>
                                <a href="{{url('diagnostics/master/'.$tmp_master->id.'/edit-template-master/'.$tmp_master->timestamp)}}" class="btn btn-info m-r-20" >Edit</a>
                                <a href="{{url('diagnostics/master/'.$tmp_master->id.'/delete-template-master/'.$tmp_master->timestamp)}}" class="btn btn-info m-r-20" >Delete</a>
                            </td>
                        </tr>   
                        @empty

                        @endforelse
                        
                    </tbody>
                </table>
            </div>
        </div>
       
        
        <!-- close form here -->
        
    </div>
</div>
@endsection()