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
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <form method="post" id="reject-form" action="{{url('pharmacy/transaction/sale/store-issue-to-patient/'.$type.'/'.$page_data['row']->uid)}}">
                        @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Requisition No </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="member_code"  id="member_code" onchange="location = this.value;">
                                            <option value="">~~ Select One ~~</option>
                                            <?php foreach($results as $result){?>
                                            <option value="{{url('pharmacy/transaction/sale/issue-to-patient/'.$type.'/'.$result->uid)}}" <?php if(@$page_data['row']->id==$result->id){echo 'selected';}?> >{{$result->order_no}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Date  
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  readonly="readonly" value="{{@$page_data['row']->created_at}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">User   
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="user_name" readonly="readonly" value="{{@$page_data['row']->created_by_name}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">IPID </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly="readonly" value="{{@$page_data['row']->ipid}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">UHID </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly="readonly" value="{{@$page_data['row']->ipdConsultation->member_code}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Name </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly="readonly" value="{{@$page_data['row']->ipdConsultation->patient_full_name}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Company </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly="readonly" value="{{@$page_data['row']->ipdConsultation->company_name}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Department </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly="readonly" value="{{@$page_data['row']->ipdConsultation->department_name}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Ward </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly="readonly" value="{{@$page_data['row']->ipdConsultation->subWard->name}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <div class="table-scrollable">
                                <?php 
                                    $output = '';
                                    if($page_data['pharmacy'] || $page_data['mrd'])
                                    {?>
                                        
                                        <table class="table table-striped table-hover full-width"
                                            id="example4">
                                            <thead>
                                                <tr class="theade_tr_style">
                                                    <th> Sr No	 </th>
                                                    <th> Item </th>
                                                    <!-- <th> Unit </th> -->
                                                    <th> Dosage </th>
                                                    <th> Batch- (Qty) - (MRP) <span class="required_asterisk">*</span> </th>
                                                    <th> Days </th>
                                                    <th>Request Quantity </th>
                                                    <th>Issue Quantity </th>
                                                    <th> Special Instruction </th>
                                                    <th> Remarks </th>
                                                    <th> Action </th>
                                                </tr>
                                            </thead>
                                            <tbody id="cart-table-body">
                                            <?php $i = 0; ?>
                                            @if($type=='pharmacy')
                                            @foreach($page_data['pharmacy'] as $cart)
                                                <?php $batches = DB::table('ph_grn_batches')->where(['item_id' => $cart->ph_item_master_id])->get(); $i++; ?>
                                                <tr class="odd gradeX main-row" data-cart-id="{{ $cart->id }}" id="cart-row-{{ $cart->id }}">
                                                    <td nowrap> 
                                                        &nbsp;&nbsp;&nbsp;

                                                        <i class="fa fa-plus add-row-btn text-success" aria-hidden="true" style="cursor:pointer;" title="Add Row" data-cart-id="{{ $cart->id }}"></i>
                                            
                                                    </td>
                                                    <td nowrap>{{ $cart->phItemMaster->name }}</td>
                                                    <!-- <td>{{ $cart->phItemMaster->unit }}</td> -->
                                                    <td nowrap>{{ $cart->dosage }}</td>
                                                    <td nowrap>
                                                        <select class="form-control" name="batch_id_{{ $cart->id }}" style="width:250px;">
                                                            <option value="">Select Batch & Qty & MRP</option>
                                                            @foreach ($batches as $batch)
                                                                @php
                                                                    /*$hasLooseQty = $batch->loose_qty > 0;
                                                                    $today = now()->startOfDay();
                                                                    $currentMonth = $today->format('Ym');

                                                                    $expiryMonth = null;
                                                                    try {
                                                                        $expiry = \Carbon\Carbon::parse($batch->expiry_date)->endOfMonth();
                                                                        $expiryMonth = $expiry->format('Ym');
                                                                    } catch (\Exception $e) {
                                                                        $expiryMonth = null; // or handle it differently
                                                                    }*/
                                                                    $hasLooseQty = $batch->loose_qty > 0;
                                                                    $current_date = date('Y-m-d');
                                                                    $exp_last_day = date("Y-m-t", strtotime($batch->expiry_date . '-01'));
                                                                @endphp

                                                                {{-- @if ($hasLooseQty && $expiryMonth > $currentMonth) --}}
                                                                @if ($hasLooseQty && $exp_last_day >= $current_date)
                                                                    <option value="{{ $batch->id }}">
                                                                        {{ $batch->batch_no }} - ({{ $batch->loose_qty }}) - ({{ $batch->mrp }})
                                                                    </option>
                                                                @endif
                                                            @endforeach

                                                        </select>
                                                    </td>
                                                    <td nowrap>{{ $cart->days }}</td>
                                                    <td nowrap>{{ $cart->quantity }}</td>
                                                    <td nowrap><input type="text" name="quantity_{{ $cart->id }}"  class="form-control allow_only_mobile_number" style="width:100px;"
                                                    data-max="{{ $cart->quantity }}"></td>
                                                    <td nowrap>{{ $cart->special_instruction }}</td>
                                                    <td nowrap>{{ $cart->remarks }}</td>
                                                    <td nowrap>
                                                        <a href="javascript:void(0)" class="btn btn-info m-r-20 add-issue-btn" data-cart-id="{{ $cart->id }}" data-source="parent">Add</a> 
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @endif
                                            <!-- ############################################ -->
                                             @if($type=='mrd')
                                            @foreach($page_data['mrd'] as $mrd)
                                                <tr class="odd gradeX main-row">
                                                    <td>{{++$j}}</td>
                                                    <td>{{ $mrd->phItemMaster->name }}</td>
                                                    <td>{{ $mrd->dosage }}</td>
                                                    <td>{{ $mrd->phGrnBatch->batch_no }}</td>
                                                    <td>{{ $mrd->days }}</td>
                                                    <td>{{ $mrd->quantity }}</td>
                                                    <td>{{ $mrd->session_qty }}</td>
                                                    <td>{{ $mrd->special_instruction }}</td>
                                                    <td>{{ $mrd->remarks }}</td>
                                                    <td></td>
                                                </tr>
                                            @endforeach
                                            @endif
                                            </tbody>
                                        </table>
                                        <div class="form-group row">
                                        <label class="col-lg-10 col-lg-1o control-label">
                                        </label>
                                        @if($type=='mrd')
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" name="submit" value="accept" class="btn btn-info m-r-20">Accept</button>
                                            <button type="submit" name="submit" value="reject" class="btn btn-danger m-r-20" id="reject-btn">Reject</button>
                                            <a href="{{url('pharmacy/transaction/sale/issue-to-patient/'.$type)}}" class="btn btn-default">Reset</a>
                                        </div>
                                        @endif
                                    </div>
                                    <?php } ?>
                            </div>
                        </div>
                        <br>
                        <div class="table-scrollable sessionCartData">
                            <?php 
                                $output = '';
                                use App\Models\MRD\NursingCareIpdPharmacyCart;
                                $page_data['sessioncarts'] = NursingCareIpdPharmacyCart::with('phItemMaster','phGrnBatch')->where(['nursing_care_ipd_ph_id'=>$page_data['row']->id,'session_status'=>1])->get();
                                if(!empty($page_data['sessioncarts']) && $page_data['sessioncarts']->isNotEmpty() && ($type=='pharmacy'))
                                {?>
                                    
                                    <table class="table table-striped table-hover full-width"
                                        id="example4">
                                        <thead>
                                            <tr class="theade_tr_style">
                                                <th> Sr No	 </th>
                                                <th> Item </th>
                                                <th> Unit </th>
                                                <th> Dosage </th>
                                                <th> Batch <span class="required_asterisk">*</span> </th>
                                                <th> Days </th>
                                                <th>Request Quantity </th>
                                                <th>Issue Quantity </th>
                                                <th> Special Instruction </th>
                                                <th> Remarks </th>
                                                <th> Action </th>
                                            </tr>
                                        </thead>
                                        <tbody id="cart-table-body">
                                        @foreach($page_data['sessioncarts'] as $sCart)
                                            <tr class="odd gradeX main-row">
                                                <td>{{++$j}}</td>
                                                <td>{{ $sCart->phItemMaster->name }}</td>
                                                <td>{{ $sCart->phItemMaster->unit }}</td>
                                                <td>{{ $sCart->dosage }}</td>
                                                <td>{{ $sCart->phGrnBatch->batch_no }}</td>
                                                <td>{{ $sCart->days }}</td>
                                                <td>{{ $sCart->quantity }}</td>
                                                <td>{{ $sCart->session_qty }}</td>
                                                <td>{{ $sCart->special_instruction }}</td>
                                                <td>{{ $sCart->remarks }}</td>
                                                <td>
                                                    <a href="{{url('pharmacy/transaction/sale/'.$sCart->uid.'/remove-nursing-session-cart-item')}}" class="btn btn-info m-r-20">Remove</a> 
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-lg-1o control-label">
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="{{url('pharmacy/transaction/sale/ph-issue-to-patient')}}" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                <?php } ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- open form here -->
        <!-- close form here -->
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



<script>
    $(document).ready(function() {

        $('#reject-form').on('submit', function(e) {
            // Show confirmation dialog
            if (!confirm('Are you sure you want to submit this form?')) {
                // If user clicks Cancel, prevent submission
                e.preventDefault();
                return false;
            }
            // If user clicks OK, allow normal form submission
            return true;
        });
        // Listen for input in any quantity field
        // $('input[name^="quantity_"]').on('input', function() {
        $(document).on('change', 'input[name^="quantity_"]', function () {
            const $input = $(this);
            const maxQty = parseInt($input.data('max'));
            const enteredQty = parseInt($input.val()) || 0;
            const $row = $input.closest('tr');
            const cartId = $row.data('cart-id');
            const $addIcon = $row.find(`.add-row-btn[data-cart-id="${cartId}"]`);

            if (enteredQty > maxQty) {
                $input.val('');
                alert('Invalid Quantity, issue quantity is equal to request quantity.');
                $addIcon.show(); // show the icon again
                return;
            }

            if (enteredQty === 0) {
                $addIcon.show();
            } else {
                $addIcon.hide();
            }
        });
    });
</script>

<script>
$(document).on('click', '.add-issue-btn', function () {
    const $btn = $(this);
    const cartId = $btn.data('cart-id');
    const source = $btn.data('source');

    // Find the parent <tr> or scoped container
    const $row = $btn.closest('tr');

    // Get the selected batch and quantity from the same row
    const batchId = $row.find(`select[name="batch_id_${cartId}"]`).val();
    const quantity = $row.find(`input[name="quantity_${cartId}"]`).val();

    if (!batchId || !quantity) {
        get_warning_alert_msg("Please select a batch and enter quantity.");
        return;
    }
    const sendUrl = "{{url('pharmacy/transaction/sale/session-store-issue-to-patient')}}";
    $.ajax({
         url: sendUrl, // Laravel route for storing the issue
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            cart_id: cartId,
            batch_id: batchId,
            quantity: quantity,
            source: source,
        },
        success: function (response) {
            if (response.status === 'success') {
                // Replace the session cart area with the new HTML
                $('.sessionCartData').html(response.html);
                $('.sessionCartData').load(' .sessionCartData');
                get_success_alert_msg(response.message);
            } else {
                get_warning_alert_msg(response.message);
                //alert("Error: " + response.message);
            }
        },
        // error: function (xhr) {
        //     // let errorMsg = xhr.responseJSON?.message || 'Something went wrong.';
        //     // get_warning_alert_msg("Error: " + response.message);
        // }
    });
});
</script>

<script>
$(document).on('click', '.add-row-btn', function () {
    let cartId = $(this).data('cart-id');

    // Check if a row already exists
    if ($(`#sub-row-${cartId}`).length) {
        get_warning_alert_msg("Row already added.");
        return;
    }
    const sendUrl = "{{url('pharmacy/transaction/sale/get-pharmacy-items-by-formula')}}";
    $.ajax({
        url: sendUrl +'/'+ cartId,
        method: 'GET',
        success: function (response) {
            console.log(response);
            if (response.success) {
                let data = response.data;
                let items = response.items;
                // ${data.items.map(item => `<option value="${item.id}">${item.name}</option>`).join('')}
                // Build new row with dropdown
                // <select class="form-control item-dropdown item-select" data-cart-id="${cartId}">
                //     <option value="">Select Item</option>
                //     ${items.map(item => `<option value="${item.id}">${item.name}</option>`).join('')}
                // </select>
                let newRow = `
                    <tr id="sub-row-${cartId}" class="sub-row">
                        <td></td>
                        <td>
                            <input type="text" name="item_name" autocomplete="off" autofill="off" id="item_name_${cartId}" class=" form-control pharmacy_purchase_sale_input item_name" style="width:200px;" data-itemFor="pharmacy_issue" data-cart-id="${cartId}" >
                            <input type="hidden" name="item_id" id="item_id_${cartId}" class="form-control pharmacy_purchase_sale_input item_id">
                            <div class="col-md-4 show_items_${cartId}" style="width: 294px;">

                            </div>
                        </td>
                        <td class="dosage-${cartId}">${data.dosage}</td>
                        <td>
                            <select class="form-control item-dropdown batch-dropdown" name="batch_id_${cartId}" data-cart-id="${cartId}">
                                <option value="">Select Batch</option>
                            </select>
                        </td>
                        <td>${data.days}</td>
                        <td>${data.quantity}</td>
                        <td>
                            <input type="text" name="quantity_${cartId}" class="form-control allow_only_mobile_number" style="width:100px;" data-max="${data.quantity}">
                        </td>
                        <td></td>
                        <td>${data.remarks}</td>
                        <td>
                            <a href="javascript:void(0)" class="btn btn-info m-r-20 add-issue-btn" data-cart-id="${cartId}" data-source="child">Add</a> 
                        </td>
                    </tr>
                `;

                // Append after the current cart row
                $(`#cart-row-${cartId}`).after(newRow);
            }
            else
            {
                get_warning_alert_msg(response.message);
            }
        }
    });
});
// ############################################################
// $(document).on('change', '.item-select', function () {
$(document).on('click', '.select_item', function () {
   
    let $itemSelect = $(this);
    let cartId = $itemSelect.data('cart-id');
    // let itemId = $itemSelect.val();
    let itemId = $itemSelect.data('item_id');
    let itemName = $itemSelect.data('item_name');
    $('#item_id_'+cartId).val(itemId);
    $('#item_name_'+cartId).val(itemName);
    $('.show_items_'+cartId).hide();
   
    if (!itemId) {
        return;
    }

    const batchUrl = "{{ url('pharmacy/transaction/sale/get-batches-by-item') }}"; // Laravel route

    $.ajax({
        url: `${batchUrl}/${itemId}`,
        method: 'GET',
        success: function (response) {
            if (response.success) {
                let batches = response.batches;

                let $batchDropdown = $(`#sub-row-${cartId}`).find('.batch-dropdown');
                $batchDropdown.empty().append(`<option value="">Select Batch</option>`);

                batches.forEach(batch => {
                    $batchDropdown.append(`
                        <option value="${batch.id}">
                            ${batch.batch_no} - (${batch.loose_qty})
                        </option>
                    `);
                });
            } else {
                get_warning_alert_msg(response.message);
            }
        },
        error: function () {
            get_warning_alert_msg("Failed to load batches.");
        }
    });
});


</script>







<!-- <script>
$(document).ready(function () {

    function reindexSerialNumbers() {
        $('#cart-table-body tr').each(function(index) {
            $(this).find('td:first').contents().filter(function () {
                return this.nodeType === 3;
            }).first().replaceWith((index + 1) + ' ');
        });
    }
    const sendUrl = "{{url('pharmacy/transaction/sale/get-pharmacy-items-by-formula')}}";
    function loadItems($selectElement, cartId) {
        $.ajax({
            url: sendUrl +'/'+ cartId,
            method: 'GET',
            success: function (response) {
                $selectElement.empty().append('<option value="">Select Item</option>');
                $.each(response.items, function(index, item) {
                    $selectElement.append('<option value="' + item.id + '">' + item.name + '</option>');
                });
            },
            error: function () {
                $selectElement.empty().append('<option value="">No Items Found</option>');
            }
        });
    }

    $(document).on('click', '.add-row-btn', function () {
        var $mainRow = $(this).closest('tr');
        var cartId = $mainRow.data('cart-id');
        var $clonedRow = $mainRow.clone();

        // Reset inputs
        $clonedRow.find('input[type="text"]').val('');
        $clonedRow.find('select').val('');
        $clonedRow.find('input[type="checkbox"]').prop('checked', false);

        // Replace plus icon with minus icon
        $clonedRow.find('.add-row-btn').remove();
        $clonedRow.find('td:first').prepend('<i class="fa fa-minus remove-row-btn text-danger" aria-hidden="true" style="cursor:pointer;" title="Remove Row"></i>&nbsp;&nbsp;&nbsp;');

        // Replace the item <td> (second cell) with a <select>
        var $itemCell = $clonedRow.find('td').eq(1); // second column
        var $select = $('<select>', {
            class: 'form-control item-select',
            'data-cart-id': cartId,
            name: 'item_id_' + cartId
        }).append('<option value="">Loading...</option>');
        $itemCell.html($select);

        // Append cloned row
        $mainRow.after($clonedRow);
        reindexSerialNumbers();

        // Load item options via AJAX
        loadItems($select, cartId);
    });

    

    $(document).on('click', '.remove-row-btn', function () {
        $(this).closest('tr').remove();
        reindexSerialNumbers();
    });

    $(document).on('input', 'input[name^="quantity_"]', function () {
        var max = parseFloat($(this).attr('data-max')) || Infinity;
        var value = parseFloat($(this).val());

        if (value > max) {
            alert('Issue quantity cannot exceed remaining request quantity (' + max + ').');
            $(this).val('');
        }
    });

});
</script> -->



<!-- <script>
$(document).ready(function () {
    // Function to reindex serial numbers
    function reindexSerialNumbers() {
        $('#cart-table-body tr').each(function(index) {
            $(this).find('td:first').contents().filter(function () {
                return this.nodeType === 3; // only update text nodes
            }).first().replaceWith((index + 1) + ' ');
        });
    }

    // Handle Add Row
    $(document).on('click', '.add-row-btn', function () {
        var $mainRow = $(this).closest('tr');
        var cartId = $mainRow.data('cart-id');
        var $clonedRow = $mainRow.clone();

        // Clear cloned row's inputs
        $clonedRow.find('input[type="text"]').val('');
        $clonedRow.find('select').val('');
        $clonedRow.find('input[type="checkbox"]').prop('checked', false);

        // Replace add icon with remove icon
        $clonedRow.find('.add-row-btn').remove();
        $clonedRow.find('td:first').prepend('<i class="fa fa-minus remove-row-btn text-danger" aria-hidden="true" style="cursor:pointer;" title="Remove Row"></i>&nbsp;&nbsp;&nbsp;');

        // Add class for easier identification
        $clonedRow.addClass('cloned-row');

        // Insert below the original
        $mainRow.after($clonedRow);

        // Reindex Sr No
        reindexSerialNumbers();
    });

    // Handle Remove Row
    $(document).on('click', '.remove-row-btn', function () {
        $(this).closest('tr').remove();
        reindexSerialNumbers();
    });
});
</script> -->
@endsection()
