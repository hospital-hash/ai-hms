$('#sale_item_name').focus();

///////////////////////////////////////////////////////////////////
//////// script for pharmacy >> transaction >> purchase////////////
///////////////////////////////////////////////////////////////////
$(document).on('change','#item_ptr', function(){
    var sale_price = $('#item_mrp').val();
    var item_ptr = $(this).val();
    if (parseInt(item_ptr) > parseInt(sale_price)) {
        get_success_alert_msg("Invalid PTR Amount.");
        $(this).val('');
    }
});







//////////  script for intra store approval requisition //////////
$('.current_strip').keyup(function() {
        let row_no = $(this).attr('data-row_id');
        let row_val = $(this).val();
        let strip_qty = $('#current_req_pack_qty_' + row_no).val();
        if (parseInt(row_val) > parseInt(strip_qty)) {
            alert('invalid quantity');
            $(this).val(strip_qty);
        }
    })
    $(document).on('change','#sale_return_deduction_amt', function(){
        const deduction_amt = $(this).val();
        const sale_return_total_amt = $('#sale_return_total_amt').val();
        const net_return_amount = sale_return_total_amt - deduction_amt;
        $('#net_return_amount').val(net_return_amount);
    })
    //////////  script for intra store request against issue    //////////
$('.pack_qantity').keyup(function() { 
        let row_no = $(this).attr('data-row_id');
        let pack_qty = $(this).val();
        let approve_loose_qty = $('#approve_loose_qty_' + row_no).val();
        let batch_loose_qty = $('#batch_loose_qty_' + row_no).val();
        let item_unit = $('#item_unit' + row_no).val();
        let loose_quantity = pack_qty * item_unit;
        let pending_strip = approve_loose_qty - loose_quantity;
        $('#loose_qty_' + row_no).val(loose_quantity);
        $('#pending_strip_' + row_no).val(pending_strip);
        if (parseInt(loose_quantity) > parseInt(approve_loose_qty)) {
            get_success_alert_msg("Invalid Quantity");
            $(this).val('');
            $('#loose_qty_' + row_no).val('');
            $('#pending_strip_' + row_no).val('');
            // if (parseInt(loose_quantity) > parseInt(approve_loose_qty)) {
            //     get_success_alert_msg("Invalid Quantity");
            //     $(this).val('');
            //     $('#loose_qty_' + row_no).val('');
            //     $('#pending_strip_' + row_no).val('');
            // }
        }
    })
    //////////  script for intra store receive    //////////
$(document).on('change', '.recive_intra_store_id', function() {
        let request_id = $(this).val();
        let post_url = "get_issue_request_by_store_id";
        let response_class = 'Ph_intra_store_request_against_issue_id';
        global_post_function_for_pharmacy(request_id, post_url, response_class);
    })
    //////////  script for direct issue //////////  
    /////   check pack quantity is less then batch quantity
$(document).on('keyup', '.pack_qty', function() {
    let item_unit = $('.item_unit').val();
    let item_sys_qty = $('.item_sys_qty').val();
    let pack_qty = $(this).val();
    let issue_qty = pack_qty * item_unit;
    // alert(item_sys_qty +' - '+issue_qty);
    if (parseInt(issue_qty) > parseInt(item_sys_qty)) {
        alert('invalid quantity');
        $(this).val('');
        $('.issue_quantity').val('');
    } else {
        $('.issue_quantity').val(issue_qty);
    }
})
// $(document).on('click','.check_focus',function(){
//     $('#sale_item_name').focus();
// })
$(document).on('click', '.add_item_in_cart', function() {
    let sale_item_name = $('.sale_item_name').val();
    let item_id = $('.item_id').val();
    let batch_no = $('.batch_no').val();
    let batch_id = $('.batch_id').val();
    let item_ptr = $('.item_ptr').val();
    let exp_date = $('.exp_date').val();
    let item_mrp = $('.item_mrp').val();
    let item_sys_qty = $('.item_sys_qty').val();
    let pack_qty = $('.pack_qty').val();
    let item_unit = $('.item_unit').val();
    let issue_quantity = $('.issue_quantity').val();
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: 'store-direct-issue-in-session-cart',
        method: 'get',
        data: { _token: token, sale_item_name: sale_item_name, item_id: item_id, batch_no: batch_no, batch_id: batch_id, item_ptr: item_ptr, exp_date: exp_date, item_mrp: item_mrp, item_sys_qty: item_sys_qty, pack_qty: pack_qty, item_unit: item_unit, issue_quantity: issue_quantity },
        success: function(return_response) {
            alert(return_response);
            $('.sale_item_name').val('');
            $('.batch_no').val('');
            $('.item_ptr').val('');
            $('.exp_date').val('');
            $('.item_mrp').val('');
            $('.item_sys_qty').val('');
            $('.pack_qty').val('');
            $('.item_unit').val('');
            $('.issue_quantity').val('');
            $('.direct_issue_session_cart').load(' .direct_issue_session_cart');
        }
    });
});
//////////  function for remove item is direct issue session cart   //////////
$(document).on("click", ".remove_direct_issue_cart_item", function() {
    let request_id = $(this).attr('data-cart_id');
    let post_url = 'remove_direct_issue_cart_item';
    let response_class = 'direct_issue_session_cart';
    global_function_for_remove_item(request_id, post_url, response_class)
});

//////////  function for intra store receive    //////////
$(document).on("change", '.all_data', function() {
    if ($(this).prop("checked") == true) {
        $('.all_issue_data').prop("checked", true);
        $('.issue_order_no').prop("checked", true);
    }
    if ($(this).prop("checked") == false) {
        $('.all_issue_data').prop("checked", false);
        $('.issue_order_no').prop("checked", false);
    }
})
$(document).on("change", '.all_issue_data', function() {
    let issue_no = $(this).attr('data-issue_no');
    if ($(this).prop("checked") == true) {
        $('.issue_order_no_' + issue_no).prop("checked", true);
        $('.issue_order_no_' + issue_no).prop("checked", true);
    }
    if ($(this).prop("checked") == false) {
        $('.issue_order_no_' + issue_no).prop("checked", false);
        $('.issue_order_no_' + issue_no).prop("checked", false);
    }
})
    $(document).on("change", '.issue_order_no', function() {
        let issue_no = $(this).attr('data-issue_no');
        if ($(this).prop("checked") == true) {
            $('.all_issue_data_' + issue_no).prop("checked", true);
        }
        if ($(".issue_order_no:checked").length == 0) {
            $('.all_issue_data_' + issue_no).prop("checked", false);
        }
    })
    //////////  script for issue to patient     //////////
    //  make store id desable
    $(document).on('change', '#intra_store_id', function() {
        const url = $(this).attr('data-url');
        removeAlldepartmentSessionCartItem(url);
        let store_id = $(this).val();
        if ($(this).val() == '') {
            alert('blank');
        } else {
            document.getElementById("intra_store_id").disabled = true;
            $('.store_id').val(store_id);

        }
    })
    function removeAlldepartmentSessionCartItem(url)
    {
        $.ajax({
            url: url,
            method: 'get',
            success: function(return_response) {
                console.log(return_response);
                $('.show_issue_item').load(' .show_issue_item');
                $('.direct_grn_session_data').load(' .direct_grn_session_data');
            }
        })
    }
    //  get intra store item as per item key up
$('.intra_store_item_name').keyup(function() {
    if ($('#intra_store_id').val() == '') {
        alert('please select store.');
        $(this).val('');
    } else {
        let intra_store_id = $('#intra_store_id').val();
        let item_name = $(this).val();
        $('.intra_store_items').show();
        let request_data = {
            intra_store_id: intra_store_id,
            item_name: item_name,
        };
        let post_url = '../get_intra_store_item_by_item_name';
        let response_class = 'intra_store_items';
        global_post_function_for_pharmacy_to_send_array_data(request_data, post_url, response_class)
    }
});
//  get batch data on click item name
$(document).on('click', '.intra_store_item_row', function() {
        let item_id = $(this).attr('data-item_id');
        let item_name = $(this).attr('data-item_name');
        var item_unit = $(this).attr('data-item_unit');
        var item_category = $(this).attr('data-item_category');
        var intra_store_id = $(this).attr('data-item_intra_store_id');

        $('.item_id').val(item_id);
        $('.item_name').val(item_name);
        $('.intra_store_item_name').val(item_name);
        $('.item_unit').val(item_unit);
        $('.item_category').val(item_category);
        let request_data = {
            intra_store_id: intra_store_id,
            item_id: item_id,
            item_name: item_name,
        };
        let post_url = '../get_intra_store_batch_item_by_item_name';
        let response_class = 'intra_store_items';
        global_post_function_for_pharmacy_to_send_array_data(request_data, post_url, response_class);
    })
    //  get batch row on click batch no
$(document).on('click', '.get_store_batch_row', function() {
    $batch_id = $(this).attr('data-batch_id');
    $item_id = $(this).attr('data-item_id');
    $item_name = $(this).attr('data-item_name');
    $batch_no = $(this).attr('data-batch_no');
    $batch_mrp = $(this).attr('data-batch_mrp');
    $item_unit = $(this).attr('data-item_unit');
    $batch_sale_rs = $(this).attr('data-batch_sale_rs');
    $sys_qty = $(this).attr('data-sys_qty');
    $expiry_date = $(this).attr('data-expiry_date');
    $ptr = $(this).attr('data-ptr');
    $('.batch_no').val($batch_no);
    $('.batch_id').val($batch_id);
    $('.exp_date').val($expiry_date);
    $('.item_mrp').val($batch_mrp);
    $('.item_sale_rs').val($batch_sale_rs);
    $('.item_ptr').val($ptr);
    $('.show_items').hide();
    $('.item_sys_qty').val($sys_qty);
    $('.intra_store_items').hide();
});
// check pack quantity is valid or not
$(document).on('keyup','.store_pack_quantity',function() {
    $batch_id = $('.batch_id').val();
    $batch_no = $('.batch_no').val();
    $item_mrp = $('.item_mrp').val();
    $item_id = $('.item_id').val();
    $quantity = $(this).val();
    $item_unit = $('.item_unit').val();
    $total_amt = $quantity * $item_mrp;
    $item_sys_qty = $('.item_sys_qty').val();
    $item_pack_qty = parseInt($item_sys_qty/$item_unit);
    $loose_qty = $quantity*$item_unit;
    $('.sale_item_amount').val($total_amt);
    $('.store_loose_quantity').val($loose_qty);
    if ($batch_id == '' || $batch_no == '') {
        alert('Please Insert Batch data');
        $(this).val('');
    } 
    else 
    {
        // if($quantity>=$item_pack_qty)
        // {
        //     alert('invalid quantitysssss');
        //     $(this).val('');
        //     $('.store_loose_quantity').val('');
        // }
    }
});
//  check loose quantity is valid or not
$('.store_loose_quantity').keyup(function() {
    // $('.store_pack_quantity').val('');
    $batch_id = $('.batch_id').val();
    $batch_no = $('.batch_no').val();
    $item_mrp = $('.item_mrp').val();
    $item_unit = $('.item_unit').val();
    $item_sys_qty = $('.item_sys_qty').val();
    $loose_qty = $(this).val();
    $item_id = $('.item_id').val();
    $loose_price = $item_mrp / $item_unit;
    $total_amt = $loose_price * $loose_qty;
    $net_amt = $total_amt.toFixed(2);
    $('.sale_item_amount').val($net_amt);
    // if($loose_qty>=parseInt($item_sys_qty))
    // {
    //     alert('invalid quantity');
    //     $(this).val('');
    // }
    if ($batch_id == '' || $batch_no == '') {
        alert('Please Insert Batch data');
        $(this).val('');
    }
});
    //  store data in issue session cart
    $('#issue_to_patient').on('submit', function(event) {
        department_id = $('.intra_store_item_name').val();
        event.preventDefault();
        if ($('.intra_store_item_name').val() == '' || $('.loose_quantity').val() == '') {
            alert('please enter Item Name & loose Quantity');
        } else {
            $.ajax({
                url: '/../store_issue_to_patient_session_data',
                method: 'get',
                data: $(this).serialize()+'&=department_id'+ department_id,
                success: function(return_response) {
                    console.log(return_response);
                    $('.show_issue_item').load(' .show_issue_item');
                    alert(return_response);
                    $('#sale_item_name').focus();
                    $('.batch_no').val('');
                    $('.batch_id').val('');
                    $('.exp_date').val('');
                    $('.item_mrp').val('');
                    $('.item_sale_rs').val('');
                    $('.item_ptr').val('');
                    $('.item_sys_qty').val('');
                    $('.sale_item_amount').val('');
                    $('.sale_tax_amt').val('');
                    $('.item_cgst').val('');
                    $('.item_sgst').val('');
                    $('.store_loose_quantity').val('');
                    $('.store_pack_quantity').val('');
                    $('.item_category').val('');
                    $('.item_unit').val('');
                    $('.item_id').val('');
                    $('.intra_store_item_name').val('');
                }
            });
            return false;
        }
    })
    //  remove item form issue session cart
$(document).on('click', '.remove_issue_item', function() {
        request_id = $(this).attr('data-id');
        post_url = '../remove_issue_item_from_session';
        response_class = 'show_issue_item';
        global_function_for_remove_item(request_id, post_url, response_class);

    })
    //////////  script for return from patient  ////////////
    //  get issue to patient data
$(document).on('change', '#return_intra_store_id', function() {
        let ipid = $('.ipid').val();
        if (ipid == '') {
            $(this).val('');
            alert('Please Select IPID');
        } else {
            let store_id = $('#return_intra_store_id').val();
            let request_data = {
                store_id: store_id,
                ipid: ipid,
            };
            let post_url = '../get_issue_to_patient_cart_data';
            let response_class = 'show_issue_item';
            global_post_function_for_pharmacy_to_send_array_data(request_data, post_url, response_class);
        }
    })
    //  check return quantity
// $(document).on('keyup', '.return_loose_qty', function() {
//     alert('hello pharmacy');
//     let order_id = $(this).attr('data-order_id');
//     let issue_loose_qty = $('#loose_qty_' + order_id).val();
//     let item_unit = $('#item_unit_' + order_id).val();
//     let item_mrp = $('#item_mrp_' + order_id).val();
//     let item_tax_amt = $('#item_tax_amt' + order_id).val();
//     let return_loose_qty = $('#return_loose_qty_' + order_id).val();
//     let loose_price = item_mrp / item_unit;
//     let total_amt = loose_price * return_loose_qty;

//     let gross_amt = $('#gross_amt').val();
//     let tax_amount = $('#tax_amount').val();
//     let round_of = $('#round_of').val();
//     let net_amount = $('#net_amount').val();
//     let total_return_amount = ((+gross_amt) + (+tax_amount)).toFixed(2);
//     console.log(issue_loose_qty +' '+ return_loose_qty);
//     if (parseInt(issue_loose_qty) < parseInt(return_loose_qty)) {
//         alert('invalid quantity');
//         $('#return_amount_' + order_id).val('0');
//         $('#return_loose_qty_' + order_id).val('');
//     } else {
//         $('#return_amount_' + order_id).val(total_amt);
//         $('#gross_amt').val(((+gross_amt) + (+total_amt)).toFixed(2));
//         $('#tax_amount').val(((+tax_amount) + (+item_tax_amt)).toFixed(2));
//         $('#net_amount').val(total_return_amount);
//     }
// })
//  store data in issue session cart
$('#intraStoreReturn').on('submit', function(event) {
    const url = $('#add_btn').attr('data-sessionStoreUrl');
    const intraStoreId = $('#intra_store_id').val();
    const data = $(this).serialize();
    event.preventDefault();
    if ($('.intra_store_item_name').val() == '' || $('.loose_quantity').val() == '') {
        alert('please enter Item Name & loose Quantity');
    } else {
        $.ajax({
            url: url,
            method: 'post',
            data: data,
            success: function(return_response) {
                console.log(return_response);
                $('#sale_item_name').focus();
                $('.show_issue_item').load(' .show_issue_item');
                get_success_alert_msg(return_response);
                $('.batch_no').val('');
                $('.batch_id').val('');
                $('.exp_date').val('');
                $('.item_mrp').val('');
                $('.item_sale_rs').val('');
                $('.item_ptr').val('');
                $('.item_sys_qty').val('');
                $('.sale_item_amount').val('');
                $('.sale_tax_amt').val('');
                $('.item_cgst').val('');
                $('.item_sgst').val('');
                $('.store_loose_quantity').val('');
                $('.store_pack_quantity').val('');
                $('.item_category').val('');
                $('.item_unit').val('');
                $('.item_id').val('');
                $('.intra_store_item_name').val('');
            }
        });
        return false;
    }
})
function global_post_function_for_pharmacy_to_send_array_data(request_data, post_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'get',
        data: { _token: token, request_data: request_data },
        success: function(return_response) {
            console.log(return_response);
            $('.' + response_class).html(return_response);
        }
    });
    return false;
}
/////////////// global post function for dependency dropdown ///////////////
function global_post_function_for_pharmacy(request_id, post_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'get',
        data: { _token: token, request_id: request_id },
        success: function(return_response) {
            console.log(return_response);
            $('.' + response_class).html(return_response);
        }
    });
    return false;
}
/////////////// global post function for dependency dropdown ///////////////
function global_function_for_remove_item(request_id, post_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'get',
        data: { _token: token, request_id: request_id },
        success: function(return_response) {
            console.log(return_response);
            alert('item remove successfully.');
            $('.' + response_class).load(' .' + response_class);
        }
    });
    return false;
}