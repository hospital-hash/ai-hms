@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
<div class="page-content">

<div class="card card-box">

<div class="card-head">
<header>Store Gate Pass</header>
</div>

<div class="card-body">

<form method="POST" action="{{route('gatepass.save')}}">
@csrf

<div class="row">

<div class="col-md-4">
<label>Vendor</label>
<input type="text" name="vendor" class="form-control">
</div>

<div class="col-md-4">
<label>From Store</label>
<input type="text" name="from_store" class="form-control">
</div>

<div class="col-md-4">
<label>Date</label>
<input type="date" class="form-control" value="{{date('Y-m-d')}}">
</div>

</div>

<hr>

<div class="row">

<div class="col-md-6">
<label>Search Item</label>
<input type="text" id="item_search" class="form-control">
</div>

</div>

<div id="search_result" class="list-group"></div>

<br>

<table class="table table-bordered">

<thead>

<tr>
<th>Item</th>
<th>Batch</th>
<th>Model</th>
<th>Brand</th>
<th>Qty</th>
<th>Return Repair</th>
<th>Remove</th>
</tr>

</thead>

<tbody id="item_table"></tbody>

</table>

<div class="text-center">

<button class="btn btn-success">
Generate Gate Pass
</button>

</div>

</form>

</div>
</div>

</div>
</div>

@endsection



@section('script')

<script>

$("#item_search").keyup(function(){

var keyword=$(this).val();

$.ajax({

url:"{{route('gatepass.search')}}",
type:"GET",
data:{keyword:keyword},

success:function(data){

var html="";

$.each(data,function(i,item){

html+="<div class='list-group-item item_select' data-id='"+item.id+"' data-name='"+item.item_name+"' data-batch='"+item.batch_no+"' data-model='"+item.model_no+"' data-brand='"+item.company_brand+"'>"+item.item_name+" | "+item.batch_no+"</div>";

});

$("#search_result").html(html);

}

});

});



$(document).on("click",".item_select",function(){

var name=$(this).data("name");
var batch=$(this).data("batch");
var model=$(this).data("model");
var brand=$(this).data("brand");
var id=$(this).data("id");

var row="<tr>";

row+="<td>"+name+"<input type='hidden' name='item_id[]' value='"+id+"'></td>";

row+="<td>"+batch+"<input type='hidden' name='batch[]' value='"+batch+"'></td>";

row+="<td>"+model+"<input type='hidden' name='model[]' value='"+model+"'></td>";

row+="<td>"+brand+"<input type='hidden' name='brand[]' value='"+brand+"'></td>";

row+="<td><input type='number' name='qty[]' class='form-control'></td>";

row+="<td><select name='repair[]' class='form-control'><option>YES</option><option>NO</option></select></td>";

row+="<td><button type='button' class='btn btn-danger remove'>X</button></td>";

row+="</tr>";

$("#item_table").append(row);

$("#search_result").html("");

});



$(document).on("click",".remove",function(){

$(this).closest("tr").remove();

});

</script>

@endsection