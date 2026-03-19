<h2 align="center">STORE GATE PASS</h2>

Gate Pass No : {{$data->gate_pass_no}} <br>
Date : {{$data->gate_pass_date}} <br>
Vendor : {{$data->vendor_name}}

<table border="1" width="100%">

<tr>

<th>Item</th>
<th>Batch</th>
<th>Model</th>
<th>Brand</th>
<th>Qty</th>

</tr>

@foreach($items as $item)

<tr>

<td>{{$item->item_id}}</td>
<td>{{$item->batch_no}}</td>
<td>{{$item->model_no}}</td>
<td>{{$item->company_brand}}</td>
<td>{{$item->quantity}}</td>

</tr>

@endforeach

</table>