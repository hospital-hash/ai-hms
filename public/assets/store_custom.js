//////////  function for vendor type master    //////////
$('.vendor_list').hide();
$('.new_vendor').click(function(){
    $('.new_vendor_form').show();
    $('.vendor_list').hide();
})
$('.list_vendor').click(function(){
    $('.new_vendor_form').hide();
    $('.vendor_list').show();
})
$('.edit_vendor').click(function(){
    $('.new_vendor_form').hide();
    $('.vendor_list').show();
})


$(document).on("change", '.check_all_vendor', function() {
    if ($(this).prop("checked") == true) {
        $('.all_item_code').prop("checked", true);
    }
            if ($(this).prop("checked") == false) {
        $('.all_item_code').prop("checked", false);
    }
})
/////////////////////////////////////////////////////////
//////////  query for direct grn purchase   /////////////
/////////////////////////////////////////////////////////
//////////  show item on key up item name
$(document).on('keyup','#store_item_name', function(){
    let store_item_name = $(this).val();
    let url = $(this).attr('data-url');
    $('.show_store_item_name').show();
    get_store_item_by_item_name(store_item_name, url);
});

function get_store_item_by_item_name(store_item_name, url)
{
    $.ajax({
        url: url,
        type: "get",
        data: {
            store_item_name: store_item_name,
        },
        cache: false,
        success: function(return_response) {
            $('.show_store_item_name').html(return_response);
        }
    });
}
//////////  hide item on click item name & fill inputs
$(document).on('click','.store_item_name', function(){
    let url = $(this).attr('data-url');
    let item_id = $(this).attr('data-item_id');
    let batch_no = $(this).attr('data-batch_no');
    let item_code = $(this).attr('data-item_code');
    let item_name = $(this).attr('data-item_name');
    let store_unit_id = $(this).attr('data-store_unit_id');
    let store_unit_name = $(this).attr('data-store_unit_name');
    let company_id = $(this).attr('data-company_id');
    let company_name = $(this).attr('data-company_name');
    let item_stock = $(this).attr('data-item_stock');
    $('#store_item_name').val(item_name);
    $('#store_item_id').val(item_id);
    $('#store_item_code').val(item_code);
    $('#store_item_unit_id').val(store_unit_id);
    $('#item_unit_name').val(store_unit_name);
    $('#item_stock').val(item_stock);
    $('#batch_no').val(batch_no);
    $('#model_no').val(''); 
    $('.exp_date').val(''); 
    $('#item_company_code').val(company_id);
    $('#required_quantity').val('');
    $('#free_qty').val('');
    $('#req_ptr_price').val(''); 
    $('#req_mrp_price').val(''); 
    $('#tax_on').val(''); 
    $('#discount_type').val('');
    $('#discount_type_amt').val(''); 
    $('#tax_id').val(''); 
    $('#tax_amount').val(''); 
    $('#total_tax_amount').val(''); 
    $('#net_amount').val('');
    $('#ptr_discount_type_amt').val(''); 
    $('#tax_on_discount').prop("checked", false); 
    $('#tax_on_ptr').prop("checked", false); 
    $('#tax_on_mrp').prop("checked", false); 
    $('#tax_id').val(''); 
    $('#ptr_discount_amount').val(''); 
    $('#ptr_total_amt').val(''); 
    $('#ptr_tax_amount').val('');
    $('#ptr_net_amount').val('');
    $('#mrp_total_amt').val(''); 
    $('#mrp_tax_amount').val(''); 
    $('#mrp_net_amount').val(''); 
    
    $('.show_store_item_name').hide();
    $('.show_store_batch_item_name').show();
    get_store_item_batch_data_by_id_code(item_id, item_code,url);
});
function get_store_item_batch_data_by_id_code(item_id, item_code, url)
{
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: url,
        method: 'get',
        data: { _token: token, item_id: item_id,item_code:item_code },
        success: function(return_response) {
            console.log(return_response);
            $('.show_store_batch_item_name').html(return_response);
        }
    });
    return false;
}
$(document).on('click','.store_batch_item_name', function(){
    let url = $(this).attr('data-url');
    let item_id = $(this).attr('data-item_id');
    let item_code = $(this).attr('data-item_code');
    let item_name = $(this).attr('data-item_name');
    let store_unit_id = $(this).attr('data-store_unit_id');
    let store_unit_name = $(this).attr('data-store_unit_name');
    let batch_id = $(this).attr('data-batch_id');
    let batch_no = $(this).attr('data-batch_no');
    let model_no = $(this).attr('data-model_no');
    let company_id = $(this).attr('data-company_id');
    let company_name = $(this).attr('data-company_name');
    let total_quantity = $(this).attr('data-total_quantity');
    let ptr_amt = $(this).attr('data-ptr_amt');
    let mrp_amt = $(this).attr('data-mrp_amt');
    $('#store_item_name').val(item_name);
    $('#store_item_id').val(item_id);
    $('#store_item_code').val(item_code);
    $('#store_item_unit_id').val(store_unit_id);
    $('#item_unit_name').val(store_unit_name);
    $('#item_stock').val(total_quantity);
    $('#batch_id').val(batch_id);
    $('#batch_no').val(batch_no);
    $('#model_no').val(model_no); 
    $('.exp_date').val(''); 
    $('#item_company_code').val(company_id);
    $('#total_quantity').val(total_quantity);
    // $('#required_quantity').val('');
    $('#free_qty').val('');
    $('#req_ptr_price').val(ptr_amt); 
    $('#req_mrp_price').val(mrp_amt); 
    $('#tax_on').val(''); 
    $('#discount_type').val('');
    $('#discount_type_amt').val(''); 
    $('#tax_id').val(''); 
    $('#tax_amount').val(''); 
    $('#total_tax_amount').val(''); 
    $('#net_amount').val('');
    $('#ptr_discount_type_amt').val(''); 
    $('#tax_on_discount').prop("checked", false); 
    $('#tax_on_ptr').prop("checked", false); 
    $('#tax_on_mrp').prop("checked", false); 
    $('#tax_id').val(''); 
    $('#ptr_discount_amount').val(''); 
    $('#ptr_total_amt').val(''); 
    $('#ptr_tax_amount').val('');
    $('#ptr_net_amount').val('');
    $('#mrp_total_amt').val(''); 
    $('#mrp_tax_amount').val(''); 
    $('#mrp_net_amount').val(''); 
    $('.show_store_batch_item_name').hide();
});
//////////  calculate net amount
$(document).on('keyup','#required_qty',function(){
    var req_qty = $(this).val();
    var ptr = $('#ptr_price').val();
    var net_amount = req_qty * ptr;
    $('#net_amount').val(net_amount);
})
$(document).on('keyup','#ptr_price',function(){
    var ptr = $(this).val();
    var req_qty = $('#required_qty').val();
    var net_amount = req_qty * ptr;
    $('#net_amount').val(net_amount);
})
//////////  calculate discount amount
$(document).on('change','#discount_type',function(){
    
    let discount_type = $(this).val();
    var req_qty = $('#required_qty').val();
    var ptr = $('#ptr_price').val();
    var net_amount = req_qty * ptr;
    var discount_type_amt = $('#discount_type_amt').val();
    
    if(discount_type=="fixed")
    {
        discount_amt = discount_type_amt;
    }
    if(discount_type=="percent")
    {
        discount_amt = (net_amount*discount_type_amt)/100;
    }
    if(discount_type=="")
    {
        discount_amt = 0;
    }
    if(discount_amt>net_amount)
    {
        get_warning_alert_msg("Invalid Discount Amount");
    }
    else
    {
        $('#net_amount').val(net_amount - discount_amt);
    }
    
})
$(document).on('keyup','#discount_type_amt',function(){
    let discount_type_amt = $(this).val();
    var req_qty = $('#required_qty').val();
    var ptr = $('#ptr_price').val();
    var net_amount = req_qty * ptr;
    var discount_type = $('#discount_type').val();
    
    if(discount_type=="fixed")
    {
        discount_amt = discount_type_amt;
    }
    if(discount_type=="percent")
    {
        discount_amt = (net_amount*discount_type_amt)/100;
    }
    if(discount_type=="")
    {
        discount_amt = 0;
    }
    if(discount_amt>net_amount)
    {
        get_warning_alert_msg("Invalid Discount Amount");
    }
    else
    {
        $('#net_amount').val(net_amount - discount_amt);
    }
})
/////////////////////////////////////////////////////////
//////////  transaction >> purchase   /////////////
/////////////////////////////////////////////////////////
//////////  purchase requisition add in session cart
$(document).on('click','#store_purchase_req_in_session_cart',function(){
    let send_url = $(this).attr('data-url');
    let store_item_id = $('#store_item_id').val();
    let store_item_code = $('#store_item_code').val();
    let batch_no = $('#batch_no').val();
    let item_stock = $('#item_stock').val();
    let request_qty = $('#request_qty').val(); 
    let request_reason = $('#request_reason').val();
    let dep_stock_qty = $('#dep_stock_qty').val();
    if(store_item_code=='' || store_item_id=='' || request_qty =='' || request_reason=='' || batch_no=='')
    {
        if(store_item_code=='')
        {
            get_warning_alert_msg("Item code field are required");
        }
        if(store_item_id=='')
        {
            get_warning_alert_msg("Item field are required");
        }
        if(request_qty=='')
        {
            get_warning_alert_msg("Request Quantity field are required");
        }
        if(request_reason=='')
        {
            get_warning_alert_msg("Request reason field are required");
        }
        if(batch_no=='')
        {
            get_warning_alert_msg("Batch No field are required");
        }
    }  
    else
    {
        $.ajax({
            url: send_url,
            type: "get",
            data: {
                store_item_id: store_item_id,
                store_item_code: store_item_code,
                batch_no:batch_no,
                request_qty: request_qty,
                request_reason: request_reason,
                dep_stock_qty:dep_stock_qty,
                item_stock: item_stock,
            },
            cache: false,
            success: function(return_response) {
                $('.show_store_batch_item_name').hide();
                $('.return_response_div').load(' .return_response_div');
                if(return_response=='Item Added Successfully')
                {
                    $('.show_store_batch_item_name').hide();
                    get_success_alert_msg(return_response);
                    $('#store_item_id').val('');
                    $('#store_item_name').val('');
                    $('#batch_no').val('');
                    $('#store_item_code').val('');
                    $('#item_stock').val('');
                    $('#request_qty').val('');
                    $('#request_reason').val('');
                    $('#dep_stock_qty').val('');
                }
                else
                {
                    get_warning_alert_msg(return_response);
                    $('#store_item_id').val('');
                    $('#store_item_name').val('');
                    $('#store_item_code').val('');
                    $('#batch_no').val('');
                    $('#item_stock').val('');
                    $('#request_qty').val('');
                    $('#request_reason').val('');
                    $('#dep_stock_qty').val('');
                }
            }
        });
    }  
})
//////////  edit purchase requisition session item
$(document).on('click','.edit_pur_req_item', function(){
    var post_url = $(this).attr('data-post_url');
    var request_id = $(this).attr('data-session_id');
    edit_pur_req_item(post_url, request_id);
})

$('#update_request_btn').hide();
function edit_pur_req_item(post_url, request_id)
{
    $.ajax({
        url: post_url,
        type: "get",
        data: {
            request_id: request_id,
        },
        cache: false,
        success: function(return_response) {
            console.log(return_response);
            var decode_respone = jQuery.parseJSON(return_response);
            if(decode_respone.status==200)
            {
                console.log(decode_respone.data);
                $('#store_item_id').val(decode_respone.data.item_id);
                $('#store_item_code').val(decode_respone.data.item_code);
                $('#store_item_name').val(decode_respone.data.item_name);
                $('#item_stock').val(decode_respone.data.stock_qty);
                $('#dep_stock_qty').val(decode_respone.data.dep_req_qty);
                $('#request_qty').val(decode_respone.data.request_qty);
                $('#request_reason').val(decode_respone.data.request_reason);
                $('#session_cart_id').val(decode_respone.data.id);
                $('#update_request_btn').show();
                $('#store_purchase_req_in_session_cart').hide();
            }
            else
            {
                get_warning_alert_msg('Invalid Data');
            }
        }
    });
}
//////////  update purchase requisition session item
$(document).on('click','#update_request_btn',function(){
    let send_url = $(this).attr('data-url');
    let store_item_id = $('#store_item_id').val();
    let store_item_code = $('#store_item_code').val();
    let item_stock = $('#item_stock').val();
    let request_qty = $('#request_qty').val(); 
    let request_reason = $('#request_reason').val();
    let dep_stock_qty = $('#dep_stock_qty').val();
    let session_cart_id = $('#session_cart_id').val();
    if(store_item_code=='' || store_item_id=='' || request_qty =='' || request_reason=='' || session_cart_id=='')
    {
        if(store_item_code=='')
        {
            get_warning_alert_msg("Item code field are required");
        }
        if(store_item_id=='')
        {
            get_warning_alert_msg("Item field are required");
        }
        if(request_qty=='')
        {
            get_warning_alert_msg("Request Quantity field are required");
        }
        if(request_reason=='')
        {
            get_warning_alert_msg("Request reason field are required");
        }
        if(session_cart_id=='')
        {
            get_warning_alert_msg("Invalid Request");
        }
    }  
    else
    {
        $.ajax({
            url: send_url,
            type: "get",
            data: {
                store_item_id: store_item_id,
                store_item_code: store_item_code,
                request_qty: request_qty,
                request_reason: request_reason,
                dep_stock_qty:dep_stock_qty,
                item_stock: item_stock,
                session_cart_id: session_cart_id,
            },
            cache: false,
            success: function(return_response) {
                $('.return_response_div').load(' .return_response_div');
                if(return_response=='Item Update Successfully')
                {
                    get_success_alert_msg(return_response);
                }
                else
                {   
                    get_warning_alert_msg(return_response);
                }
                $('#store_item_id').val('');
                $('#store_item_name').val('');
                $('#store_item_code').val('');
                $('#item_stock').val('');
                $('#request_qty').val('');
                $('#request_reason').val('');
                $('#dep_stock_qty').val('');
                $('#update_request_btn').hide();
                $('#store_purchase_req_in_session_cart').show();    
            }
        });
    }  
})
//////////  delete item form purchase req cart
$(document).on('click','.remove_per_req_session_cart', function(){
    var post_url = $(this).attr('data-post_url');
    var request_id = $(this).attr('data-session_id');
    var response_class = 'return_response_div';
    store_post_function_with_load_div(post_url, request_id, response_class);
})
//////////  add item in session cart
$(document).on('click','#add_grn_session_cart',function(){
    let send_url = $(this).attr('data-url');
    let store_item_id = $('#store_item_id').val();
    let store_item_unit_id = $('#store_item_unit_id').val();
    let batch_no = $('#batch_no').val();
    let model_no = $('#model_no').val(); 
    let exp_date = $('.exp_date').val(); 
    let item_company_code = $('#item_company_code').val();
    let required_qty = $('#required_quantity').val(); 
    let free_qty = $('#free_qty').val(); 
    let ptr_price = $('#req_ptr_price').val(); 
    let mrp_price = $('#req_mrp_price').val(); 
    let tax_on_ptr = $('#tax_on_ptr').val(); 
    let tax_on_mrp = $('#tax_on_mrp').val(); 
    let discount_type = $('#discount_type').val();
    let ptr_discount_type_amt = $('#ptr_discount_type_amt').val(); 
    let tax_on_discount = $('#tax_on_discount').val(); 
    let tax_id = $('#tax_id').val(); 
    let ptr_discount_amount = $('#ptr_discount_amount').val(); 
    let ptr_total_amt = $('#ptr_total_amt').val(); 
    let ptr_tax_amount = $('#ptr_tax_amount').val();
    let mrp_total_amt = $('#mrp_total_amt').val(); 
    let mrp_tax_amount = $('#mrp_tax_amount').val(); 
    let mrp_net_amount = $('#mrp_net_amount').val(); 
    if(store_item_id=='' || store_item_unit_id=='' || batch_no =='' || item_company_code=='' || required_qty=='' || ptr_price=='' || mrp_price=='')
    {
        if(store_item_id=='')
        {
            get_warning_alert_msg("Item field are required");
        }
        if(store_item_unit_id=='')
        {
            get_warning_alert_msg("Unit field are required");
        }
        if(batch_no=='')
        {
            get_warning_alert_msg("batch number field are required");
        }
        if(item_company_code=='')
        {
            get_warning_alert_msg("Company field are required");
        }
        if(required_qty=='')
        {
            get_warning_alert_msg("required quantity field are required");
        }
        if(ptr_price=='')
        {
            get_warning_alert_msg("ptr price field are required");
        }
        if(mrp_price=='')
        {
            get_warning_alert_msg("mrp price field are required");
        }
    }  
    else
    {
        $.ajax({
            url: send_url,
            type: "get",
            data: {
                store_item_id: store_item_id,
                store_item_unit_id: store_item_unit_id,
                batch_no: batch_no,
                model_no: model_no,
                exp_date: exp_date,
                item_company_code: item_company_code,
                required_qty: required_qty, 
                free_qty: free_qty, 
                ptr_price: ptr_price, 
                mrp_price: mrp_price, 
                tax_on_ptr: tax_on_ptr, 
                tax_on_mrp: tax_on_mrp, 
                discount_type: discount_type, 
                ptr_discount_type_amt: ptr_discount_type_amt,
                tax_on_discount: tax_on_discount, 
                tax_id: tax_id,
                ptr_discount_amount: ptr_discount_amount,
                ptr_total_amt: ptr_total_amt,
                ptr_tax_amount: ptr_tax_amount,
                mrp_total_amt:mrp_total_amt,
                mrp_tax_amount: mrp_tax_amount,
                mrp_net_amount:mrp_net_amount
            },
            cache: false,
            success: function(return_response) {
                get_success_alert_msg(return_response);
                $('.show_store_batch_item_name').hide();
                $('.direct_grn_session_data').load(' .direct_grn_session_data');
                // if(return_response=='Item Added Successfully')
                // {
                    $('#store_item_id').val('');
                    $('#store_item_name').val('');
                    $('#store_item_code').val('');
                    $('#store_item_unit_id').val('');   
                    $('#item_unit_name').val('');
                    $('#batch_no').val('');
                    $('#model_no').val(''); 
                    $('.exp_date').val(''); 
                    $('#item_company_code').val('');
                    $('#required_quantity').val('');
                    $('#free_qty').val('');
                    $('#req_ptr_price').val(''); 
                    $('#req_mrp_price').val(''); 
                    $('#tax_on').val(''); 
                    $('#discount_type').val('');
                    $('#discount_type_amt').val(''); 
                    $('#tax_id').val(''); 
                    $('#tax_amount').val(''); 
                    $('#total_tax_amount').val(''); 
                    $('#net_amount').val('');
                    $('#ptr_discount_type_amt').val(''); 
                    $('#tax_id').val(''); 
                    $('#ptr_discount_amount').val(''); 
                    $('#ptr_total_amt').val(''); 
                    $('#ptr_tax_amount').val('');
                    $('#ptr_net_amount').val('');
                    $('#mrp_total_amt').val(''); 
                    $('#mrp_tax_amount').val(''); 
                    $('#mrp_net_amount').val(''); 
                    $('#tax_on_discount').prop("checked", false); 
                    $('#tax_on_ptr').prop("checked", false); 
                    $('#tax_on_mrp').prop("checked", false); 
                // }
            }
        });
    }  
})
$(document).on('click','.edit_store_direct_grn_cart_item', function(){
    var post_url = $(this).attr('data-post_url');
    var request_id = $(this).attr('data-session_id');
    edit_store_direct_grn_cart_item(post_url, request_id);
})
//////////  edit direct grn session cart item
$('#update_grn_session_cart').hide();
function edit_store_direct_grn_cart_item(post_url, request_id)
{
    $.ajax({
        url: post_url,
        type: "get",
        data: {
            request_id: request_id,
        },
        cache: false,
        success: function(return_response) {
            var decode_respone = jQuery.parseJSON(return_response);
            console.log(decode_respone);
            if(decode_respone.status==200)
            {
                console.log(decode_respone.data);
                $('#store_item_id').val(decode_respone.data.item_id);
                $('#store_item_code').val(decode_respone.data.item_code);
                $('#store_item_name').val(decode_respone.data.item_name);
                $('#store_item_unit_id').val(decode_respone.data.item_unit_id);
                $('#item_unit_name').val(decode_respone.data.item_unit_name);
                $('#batch_no').val(decode_respone.data.batch_no);
                $('#model_no').val(decode_respone.data.model_no); 
                $('.exp_date').val(decode_respone.data.exp_date); 
                $('#item_company_code').val(decode_respone.data.company_id);
                $('#required_quantity').val(decode_respone.data.rquired_qty);  
                $('#free_qty').val(decode_respone.data.free_qty); 
                $('#req_ptr_price').val(decode_respone.data.ptr_amt); 
                $('#req_mrp_price').val(decode_respone.data.mrp_amt); 
                $('#tax_on').val(decode_respone.data.tax_on); 
                $('#discount_type').val(decode_respone.data.discount_type);
                $('#discount_type_amt').val(decode_respone.data.discount_type_amt); 
                $('#ptr_discount_type_amt').val(decode_respone.data.discount_type_amt); 
                $('#tax_on_discount').val(decode_respone.data.tax_on_disount); 
                $('#tax_id').val(decode_respone.data.tax_id); 
                $('#tax_amount').val(decode_respone.data.tax_amt); 
                $('#total_tax_amount').val(decode_respone.data.total_tax_amount); 
                $('#net_amount').val(decode_respone.data.net_amount);
                $('#ptr_discount_amount').val(decode_respone.data.discount_amt);
                $('#ptr_total_amt').val(decode_respone.data.ptr_total_amt); 
                $('#ptr_tax_amount').val(decode_respone.data.ptr_tax_amt);
                $('#ptr_net_amount').val((+decode_respone.data.ptr_total_amt) + (+decode_respone.data.ptr_tax_amt))
                $('#mrp_total_amt').val(decode_respone.data.mrp_total_amt); 
                $('#mrp_tax_amount').val(decode_respone.data.mrp_tax_amt);
                $('#mrp_net_amount').val((+decode_respone.data.mrp_total_amt) + (+decode_respone.data.mrp_tax_amt))
                if(decode_respone.data.tax_on_ptr=='on')
                {
                    $('#tax_on_ptr').prop("checked", true);
                }
                if(decode_respone.data.tax_on_mrp=='on')
                {
                    $('#tax_on_mrp').prop("checked", true);
                }
                $('#session_cart_id').val(request_id);
                $('#update_grn_session_cart').show();
                $('#add_grn_session_cart').hide();
            }
            else
            {
                get_warning_alert_msg('Invalid Data');
            }
        }
    });
}
//////////  update session cart data
$(document).on('click','#update_grn_session_cart',function(){
    
    let send_url = $(this).attr('data-url');
    let store_item_id = $('#store_item_id').val();
    let store_item_unit_id = $('#store_item_unit_id').val();
    let batch_no = $('#batch_no').val();
    let model_no = $('#model_no').val(); 
    let exp_date = $('.exp_date').val(); 
    let item_company_code = $('#item_company_code').val();
    let required_qty = $('#required_quantity').val(); 
    let free_qty = $('#free_qty').val(); 
    let ptr_price = $('#req_ptr_price').val(); 
    let mrp_price = $('#req_mrp_price').val(); 
    let tax_on_ptr = $('#tax_on_ptr').val(); 
    let tax_on_mrp = $('#tax_on_mrp').val(); 
    let tax_on = $('#tax_on').val(); 
    let discount_type = $('#discount_type').val();
    let ptr_discount_type_amt = $('#ptr_discount_type_amt').val();
    let discount_type_amt = $('#discount_type_amt').val(); 
    let tax_on_discount = $('#tax_on_discount').val(); 
    let tax_id = $('#tax_id').val(); 
    let tax_amount = $('#tax_amount').val(); 
    let total_tax_amount = $('#total_tax_amount').val(); 
    let ptr_discount_amount = $('#ptr_discount_amount').val(); 
    let ptr_total_amt = $('#ptr_total_amt').val(); 
    let ptr_tax_amount = $('#ptr_tax_amount').val();
    let mrp_total_amt = $('#mrp_total_amt').val(); 
    let mrp_tax_amount = $('#mrp_tax_amount').val(); 
    let mrp_net_amount = $('#mrp_net_amount').val();
    let net_amount = $('#net_amount').val();
    let session_cart_id = $('#session_cart_id').val();
 

    if(store_item_id=='' || store_item_unit_id=='' || batch_no =='' || item_company_code=='' || required_qty=='' || ptr_price=='' || mrp_price=='' || session_cart_id=='')
    {
        if(store_item_id=='')
        {
            get_warning_alert_msg("Item field are required");
        }
        if(store_item_unit_id=='')
        {
            get_warning_alert_msg("Unit field are required");
        }
        if(batch_no=='')
        {
            get_warning_alert_msg("batch number field are required");
        }
        if(item_company_code=='')
        {
            get_warning_alert_msg("Company field are required");
        }
        if(required_qty=='')
        {
            get_warning_alert_msg("required quantity field are required");
        }
        if(ptr_price=='')
        {
            get_warning_alert_msg("ptr price field are required");
        }
        if(mrp_price=='')
        {
            get_warning_alert_msg("mrp price field are required");
        }
    }  
    else
    {
        $.ajax({
            url: send_url,
            type: "get",
            data: {
                store_item_id: store_item_id,
                store_item_unit_id: store_item_unit_id,
                batch_no: batch_no,
                model_no: model_no,
                exp_date: exp_date,
                item_company_code: item_company_code,
                required_qty: required_qty, 
                free_qty: free_qty, 
                ptr_price: ptr_price, 
                mrp_price: mrp_price,
                tax_on_ptr: tax_on_ptr, 
                tax_on_mrp: tax_on_mrp,  
                tax_on: tax_on, 
                discount_type: discount_type, 
                ptr_discount_type_amt: ptr_discount_type_amt,
                discount_type_amt: discount_type_amt, 
                tax_on_discount: tax_on_discount,
                tax_id: tax_id, 
                ptr_discount_amount: ptr_discount_amount,
                ptr_total_amt: ptr_total_amt,
                ptr_tax_amount: ptr_tax_amount,
                mrp_total_amt:mrp_total_amt,
                mrp_tax_amount: mrp_tax_amount,
                mrp_net_amount:mrp_net_amount,
                tax_amount: tax_amount,
                net_amount: net_amount,
                session_cart_id: session_cart_id
            },
            cache: false,
            success: function(return_response) {
                get_success_alert_msg(return_response);
                $('#store_item_id').val('');
                $('#store_item_name').val('');
                $('#store_item_code').val('');
                $('#store_item_unit_id').val('');   
                $('#item_unit_name').val('');
                $('#batch_no').val('');
                $('#model_no').val(''); 
                $('.exp_date').val(''); 
                $('#item_company_code').val('');
                $('#required_quantity').val('');
                $('#free_qty').val('');
                $('#req_ptr_price').val(''); 
                $('#req_mrp_price').val(''); 
                $('#tax_on').val(''); 
                $('#discount_type').val('');
                $('#discount_type_amt').val(''); 
                $('#tax_id').val(''); 
                $('#tax_amount').val(''); 
                $('#total_tax_amount').val(''); 
                $('#net_amount').val('');
                $('#ptr_discount_type_amt').val(''); 
                $('#tax_id').val(''); 
                $('#ptr_discount_amount').val(''); 
                $('#ptr_total_amt').val(''); 
                $('#ptr_tax_amount').val('');
                $('#ptr_net_amount').val('');
                $('#mrp_total_amt').val(''); 
                $('#mrp_tax_amount').val(''); 
                $('#mrp_net_amount').val(''); 
                $('#tax_on_discount').prop("checked", false); 
                $('#tax_on_ptr').prop("checked", false); 
                $('#tax_on_mrp').prop("checked", false); 
                $('#update_grn_session_cart').hide();
                $('#add_grn_session_cart').show();
                $('.direct_grn_session_data').load(' .direct_grn_session_data');
            }
        });
    }  
})
//////////  share on bill discount
$(document).on('keyup','#on_bill_discount_percent',function(){
    var on_bill_discount = $(this).val();
    var total_amount = $('#total_amount').val();
    on_bill_discount_amt = (total_amount * on_bill_discount)/100;
    $('#on_bill_discount_rupees').val(on_bill_discount_amt);
    $('#payable_amount').val(total_amount - on_bill_discount_amt);
    $('#due_amount').val(total_amount - on_bill_discount_amt);
})
//////////  add extra amount in item
$(document).on('click', '#extra_submit', function(){
    var flight = $('#flight').val();
    var transport = $('#transport').val();
    var fule = $('#fule').val();
    var others = $('#others').val();
    var total_extra = parseInt(+flight) + parseInt(+transport) + parseInt(+fule) + parseInt(+others);
    var total_amount = $('#payable_amount').val();
    var on_bill_discount_rupees = $('#on_bill_discount_rupees').val();
    // var after_discount_total_amount = total_amount - on_bill_discount_rupees;
    var new_payable_amt = ((+total_amount) + (+total_extra));
    $('#extra_amount').val(total_extra);
    $('#payable_amount').val(new_payable_amt);
    $('#due_amount').val(new_payable_amt);
})

/////////////////////////////////////////////////////////
//////////  transaction >> store >> grn   /////////////
/////////////////////////////////////////////////////////
//////////  check grn quantity is valid or not
$(document).on('keyup','.grn_require_qty', function(){
    var grn_require_qty = $(this).val();
    var current_row = $(this).attr('data-rowid');
    var grn_req_qty = $('#grn_request_qty_'+current_row).val();
    var grn_pending_qty = $('#grn_pending_qty_'+current_row).val();
    var ptr_price = $('#ptr_amt_'+current_row).val();
    var total_ptr_price = grn_require_qty * ptr_price;
    var gross_amt = $('#gross_amt').val();
    // var new_gross_amt = gross_amt - total_ptr_price; 
    if(parseInt(grn_require_qty) >= parseInt(grn_req_qty))
    {
        get_warning_alert_msg("Invalid Quantity");
        $(this).val('');
        $('#grn_pending_qty_'+current_row).html('');
    }
    else
    {
        $('#grn_pending_qty_'+current_row).html(grn_req_qty - grn_require_qty);
        $('#gross_amt').val((+gross_amt) + (+total_ptr_price));
    }
})

$(document).on('keyup','#grn_on_bill_discount_percent',function(){
    var on_bill_discount = $(this).val();
    var gross_amt = $('#gross_amt').val();
    var total_amount = $('#total_amount').val();
    on_bill_discount_amt = (total_amount * on_bill_discount)/100;
    $('#on_bill_discount_rupees').val(on_bill_discount_amt);
    $('#grn_on_bill_discount_percent_with_name').val(on_bill_discount);
    $('#payable_amount').val(total_amount - on_bill_discount_amt);
    $('#due_amount').val(total_amount - on_bill_discount_amt);
})
$(document).on('keyup','#on_bill_discount_rupees',function(){
    var on_bill_discount_inr = $(this).val();
    var total_amount = $('#gross_amt').val();
    var total_amount = $('#total_amount').val();
    var on_bill_discount_percent = (on_bill_discount_inr / total_amount)*100;
    $('#grn_on_bill_discount_percent').val(on_bill_discount_percent.toFixed(2));
    $('#grn_on_bill_discount_percent_with_name').val(on_bill_discount_percent);
    $('#payable_amount').val(total_amount - on_bill_discount_inr);
    $('#due_amount').val(total_amount - on_bill_discount_inr);
})
/////////////////////////////////////////////////////////
///////  query transaction >> purchase >> po   //////////
/////////////////////////////////////////////////////////
//////////  query for select only on checkbox at a time
$('.checkbox_store_item_cart').on('change', function() {
    $('.checkbox_store_item_cart').not(this).prop('checked', false);  
});
//////////  query for get request item row by radio
$('.checkbox_store_item_cart').on('change', function() {
    $('.checkbox_store_item_cart').not(this).prop('checked', false);  
    if ($(this).prop("checked") == true) {
        var cart_id = $(this).val();
        var url = $(this).attr('data-url');
        var item_id = $(this).attr('data-item_id');
        var item_code = $(this).attr('data-item_code');
        var item_name = $(this).attr('data-item_name');
        var batch_no = $(this).attr('data-batch_no');
        var request_qty = $(this).attr('data-request_qty');
        var unit_id = $(this).attr('data-unit_id');
        var unit_name = $(this).attr('data-unit_name');
        $('#rquest_cart_id').val(cart_id);
        $('#store_item_name').val(item_name);
        $('#store_item_id').val(item_id);
        $('#batch_no').val(batch_no);
        $('#store_unit_id').val(unit_id);
        $('#item_unit_name').val(unit_name);
        $('#required_quantity').val(request_qty);
        $('.show_batch_item_name').hide();
        $('.show_store_batch_item_name').show();
        get_store_item_batch_data_by_id_code(item_id, item_code,url);
    }
});
//////////  calculate ptr price
$(document).on('keyup','#req_ptr_price', function(){
    var req_qty = $('#required_quantity').val();
    var tax_percent = $('#tax_id').val();
    var ptr_price = $(this).val();
    if(req_qty=='')
    {
        get_warning_alert_msg("Item Not Selected Yet.");
        $(this).val('');
        $('#ptr_total_amt').val('');
        $('#ptr_tax_amount').val('');
        $('#ptr_net_amount').val('');
    }
    else
    {
        var total_ptr = req_qty * ptr_price;
        var ptr_gst = (total_ptr * tax_percent)/100;
        var net_ptr = (+total_ptr) + (+ptr_gst);
        $('#ptr_total_amt').val(total_ptr);
        $('#ptr_tax_amount').val(ptr_gst);
        $('#ptr_net_amount').val(net_ptr);
    }
})
//////////  calculate mrp price
$(document).on('keyup','#req_mrp_price', function(){
    var req_qty = $('#required_quantity').val();
    var tax_percent = $('#tax_id').val();
    var mrp_price = $(this).val();
   
    if(req_qty=='')
    {
        get_warning_alert_msg("Item Not Selected Yet.");
        $(this).val('');
        $('#mrp_total_amt').val('');
        $('#mrp_tax_amount').val('');
        $('#mrp_net_amount').val('');
    }
    else
    {
        var total_mrp = req_qty * mrp_price;
        var mrp_gst = (total_mrp * tax_percent)/100;
        var net_mrp = (+total_mrp) + (+mrp_gst);
        $('#mrp_total_amt').val(total_mrp);
        $('#mrp_tax_amount').val(mrp_gst);
        $('#mrp_net_amount').val(net_mrp);
    }
})
//////////  calculate tax on mrp price
$('#tax_on_mrp').on('change', function() {
    if ($(this).prop("checked") == true) {
        var req_qty = $('#required_quantity').val();
        var tax_percent = $('#tax_id').val();
        var mrp_price = $('#req_mrp_price').val();
    
        if(req_qty=='')
        {
            get_warning_alert_msg("Item Not Selected Yet.");
            $(this).val('');
            $('#mrp_total_amt').val('');
            $('#mrp_tax_amount').val('');
            $('#mrp_net_amount').val('');
        }
        else
        {
            var total_mrp = req_qty * mrp_price;
            var mrp_gst = (total_mrp * tax_percent)/100;
            var net_mrp = (+total_mrp) + (+mrp_gst);
            $('#mrp_total_amt').val(total_mrp);
            $('#mrp_tax_amount').val(mrp_gst);
            $('#mrp_net_amount').val(net_mrp);
        }
    }
    if ($(this).prop("checked") == false) {
        var req_qty = $('#required_quantity').val();
        var tax_percent = $('#tax_id').val();
        var mrp_price = $('#req_mrp_price').val();
    
        if(req_qty=='')
        {
            get_warning_alert_msg("Item Not Selected Yet.");
            $(this).val('');
            $('#mrp_total_amt').val('');
            $('#mrp_tax_amount').val('');
            $('#mrp_net_amount').val('');
        }
        else
        {
            var total_mrp = req_qty * mrp_price;
            var mrp_gst = (total_mrp * tax_percent)/100;
            var net_mrp = (+total_mrp) + (+mrp_gst);
            $('#mrp_total_amt').val(total_mrp);
            $('#mrp_tax_amount').val(0);
            $('#mrp_net_amount').val(total_mrp);
        }
    }
});
//////////  calculate tax on ptr price
$('#tax_on_ptr').on('change', function() {
    if ($(this).prop("checked") == true) {
        var req_qty = $('#required_quantity').val();
        var tax_percent = $('#tax_id').find(':selected').attr('data-tax_percent');
        var tax_id = $('#tax_id').val();
        var ptr_price = $('#req_ptr_price').val();
        if(req_qty=='')
        {
            get_warning_alert_msg("Item Not Selected Yet.");
            $(this).val('');
            $('#ptr_total_amt').val('');
            $('#ptr_tax_amount').val('');
            $('#ptr_net_amount').val('');
        }
        else
        {
            var total_ptr = req_qty * ptr_price;
            var ptr_gst = (total_ptr * tax_percent)/100;
            var net_ptr = (+total_ptr) + (+ptr_gst);
            $('#ptr_total_amt').val(total_ptr);
            $('#ptr_tax_amount').val(ptr_gst);
            $('#ptr_net_amount').val(net_ptr);
        }
    }
    if ($(this).prop("checked") == false) {
        var req_qty = $('#required_quantity').val();
        var tax_percent = $('#tax_id').val();
        var ptr_price = $('#req_ptr_price').val();
        if(req_qty=='')
        {
            get_warning_alert_msg("Item Not Selected Yet.");
            $(this).val('');
            $('#ptr_total_amt').val('');
            $('#ptr_tax_amount').val('');
            $('#ptr_net_amount').val('');
        }
        else
        {
            var total_ptr = req_qty * ptr_price;
            var ptr_gst = (total_ptr * tax_percent)/100;
            var net_ptr = (+total_ptr) + (+ptr_gst);
            $('#ptr_total_amt').val(total_ptr);
            $('#ptr_tax_amount').val(0);
            $('#ptr_net_amount').val(total_ptr);
        }
    }
});
$(document).on('change','#discount_type', function(){
    $('#ptr_discount_type_amt').val('');
    $('#ptr_discount_amount').val('');
})
$(document).on('keyup','#ptr_discount_type_amt',function(){
    var discount_type =  $('#discount_type').val();
    var ptr_dis_type_amt = $(this).val();
    var req_qty = $('#required_quantity').val();
    var ptr_price = $('#req_ptr_price').val();
    let ptr_tax_amount = $('#ptr_tax_amount').val();
    var total_ptr = (Number(req_qty) * Number(ptr_price)) + Number(ptr_tax_amount);
    if(discount_type=='percent')
    {
        var discount_amt = (total_ptr * ptr_dis_type_amt)/100;
    }
    if(discount_type=='fixed')
    {
        var discount_amt = ptr_dis_type_amt;
    }
    $('#ptr_discount_amount').val(discount_amt);
})
//////////  insert data in create po session cart
$(document).on('click','#add_create_po_session_cart',function(){
    let send_url = $(this).attr('data-url');
    let store_item_id = $('#store_item_id').val();
    let store_item_unit_id = $('#store_unit_id').val();
    let rquest_cart_id = $('#rquest_cart_id').val();
    let item_company_code = $('#item_company_code').val();
    let model_no = $('#model_no').val(); 
    let batch_no = $('#batch_no').val(); 
    let description = $('#description').val(); 
    let required_quantity = $('#required_quantity').val(); 
    let ptr_price = $('#req_ptr_price').val(); 
    let mrp_price = $('#req_mrp_price').val(); 
    let tax_on_ptr = $('#tax_on_ptr').val();
    let tax_on_mrp = $('#tax_on_mrp').val(); 
    let discount_type = $('#discount_type').val();
    let ptr_discount_type_amt = $('#ptr_discount_type_amt').val(); 
    let tax_on_discount = $('#tax_on_discount').val(); 
    let tax_id = $('#tax_id').val(); 
    let ptr_discount_amount = $('#ptr_discount_amount').val(); 
    let ptr_total_amt = $('#ptr_total_amt').val(); 
    let ptr_tax_amount = $('#ptr_tax_amount').val();
    let ptr_net_amount = $('#ptr_net_amount').val();
    let mrp_total_amt = $('#mrp_total_amt').val();
    let mrp_tax_amount = $('#mrp_tax_amount').val();
    let mrp_net_amount = $('#mrp_net_amount').val();
    if(required_quantity=='' || mrp_price=='' || ptr_price =='' || item_company_code=='' || store_item_id=='' || rquest_cart_id=='')
    {
        if(rquest_cart_id=='')
        {
            get_warning_alert_msg("Invalid Request");
        }
        if(required_quantity=='')
        {
            get_warning_alert_msg("Required Quantity field are required");
        }
        if(mrp_price=='')
        {
            get_warning_alert_msg("MRP field are required");
        }
        if(ptr_price=='')
        {
            get_warning_alert_msg("PTR field are required");
        }
        if(item_company_code=='')
        {
            get_warning_alert_msg("Company field are required");
        }
        if(store_item_id=='')
        {
            get_warning_alert_msg("Item field are required");
        }
        
    }  
    else
    {
        $.ajax({
            url: send_url,
            type: "get",
            data: {
                store_item_id: store_item_id,
                store_item_unit_id: store_item_unit_id,
                rquest_cart_id: rquest_cart_id,
                item_company_code: item_company_code,
                model_no: model_no,
                batch_no:batch_no,
                description: description,
                required_quantity : required_quantity,
                ptr_price: ptr_price, 
                mrp_price: mrp_price, 
                tax_on_ptr: tax_on_ptr,
                tax_on_mrp: tax_on_mrp,
                discount_type: discount_type, 
                ptr_discount_type_amt: ptr_discount_type_amt, 
                tax_on_discount: tax_on_discount,
                tax_id: tax_id, 
                ptr_discount_amount: ptr_discount_amount, 
                ptr_total_amt: ptr_total_amt, 
                ptr_tax_amount: ptr_tax_amount,
                ptr_net_amount: ptr_net_amount, 
                mrp_total_amt: mrp_total_amt,
                mrp_tax_amount: mrp_tax_amount,
                mrp_net_amount: mrp_net_amount
            },
            cache: false,
            success: function(return_response) {
                $('.request_cart').load(' .request_cart');
                $('.create_po_session_data').load(' .create_po_session_data');
                if(return_response=='Item Added Successfully')
                {
                    get_success_alert_msg(return_response);
                    $('#store_item_name').val('');
                    $('#item_unit_name').val('');
                    $('#store_item_id').val('');
                    $('#store_unit_id').val('');
                    $('#rquest_cart_id').val('');
                    $('#item_company_code').val('');
                    $('#model_no').val(''); 
                    $('#description').val(''); 
                    $('#required_quantity').val(''); 
                    $('#req_ptr_price').val(''); 
                    $('#req_mrp_price').val(''); 
                    $('#tax_on_ptr').val('');
                    $('#tax_on_mrp').val(''); 
                    $('#discount_type').val('');
                    $('#ptr_discount_type_amt').val(''); 
                    $('#tax_on_discount').val(''); 
                    $('#tax_id').val(''); 
                    $('#ptr_discount_amount').val(''); 
                    $('#ptr_total_amt').val(''); 
                    $('#ptr_tax_amount').val('');
                    $('#ptr_net_amount').val('');
                    $('#mrp_total_amt').val('');
                    $('#mrp_tax_amount').val('');
                    $('#mrp_net_amount').val('');
                }
                else
                {
                    get_warning_alert_msg(return_response);
                }
            }
        });
    }  
})
//////////  edit po session cart data
$(document).on('click','.edit_create_po_session_cart_item', function(){
    var post_url = $(this).attr('data-post_url');
    var request_id = $(this).attr('data-session_id');
    edit_create_po_session_cart_item(post_url, request_id);
});
//////////  edit direct grn session cart item
$('#update_create_po_session_cart').hide();
function edit_create_po_session_cart_item(post_url, request_id)
{
    $.ajax({
        url: post_url,
        type: "get",
        data: {
            request_id: request_id,
        },
        cache: false,
        success: function(return_response) {
            // $('.request_cart').load(' .request_cart');
            // $('.create_po_session_data').load(' .create_po_session_data');
            var decode_respone = jQuery.parseJSON(return_response);
            if(decode_respone.status==200)
            {
                console.log(decode_respone.data);
                $('#store_item_id').val(decode_respone.data.item_id);
                $('#store_unit_id').val(decode_respone.data.unit_id);
                $('#rquest_cart_id').val(decode_respone.data.request_cart_id);
                $('#store_item_name').val(decode_respone.data.item_name);
                $('#item_unit_name').val(decode_respone.data.unit_name);
                $('#model_no').val(decode_respone.data.model_no); 
                $('#item_company_code').val(decode_respone.data.company_id);
                $('#description').val(decode_respone.data.descripion); 
                $('#required_quantity').val(decode_respone.data.require_qty); 
                $('#req_ptr_price').val(decode_respone.data.ptr_price); 
                $('#req_mrp_price').val(decode_respone.data.mrp_price); 
                $('#tax_on_ptr').val(decode_respone.data.tax_on_ptr); 
                $('#tax_on_mrp').val(decode_respone.data.tax_on_mrp);
                $('#discount_type').val(decode_respone.data.ptr_discount_type); 
                $('#ptr_discount_type_amt').val(decode_respone.data.ptr_discount_type_amt); 
                $('#tax_on_discount').val(decode_respone.data.tax_on_discount); 
                $('#tax_id').val(decode_respone.data.gst_tax_percent); 
                $('#ptr_discount_amount').val(decode_respone.data.discount_amt); 
                $('#ptr_total_amt').val(decode_respone.data.ptr_total_amt);
                $('#ptr_tax_amount').val(decode_respone.data.ptr_tax_amt); 
                $('#ptr_net_amount').val(decode_respone.data.ptr_net_amt);
                $('#mrp_total_amt').val(decode_respone.data.mrp_total_amt); 
                $('#mrp_tax_amount').val(decode_respone.data.mrp_tax_amt); 
                $('#mrp_net_amount').val(decode_respone.data.mrp_net_amt); 
                $('#session_cart_id').val(request_id);
                $('#update_create_po_session_cart').show();
                $('#add_create_po_session_cart').hide();
            }
            else
            {
                get_warning_alert_msg('Invalid Data');
            }
        }
    });
}
//////////  update create po session cart item
$(document).on('click','#update_create_po_session_cart',function(){
    
    let send_url = $(this).attr('data-url');
    let store_item_id = $('#store_item_id').val();
    let store_item_unit_id = $('#store_unit_id').val();
    let rquest_cart_id = $('#rquest_cart_id').val();
    let item_company_code = $('#item_company_code').val();
    let model_no = $('#model_no').val(); 
    let description = $('#description').val(); 
    let required_quantity = $('#required_quantity').val(); 
    let ptr_price = $('#req_ptr_price').val(); 
    let mrp_price = $('#req_mrp_price').val(); 
    let tax_on_ptr = $('#tax_on_ptr').val();
    let tax_on_mrp = $('#tax_on_mrp').val(); 
    let discount_type = $('#discount_type').val();
    let ptr_discount_type_amt = $('#ptr_discount_type_amt').val(); 
    let tax_on_discount = $('#tax_on_discount').val(); 
    let tax_id = $('#tax_id').val(); 
    let ptr_discount_amount = $('#ptr_discount_amount').val(); 
    let ptr_total_amt = $('#ptr_total_amt').val(); 
    let ptr_tax_amount = $('#ptr_tax_amount').val();
    let ptr_net_amount = $('#ptr_net_amount').val();
    let mrp_total_amt = $('#mrp_total_amt').val();
    let mrp_tax_amount = $('#mrp_tax_amount').val();
    let mrp_net_amount = $('#mrp_net_amount').val();
    let session_cart_id = $('#session_cart_id').val();
    if(required_quantity=='' || mrp_price=='' || ptr_price =='' || item_company_code=='' || store_item_id=='' || session_cart_id=='')
    {
        if(session_cart_id=='')
        {
            get_warning_alert_msg("Invalid Request");
        }
        if(required_quantity=='')
        {
            get_warning_alert_msg("Required Quantity field are required");
        }
        if(mrp_price=='')
        {
            get_warning_alert_msg("MRP field are required");
        }
        if(ptr_price=='')
        {
            get_warning_alert_msg("PTR field are required");
        }
        if(item_company_code=='')
        {
            get_warning_alert_msg("Company field are required");
        }
        if(store_item_id=='')
        {
            get_warning_alert_msg("Item field are required");
        }
        
    }  
    else
    {
        $.ajax({
            url: send_url,
            type: "get",
            data: {
                store_item_id: store_item_id,
                store_item_unit_id: store_item_unit_id,
                rquest_cart_id: rquest_cart_id,
                item_company_code: item_company_code,
                model_no: model_no,
                description: description,
                required_quantity : required_quantity,
                ptr_price: ptr_price, 
                mrp_price: mrp_price, 
                tax_on_ptr: tax_on_ptr,
                tax_on_mrp: tax_on_mrp,
                discount_type: discount_type, 
                ptr_discount_type_amt: ptr_discount_type_amt, 
                tax_on_discount: tax_on_discount,
                tax_id: tax_id, 
                ptr_discount_amount: ptr_discount_amount, 
                ptr_total_amt: ptr_total_amt, 
                ptr_tax_amount: ptr_tax_amount,
                ptr_net_amount: ptr_net_amount, 
                mrp_total_amt: mrp_total_amt,
                mrp_tax_amount: mrp_tax_amount,
                mrp_net_amount: mrp_net_amount,
                session_cart_id: session_cart_id
            },
            cache: false,
            success: function(return_response) {
                $('.request_cart').load(' .request_cart');
                $('.create_po_session_data').load(' .create_po_session_data');
                if(return_response=='Item update Successfully')
                {
                    get_success_alert_msg(return_response);
                    $('#store_item_id').val('');
                    $('#store_item_name').val('');
                    $('#item_unit_name').val('');
                    $('#store_unit_id').val('');
                    $('#rquest_cart_id').val('');
                    $('#item_company_code').val('');
                    $('#model_no').val(''); 
                    $('#description').val(''); 
                    $('#required_quantity').val(''); 
                    $('#req_ptr_price').val(''); 
                    $('#req_mrp_price').val(''); 
                    $('#tax_on_ptr').val('');
                    $('#tax_on_mrp').val(''); 
                    $('#discount_type').val('');
                    $('#ptr_discount_type_amt').val(''); 
                    $('#tax_on_discount').val(''); 
                    $('#tax_id').val(''); 
                    $('#ptr_discount_amount').val(''); 
                    $('#ptr_total_amt').val(''); 
                    $('#ptr_tax_amount').val('');
                    $('#ptr_net_amount').val('');
                    $('#mrp_total_amt').val('');
                    $('#mrp_tax_amount').val('');
                    $('#mrp_net_amount').val('');
                    $('#update_create_po_session_cart').hide();
                    $('#add_create_po_session_cart').show();
                    
                }
                else
                {   
                    get_warning_alert_msg(return_response);
                }
            }
        });
    }  
})
//////////  remove item form create po session cart table
$(document).on('click','.remove_create_po_session_cart_item', function(){
    var post_url = $(this).attr('data-post_url');
    var request_id = $(this).attr('data-session_id');
    var response_class = 'response_class';
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'post',
        data: { _token: token, request_id: request_id },
        success: function(return_response) {
            console.log(return_response);
            get_success_alert_msg(return_response);
            $('.request_cart').load(' .request_cart');
            $('.create_po_session_data').load(' .create_po_session_data');
        }
    });
    return false;
    // store_post_function_with_load_div(post_url, request_id, response_class);
})
/////////////////////////////////////////////////////////
//////////  query for store indent   /////////////
/////////////////////////////////////////////////////////
//////////  show item on key up item name
$(document).on('keyup','#batch_item_name', function(){
    let batch_item_name = $(this).val();
    let url = $(this).attr('data-url');
    $('.show_batch_item_name').show();
    get_batch_item_by_item_name(batch_item_name, url);
});

function get_batch_item_by_item_name(batch_item_name, url)
{
    $.ajax({
        url: url,
        type: "get",
        data: {
            batch_item_name: batch_item_name,
        },
        cache: false,
        success: function(return_response) {
            $('.show_batch_item_name').html(return_response);
        }
    });
} 
$(document).on('keyup','#batch_quantity_by_item_name', function(){
    let item_name = $(this).val();
    let batch_id = $('#batch_id').val();
    let url = $(this).attr('data-url');
    $('.show_batch_item_name').show();
    get_batch_total_quantity_by_item_id_name(item_name,batch_id, url);
});

function get_batch_total_quantity_by_item_id_name(item_name,batch_id, url)
{
    $.ajax({
        url: url,
        type: "get",
        data: {
            item_name: item_name,
            batch_id,batch_id
        },
        cache: false,
        success: function(return_response) {
            $('.show_batch_item_name').html(return_response);
        }
    });
} 
$(document).on('keyup','#department_item_name', function(){
    let item_name = $(this).val();
    let department_id = $('#intra_store_id').val();
    let url = $(this).attr('data-url');
    $('.department_items').show();
    let data = {
        'item_name':item_name,department_id:department_id
    }
    if(department_id=='' || department_id==null)
    {
        get_warning_alert_msg('Kindly Select Department');
    }
    else
    {
        get_department_items_by_item_name(data, url);
    }
    
});

function get_department_items_by_item_name(data, url)
{
    $.ajax({
        url: url,
        type: "get",
        data: data,
        cache: false,
        success: function(return_response) {
            console.log(return_response);
            $('.department_items').html(return_response);
        }
    });
}    
$(document).on('click','.department_batch_item_name', function(){
    let url = $(this).attr('data-url');
    let batch_id = $(this).attr('data-batch_id');
    let department_id = $(this).attr('data-department_id');
    let item_id = $(this).attr('data-item_id');
    let item_code = $(this).attr('data-item_code');
    let item_name = $(this).attr('data-item_name');
    let item_unit_id = $(this).attr('data-item_unit_id');
    let item_unit_name = $(this).attr('data-item_unit_name');
    let batch_no = $(this).attr('data-batch_no');
    let total_quantity = $(this).attr('data-total_quantity');
    $('#batch_item_name').val(item_name);
    $('#department_item_name').val(item_name);
    $('#store_item_id').val(item_id);
    $('#store_item_code').val(item_code);
    $('#store_item_unit_id').val(item_unit_id);
    $('#item_unit_name').val(item_unit_name);
    $('#batch_id').val(batch_id);
    $('#batch_no').val(batch_no);
    // $('#total_quantity').val(total_quantity);
    $('.department_items').hide();
    $('.show_department_batch_item_name').show();
    let data = {item_id:item_id,item_code:item_code,department_id:department_id};
    get_department_batch_item_by_data_id_code(data,url);
});
function get_department_batch_item_by_data_id_code(data,url)
{
    $.ajax({
        url: url,
        method: 'get',
        data: data,
        success: function(return_response) {
            console.log(return_response);
            $('.show_department_batch_item_name').html(return_response);
        }
    });
    return false;
}
$(document).on('click','.store_department_batch_item_name', function(){
    let url = $(this).attr('data-url');
    let item_id = $(this).attr('data-item_id');
    let item_code = $(this).attr('data-item_code');
    let item_name = $(this).attr('data-item_name');
    let store_unit_id = $(this).attr('data-store_unit_id');
    let store_unit_name = $(this).attr('data-store_unit_name');
    let batch_id = $(this).attr('data-batch_id');
    let batch_no = $(this).attr('data-batch_no');
    let model_no = $(this).attr('data-model_no');
    let company_id = $(this).attr('data-company_id');
    let company_name = $(this).attr('data-company_name');
    let total_quantity = $(this).attr('data-total_quantity');
    let ptr_amt = $(this).attr('data-ptr_amt');
    let mrp_amt = $(this).attr('data-mrp_amt');
    $('#store_item_name').val(item_name);
    $('#store_item_id').val(item_id);
    $('#store_item_code').val(item_code);
    $('#store_item_unit_id').val(store_unit_id);
    $('#item_unit_name').val(store_unit_name);
    $('#item_stock').val(total_quantity);
    $('#batch_id').val(batch_id);
    $('#batch_no').val(batch_no);
    $('#model_no').val(model_no); 
    $('.exp_date').val(''); 
    $('#item_company_code').val(company_id);
    $('#total_quantity').val(total_quantity);
    $('.show_department_batch_item_name').hide();
});
$(document).on('click','#add_intra_store_return_session_cart',function(){
    let send_url = $(this).attr('data-url');
    let department_id = $('#intra_store_id').val();
    let store_item_id = $('#store_item_id').val();
    let batch_no = $('#batch_no').val();
    let return_qty = $('#return_qty').val(); 
    let data = {
        department_id:department_id,store_item_id:store_item_id,batch_no:batch_no,return_qty:return_qty
    }
    if(store_item_id=='' || return_qty=='' || batch_no=='' || return_qty=='')
    {
        if(return_qty=='')
        {
            get_warning_alert_msg("request quantity field is required");
        }
        if(store_item_id=='')
        {
            get_warning_alert_msg("Item field is required");
        }
        if(batch_no=='')
        {
            get_warning_alert_msg("Batch Number is required");
        }
        if(return_qty=='')
        {
            get_warning_alert_msg("Return Quantity is required");
        }
        
    }  
    else
    {
        $.ajax({
            url: send_url,
            type: "get",
            data: data,
            cache: false,
            success: function(return_response) {
                // get_warning_alert_msg(return_response);
                get_success_alert_msg(return_response);
                    $('#store_item_id').val('');
                    $('#department_item_name').val('');
                    $('#batch_item_name').val('');
                    $('#store_item_unit_id').val('');
                    $('#item_unit_name').val('');
                    $('#batch_id').val('');
                    $('#batch_no').val('');
                    $('#total_quantity').val('');
                    $('#request_qty').val('');
                    $('.direct_grn_session_data').load(' .direct_grn_session_data');
            }
        });
    }  
})
//////////  hide item on click item name & fill inputs
$(document).on('click','.batch_item_name', function(){
    let url = $(this).attr('data-url');
    let batch_id = $(this).attr('data-batch_id');
    let item_id = $(this).attr('data-item_id');
    let item_code = $(this).attr('data-item_code');
    let item_name = $(this).attr('data-item_name');
    let item_unit_id = $(this).attr('data-item_unit_id');
    let item_unit_name = $(this).attr('data-item_unit_name');
    let batch_no = $(this).attr('data-batch_no');
    let total_quantity = $(this).attr('data-total_quantity');
    $('#batch_item_name').val(item_name);
    $('#store_item_id').val(item_id);
    $('#store_item_code').val(item_code);
    $('#store_item_unit_id').val(item_unit_id);
    $('#item_unit_name').val(item_unit_name);
    $('#batch_id').val(batch_id);
    $('#batch_no').val(batch_no);
    $('#total_quantity').val(total_quantity);
    $('.show_batch_item_name').hide();
    $('.show_store_batch_item_name').show();
    get_store_item_batch_data_by_id_code(item_id, item_code,url);
});
//////////  hide item on click item name & fill inputs
$(document).on('click','.batch_total_qty_by_item_name', function(){
    let item_id = $(this).attr('data-item_id');
    let item_code = $(this).attr('data-item_code');
    let item_name = $(this).attr('data-item_name');
    let item_unit_id = $(this).attr('data-item_unit_id');
    let item_unit_name = $(this).attr('data-item_unit_name');
    let total_quantity = $(this).attr('data-total_quantity');
    
    $('.store_item_name').val(item_name);
    $('#store_item_id').val(item_id);
    $('#store_item_code').val(item_code);
    $('#store_item_unit_id').val(item_unit_id);
    $('#item_unit_name').val(item_unit_name);
    $('#total_quantity').val(total_quantity);
    $('.show_batch_item_name').hide();
});
//////////  check request quantity is not grether then total quantity
$(document).on('keyup','#request_qty',function(){
    var req_qty = $(this).val();
    console.log(req_qty);
    var total_qty = $('#total_quantity').val();
    if(total_qty=='' || total_qty==0)
    {
        get_warning_alert_msg("invalid quantity");
        $('#request_qty').val('');
    }
    else
    {
        if(parseInt(req_qty)>parseInt(total_qty))
        {
            get_warning_alert_msg("invalid quantity");
            $('#request_qty').val('');
        } 
    }
})
//////////  add indent item in session cart
$(document).on('click','#add_indent_session_cart',function(){
    let send_url = $(this).attr('data-url');
    let issue_type = $('#issue_type').val();
    let store_item_id = $('#store_item_id').val();
    let store_item_unit_id = $('#store_item_unit_id').val();
    let batch_id = $('#batch_id').val();
    let batch_no = $('#batch_no').val();
    let request_qty = $('#request_qty').val(); 
    
    if(store_item_id=='' || request_qty=='')
    {
        if(request_qty=='')
        {
            get_warning_alert_msg("request quantity field is required");
        }
        if(store_item_id=='')
        {
            get_warning_alert_msg("Item field is required");
        }
        
    }  
    else
    {
        $.ajax({
            url: send_url,
            type: "get",
            data: {
                store_item_id: store_item_id,
                store_item_unit_id: store_item_unit_id,
                batch_no: batch_no,
                batch_id: batch_id,
                request_qty: request_qty,
                issue_type:issue_type
            },
            cache: false,
            success: function(return_response) {
                // get_warning_alert_msg(return_response);
                get_success_alert_msg(return_response);
                    $('.store_item_name').val('');
                    $('#store_item_id').val('');
                    $('#batch_item_name').val('');
                    $('#store_item_unit_id').val('');
                    $('#item_unit_name').val('');
                    $('#batch_id').val('');
                    $('#batch_no').val('');
                    $('#total_quantity').val('');
                    $('#request_qty').val('');
                    $('.direct_grn_session_data').load(' .direct_grn_session_data');
                // if(return_response=='Item Added Successfully')
                // {
                    
                // }
            }
        });
    }  
})
//////////  edit indent session cart item
$(document).on('click','.edit_indent_cart_item', function(){
    var post_url = $(this).attr('data-post_url');
    var request_id = $(this).attr('data-session_id');
    edit_indent_cart_item(post_url, request_id);
})
//////////  edit direct grn session cart item
$('#update_indent_session_cart').hide();
function edit_indent_cart_item(post_url, request_id)
{
    $.ajax({
        url: post_url,
        type: "get",
        data: {
            request_id: request_id,
        },
        cache: false,
        success: function(return_response) {
            var decode_respone = jQuery.parseJSON(return_response);
            if(decode_respone.status==200)
            {
                $('#store_item_id').val(decode_respone.data.item_id);
                $('#store_item_code').val(decode_respone.data.item_code);
                $('#batch_item_name').val(decode_respone.data.item_name);
                $('#store_item_unit_id').val(decode_respone.data.item_unit_id);
                $('#item_unit_name').val(decode_respone.data.item_unit_name);
                $('#batch_id').val(decode_respone.data.batch_id);
                $('#batch_no').val(decode_respone.data.batch_no);
                $('#total_quantity').val(decode_respone.data.total_quantity); 
                $('#request_qty').val(decode_respone.data.request_qty);
                $('#session_cart_id').val(request_id);
                $('#update_indent_session_cart').show();
                $('#add_indent_session_cart').hide();
            }
            else
            {
                get_warning_alert_msg('Invalid Data');
            }
        }
    });
}
//////////  update session cart data
$(document).on('click','#update_indent_session_cart',function(){
    
    let send_url = $(this).attr('data-url');
    let store_item_id = $('#store_item_id').val();
    let store_item_unit_id = $('#store_item_unit_id').val();
    let batch_id = $('#batch_id').val();
    let batch_no = $('#batch_no').val();
    let request_qty = $('#request_qty').val(); 
    let session_cart_id = $('#session_cart_id').val();
    
    if(store_item_id=='' || request_qty=='')
    {
        if(request_qty=='')
        {
            get_warning_alert_msg("request quantity field is required");
        }
        if(store_item_id=='')
        {
            get_warning_alert_msg("Item field is required");
        }
        
    }  
    
    else
    {
        $.ajax({
            url: send_url,
            type: "get",
            data: {
                store_item_id: store_item_id,
                store_item_unit_id: store_item_unit_id,
                batch_no: batch_no,
                batch_id: batch_id,
                request_qty: request_qty,
                session_cart_id: session_cart_id
            },
            cache: false,
            success: function(return_response) {
                if(return_response=='Item update Successfully')
                {
                    get_success_alert_msg(return_response);
                    $('#store_item_id').val('');
                    $('#batch_item_name').val('');
                    $('#store_item_unit_id').val('');
                    $('#item_unit_name').val('');
                    $('#batch_id').val('');
                    $('#batch_no').val('');
                    $('#total_quantity').val('');
                    $('#request_qty').val('');
                    $('#update_indent_session_cart').hide();
                    $('#add_indent_session_cart').show();
                    $('.direct_grn_session_data').load(' .direct_grn_session_data');
                }
                else
                {   
                    get_warning_alert_msg(return_response);
                }
            }
        });
    }  
})

/////////////////////////////////////////////////////////
//////////  query for store indent approval /////////////
/////////////////////////////////////////////////////////
$(document).on('keyup','.approve_qty',function(){
    var indent_id = $(this).attr('data-indent_id');
    var approve_qty = $(this).val();
    var req_qty = $('#request_qty_'+indent_id).val();
    var net_issue_quantity = $('#net_issue_quantity_'+indent_id).val();
    console.log(indent_id+' - '+req_qty);
    if(parseInt(approve_qty)>parseInt(net_issue_quantity))
    {
        get_warning_alert_msg('Cant enter quantity more than requested quantity.');
        $(this).val(0);
    }
})

$(document).on('change', '.store_department_id', function(){
    const department_id = $(this).val();
    const post_url = $(this).attr('data-post_url');
    const response_class = 'response_class';
    post_data = {
        department_id: department_id,
    }
    store_view_data_function_with_load_div(post_url, post_data, response_class)
})
$(document).on("change", '.department_stock_row', function() {
    var dep_stock_row = $(this).val();
    if ($(this).prop("checked") == true) {
        $('#consumption_qty_'+dep_stock_row).attr('readonly', false);
    }
    if ($(this).prop("checked") == false) {
        $('#consumption_qty_'+dep_stock_row).attr('readonly', true);
        $('#consumption_qty_'+dep_stock_row).val('');
    }
})
$(document).on('keyup', '.store_consumption_qty', function(){
    const consumption_qty = $(this).val();
    const current_row = $(this).attr('data-row_id');
    const current_qty = $('#current_qty_'+current_row).val();
    if(parseInt(current_qty) < parseInt(consumption_qty))
    {
        get_warning_alert_msg("Invalid Quantity");
        $(this).val('');
    }
})

$(document).on('change','#store_intra_store_id', function(){
    var department_id = $(this).val();
    var post_url = $(this).attr('data-url');
    var indent_id = $(this).attr('data-indent_id');
    var response_class = 'indent_request_no';
    var post_data = {department_id:department_id,indent_id:indent_id};
    store_view_data_function_with_load_div(post_url, post_data, response_class);
})

//////////  remove item form direct grn session cart table
$(document).on('click','.remove_store_direct_grn_cart_item', function(){
    var post_url = $(this).attr('data-post_url');
    var request_id = $(this).attr('data-session_id');
    var response_class = 'direct_grn_session_data';
    store_post_function_with_load_div(post_url, request_id, response_class);
})

$(document).on('change','.store_company_code',function(){
    var company_code = $(this).val();
    var type = 'company';
    var rowid = $(this).attr('data-row_id');
    var url = $(this).attr('data-url');
    updateStoreBatchCurrentStock(company_code,rowid,type,url);
})
$(document).on('keyup','.sr_no',function(){
    var sr_no = $(this).val();
    var type = 'sr_no';
    var rowid = $(this).attr('data-row_id');
    var url = $(this).attr('data-url');
    updateStoreBatchCurrentStock(sr_no,rowid,type,url);
})
$(document).on('keyup','.total_quantity',function(){
    var total_quantity = $(this).val();
    var type = 'quantity';
    var rowid = $(this).attr('data-row_id');
    var url = $(this).attr('data-url');
    updateStoreBatchCurrentStock(total_quantity,rowid,type,url);
})
$(document).on('keyup','.store_batch_model_no',function(){
    var model_no = $(this).val();
    var type = 'model_no';
    var rowid = $(this).attr('data-row_id');
    var url = $(this).attr('data-url');
    updateStoreBatchCurrentStock(model_no,rowid,type,url);
})

function updateStoreBatchCurrentStock(Upcolumn,rowid,type,url)
{
    $.ajax({
        url: url,
        method: 'get',
        data: {Upcolumn:Upcolumn,rowid:rowid,type:type},
        success: function(return_response) {
            get_success_alert_msg(return_response);
            console.log(return_response);
        }
    });
    return false;
}





function store_view_data_function_with_load_div(post_url, post_data, response_class)
{
    var token = $('meta[name="csrf-token"]').attr('content');
    post_data['_token'] = token;
    $.ajax({
        url: post_url,
        method: 'get',
        data: post_data,
        success: function(return_response) {
            console.log(return_response);
            // $('.'+response_class).load(' .'+response_class);
            $('.'+response_class).html(return_response);
        }
    });
    return false;
}

function store_post_function_with_load_div(post_url, request_id, response_class)
{
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'post',
        data: { _token: token, request_id: request_id },
        success: function(return_response) {
            console.log(return_response);
            get_success_alert_msg(return_response);
            $('.'+response_class).load(' .'+response_class);
        }
    });
    return false;
}

// function get_global_dependence_dorpdown_by_request_id(request_id, post_url, response_class) {
//     var token = $('meta[name="csrf-token"]').attr('content');
//     $.ajax({
//         url: post_url,
//         method: 'get',
//         data: { _token: token, request_id: request_id },
//         success: function(return_response) {
//             $('.' + response_class).html(return_response);
//         }
//     });
//     return false;
// }