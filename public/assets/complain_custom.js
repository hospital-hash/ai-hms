





$(document).on('change', '#user_id_for_complain_type_master', function() {
    let request_id = $(this).val();
    let post_url = $(this).attr('data-url');
    let response_class = 'response_class';
    request_data = {
        request_id : request_id,
    }
    global_compain_function_for_get_single_response_data(request_data, post_url, response_class);
});
$('#parmamentStatus').hide();
$(document).on('click','.view_complain_details', function(){
    let request_id = $(this).attr('data-compain_id');
    let response_status = $(this).attr('data-response_status');
    request_data = {
        request_id : request_id,
        response_status :response_status,
    }
    let post_url = $(this).attr('data-url');
    let response_class = 'response_class';
    $('.complain_ticket_id').val(request_id);

    $.ajax({
        url: post_url,
        method: 'get',
        data: {  request_data: request_data },
        success: function(return_response) {
            var encode_response = jQuery.parseJSON(return_response);
            $('.' + response_class).html(encode_response.output);
            if(encode_response.form_status=='show')
            {
                $('.response_form').show();
            }
            else
            {
                $('.response_form').hide();
            }
            if(encode_response.permamentStatus=='show')
            {
                $('#parmamentStatus').show();
                $('#allStatus').hide();
                $('#allStatus').removeAttr('required');
                
            }
            else
            {
                $("#parmamentStatus").removeAttr('name');
            }
        }
    });
})
function global_compain_function_for_get_single_response_data(request_data, post_url, response_class) {
    let token = $('meta[name="csrf-token"]').attr('content');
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

