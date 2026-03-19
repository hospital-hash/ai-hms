$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function updateQuantity() {
    const dosage = $('#dosage').val();
    const days = parseInt($('#days').val(), 10);
    
    if (isNaN(days)) {
        $('#quantity').val(0);
        return;
    }

    let quantity = 0;

    switch (dosage) {
        case 'BD':
            quantity = 2 * days;
            break;
        case 'TDS':
            quantity = 3 * days;
            break;
        default:
            quantity = 1 * days;
    }

    $('#quantity').val(quantity);
}

// Trigger on keyup and change
$(document).on('keyup change', '#days, #dosage', updateQuantity);

$('#days').on('input', function() {
    let value = parseInt($(this).val(), 10);
    // Check if value is a number and greater than 2
    if (!isNaN(value) && value > 5) {
        get_warning_alert_msg('Invalid days. Please enter 5 or less.');
        $(this).val(''); // Clear the input field
    }
});


//////////  script for discharge summary //////////
$(document).on('change', '.opd_patient_by_department_id', function() {
    let request_id = $(this).val();
    let post_url = 'opd_patient_by_department_id';
    let response_class = 'return_response';
    global_post_mrd_function_for_get_response(request_id, post_url, response_class);
})
$(document).on('change', '.ipd_patient_by_sub_ward_id', function() {
        let request_id = $(this).val();
        let post_url = 'ipd_patient_by_sub_ward_id';
        let response_class = 'return_response';
        global_post_mrd_function_for_get_response(request_id, post_url, response_class);
    })
    //  store data in drug advice
$('#store_drug_advice').on('click', function(event) {
    let item_id = $('.batch_item_id').val();
    let drug_advice_id = $('.drug_advice_id').val();
    let duration_session = $('.duration_session').val();
    let duration_time = $('.duration_time').val();
    let discharge_summary_id = $('.discharge_summary_id').val();
    let post_data = {
        'item_id': item_id,
        'drug_advice_id': drug_advice_id,
        'duration_session': duration_session,
        'duration_time': duration_time,
        'discharge_summary_id': discharge_summary_id,
    };
    if (item_id == '' || drug_advice_id == '' || duration_session == '' || duration_time == '') {
        alert('all field are required');
    } else {
        let post_url = 'store-drug-advice';
        let response_class = 'drug_advice_reponse'
        global_post_mrd_function_for_store_data(post_data, post_url, response_class);
    }
});
//  remove item from drug advance
$(document).on('click', '.remove_drug_advice', function() {
        let request_id = $(this).attr('data-id');
        let post_url = 'remove_drug_advice';
        let response_class = 'drug_advice_reponse';
        global_function_mrd_for_remove_item(request_id, post_url, response_class);
    })
    //  store baby inforation
$('#store_baby_info').on('click', function(event) {
    let date = $('.new_born_baby_date').val();
    let time = $('.new_born_baby_time').val();
    let gender_id = $('.baby_gender_id').val();
    let discharge_summary_id = $('.discharge_summary_id').val();
    let post_data = {
        'date': date,
        'time': time,
        'gender_id': gender_id,
        'discharge_summary_id': discharge_summary_id,
    };
    if (date == '' || time == '' || gender_id == '') {
        alert('all field are required');
    } else {
        let post_url = 'store_baby_info';
        let response_class = 'baby_info'
        global_post_mrd_function_for_store_data(post_data, post_url, response_class);
    }
});

$('#submitCart').on('click', function() {
    let cartData = [];

    $('#cart_tbody tr').each(function() {
        const row = $(this);
        const item = {
            item_name: row.find('input[name="item_name"]').val(),
            item_id: row.find('input[name="item_id"]').val(),
            dosage: row.find('select[name="dosage"]').val(),
            days: row.find('input[name="days"]').val(),
            special_instruction: row.find('select[name="special_instruction"]').val(),
            quantity: row.find('input[name="quantity"]').val(),
            remarks: row.find('input[name="remarks"]').val(),
        };
        cartData.push(item);
    });
    console.log(cartData);
    // Send to API
    $.ajax({
        url: '/mrd/transaction/admission/store-nursing-care-session', // change to your API endpoint
        type: 'get',
        data: { cart: cartData },
        contentType: 'application/json',
        
        success: function(response) {
            console.log("this is response");
            console.log(response);
            get_success_alert_msg(response);
            $('.show_cart_item').load(' .show_cart_item');
            $('#cart_tbody tr').each(function() {
                const row = $(this);
                row.find('input[name="item_name"]').val('');
                row.find('input[name="item_id"]').val('');
                row.find('select[name="dosage"]').val('');
                row.find('input[name="days"]').val('');
                row.find('input[name="quantity"]').val('');
                row.find('input[name="remarks"]').val('');
            });
        },
        error: function(xhr) {
            console.error('Error:', xhr.responseText);
            alert('Failed to save cart.');
        }
    });
});

//  remove item from baby information
$(document).on('click', '.remove_baby_info', function() {
    let request_id = $(this).attr('data-id');
    let post_url = 'remove_baby_info';
    let response_class = 'baby_info';
    global_function_mrd_for_remove_item(request_id, post_url, response_class);
})

/////////////// global post function for mrd response data ///////////////
function global_post_mrd_function_for_get_response(request_id, post_url, response_class) {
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
/////////////// global post function store data ///////////////
function global_post_mrd_function_for_store_data(post_data, post_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'post',
        data: post_data,
        success: function(return_response) {
            console.log(return_response);
            $('.' + response_class).load(' .' + response_class);
            alert(return_response);
        }
    });
    return return_response;
}
/////////////// global post function for dependency dropdown ///////////////
function global_function_mrd_for_remove_item(request_id, post_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'post',
        data: { _token: token, request_id: request_id },
        success: function(return_response) {
            console.log(return_response);
            alert('item remove successfully.');
            $('.' + response_class).load(' .' + response_class);
        }
    });
    return false;
}