@extends('layouts/app')

@section('body_container')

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
                    <form method="post" action="{{url('pharmacy/transaction/intra-store/store-intra-store-receive')}}" autocomplete="off" class="submit_form">
                        @csrf
                        <div class="card-body " id="bar-parent5">
                                <div class="row">
                                   
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-lg-2 control-label">To Department</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="intra_store_id" class="form-control recive_intra_store_id">
                                                <option value="">Select</option>
                                                @forelse($results as $result)
                                                <option value="{{$result->intra_store_id}}">{{get_ph_intra_store_by_id($result->intra_store_id)->name}}</option>
                                                @empty

                                                @endforelse
                                                
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-md-2"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Receive</button>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    <div class="row">
                                        <div class="form-group row">
                                            @include('search_filters.from_date')
                                            @include('search_filters.to_date')
                                            <div class="col-lg-2 col-md-2">
                                                <button type="submit" class="btn btn-info m-r-20">Go</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                            
                        </div>
                        <div class="table-scrollable return_response">
                            
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
<br><br>
@endsection()
