$('#user_id_for_diagnostic').on('change', function(event) {
    let request_id = $(this).val();
    let post_url = '../get_diagnostic_service_heads_by_user_id';
    let response_class = 'response_class';
    global_post_diagnostic_function_for_request_id(request_id, post_url, response_class);
});

$('.diagnostic_service_head_id').on('change', function(event) {

    let request_id = $(this).val();
    let post_url = $(this).attr('data-post_url');
    let response_class = 'response_class';
    global_post_diagnostic_function_for_request_id(request_id, post_url, response_class);
});
////////////////////////////////////////////////////////////
////////////  script for diagnostic reporting   ////////////
////////////////////////////////////////////////////////////
$('.diagnostic_date').change(function() {
    var get_current_date = $(this).val();
    var get_service_type = $('.diagnostic_service_type').val();
    var get_service_status = $('.diagnostic_service_status').val();
    get_diagnostic_radiology_receptions(get_current_date, get_service_type, get_service_status);
});
$('.diagnostic_service_type').change(function() {
    var get_current_date = $('.diagnostic_date').val();
    var get_service_type = $(this).val();
    var get_service_status = $('.diagnostic_service_status').val();
    get_diagnostic_radiology_receptions(get_current_date, get_service_type, get_service_status);
});
$('.diagnostic_service_status').change(function() {
    var get_current_date = $('.diagnostic_date').val();
    var get_service_type = $('.diagnostic_service_type').val();
    var get_service_status = $(this).val();
    get_diagnostic_radiology_receptions(get_current_date, get_service_type, get_service_status);
});

function get_diagnostic_radiology_receptions(get_current_date, get_service_type, get_service_status) {
    $.ajax({
        url: '/diagnostics/get_diagnostic_radiology_receptions',
        type: "get",
        data: {
            get_current_date: get_current_date,
            get_service_type: get_service_type,
            get_service_status: get_service_status
        },
        cache: false,
        success: function(return_response) {
            console.log(return_response);
            $('.lab_response_data').html(return_response);
        }
    });
}
$(document).on('click', '.diagnostic_template', function() {
    let order_id = $("input[name='collection_order_id']:checked").val();
    let template_id = $(this).attr('data-template_id');
    let template_title = $(this).attr('data-template_title');
    let template_details = $(this).attr('data-template_details');
    $('#service_order_id').val(order_id);
    $('#template_id').val(template_id);
    $('#template_title').val(template_title);
    CKEDITOR.instances.editor.setData(template_details);
    $('.testMemo').val(template_details); 
    $('#editor').val(template_details);
    // $('#formsummernote').val(template_details);
});
$('#store_template_in_session').on('submit', function(event) {
    event.preventDefault();
    var data = $(this).serialize();
    let service_order_id = $('#service_order_id').val();
    if (service_order_id == '') {
        alert('please select service.');
    } else {
        $.ajax({
            url: '/diagnostics/store_template_in_session',
            method: 'get',
            data: $(this).serialize(),
            success: function(return_response) {
                get_success_alert_msg(return_response);
                // $('#template_model').modal('hide');
                location.reload();
            }
        });
        return false;
    }
});
////////////////////////////////////////////////////////////
///////  script for diagnostic report Authorized   /////////
////////////////////////////////////////////////////////////
$('.rep_auth_date').change(function() {
    var get_current_date = $(this).val();
    var get_service_type = $('.rep_auth_service_type').val();
    var get_service_status = $('.rep_auth_service_status').val();
    get_diagnostic_reporting(get_current_date, get_service_type, get_service_status);
});
$('.rep_auth_service_type').change(function() {
    var get_current_date = $('.rep_auth_date').val();
    var get_service_type = $(this).val();
    var get_service_status = $('.rep_auth_service_status').val();
    get_diagnostic_reporting(get_current_date, get_service_type, get_service_status);
});
$('.rep_auth_service_status').change(function() {
    var get_current_date = $('.rep_auth_date').val();
    var get_service_type = $('.rep_auth_service_type').val();
    var get_service_status = $(this).val();
    get_diagnostic_reporting(get_current_date, get_service_type, get_service_status);
});

function get_diagnostic_reporting(get_current_date, get_service_type, get_service_status) {
    $.ajax({
        url: '/diagnostics/get_diagnostic_reporting',
        type: "get",
        data: {
            get_current_date: get_current_date,
            get_service_type: get_service_type,
            get_service_status: get_service_status
        },
        cache: false,
        success: function(return_response) {
            console.log(return_response);
            $('.lab_response_data').html(return_response);
        }
    });
}
$(document).on('click', '.authorized_template', function() {
    let template_details = $(this).attr('data-template_details');
    let order_id = $(this).attr('data-order_id');
    // $('.note-editable').html(template_details);
    // $('#formsummernote').html(template_details);
    // $('#formsummernote').val(template_details);
    // $('#formsummernote').code(template_details);
    CKEDITOR.instances.editor.setData(template_details);
    $('.template_details').val(template_details); 
    $('#editor').val(template_details);
    // $('#testCode').val(template_details);
    // $('.order_id').val(template_details);
})
$('.print_auth_report').click(function() {
        let order_id = $(this).attr('data-order_id');
        let service_order_id = $(this).attr('data-service_order_id');
        let request_id = $(this).attr('data-request_id');
        let reporting_id = $(this).attr('data-reporting_id');
        let page_url = '/diagnostics/reports/print-authorized-report/' + order_id + '/' + service_order_id + '/' + request_id + '/' + reporting_id;
        global_print_function_for_diagnostic_open_in_new_widow(page_url);
    })
    ////////////////////////////////////////////////////////////////
    /////////////    global function for diagnostic   //////////////
    ///////////////////////////////////////////////////////////////

function global_print_function_for_diagnostic_open_in_new_widow(page_url) {
    window.open(page_url, 'mywindow', 'location=0,status=0,scrollbars=0,width=1000,height=600');
}
/////////////// global post function for mrd response data ///////////////
function global_post_diagnostic_function_for_request_id(request_id, post_url, response_class) {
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
function global_post_diagnostic_function_for_get_response(post_data, post_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'get',
        data: post_data,
        success: function(return_response) {
            console.log(return_response);
            $('.' + response_class).load(' .' + response_class);
            // alert(return_response);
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