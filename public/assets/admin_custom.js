//////////  script for admin >>> transaction >>> role define master
//////////  script for check uncheck medical support
//////////  default checked all medical support system
// $('.all_medical_system').prop('checked',true);
// $('.roles').prop("checked", true);
// $('.role_modules').prop("checked", true);
// $('.child_role_modules').prop("checked", true);
// $('.sub_child_role_modules').prop("checked", true);
// //////////  default checked all save medical support system
// $('.all_save_medical_system').prop('checked',true);
// $('.save_roles').prop("checked", true);
// $('.save_role_modules').prop("checked", true);
// $('.save_child_role_modules').prop("checked", true);
// $('.save_sub_child_role_modules').prop("checked", true);
// //////////  default checked all edit medical support system
// $('.all_edit_medical_system').prop('checked',true);
// $('.edit_roles').prop("checked", true);
// $('.edit_role_modules').prop("checked", true);
// $('.edit_child_role_modules').prop("checked", true);
// $('.edit_sub_child_role_modules').prop("checked", true);
// //////////  default checked all delete medical support system
// $('.all_delete_medical_system').prop('checked',true);
// $('.delete_roles').prop("checked", true);
// $('.delete_role_modules').prop("checked", true);
// $('.delete_child_role_modules').prop("checked", true);
// $('.delete_sub_child_role_modules').prop("checked", true);
// //////////  default checked all print medical support system
// $('.all_print_medical_system').prop('checked',true);
// $('.print_roles').prop("checked", true);
// $('.print_role_modules').prop("checked", true);
// $('.print_child_role_modules').prop("checked", true);
// $('.print_sub_child_role_modules').prop("checked", true);
// check all with one click

$('#incentive_amount').hide();
const incentive_free_paid_service = document.querySelectorAll('.incentive_free_paid_service');
incentive_free_paid_service.forEach(function(radio) {
    radio.addEventListener('change', function() {
        console.log(this.value);
        if (this.value == "1") {
            $('#incentive_amount').hide();
        } else if (this.value == "0") {
            $('#incentive_amount').show();
        }
    });
});




$(document).on("change", '.all_medical_system', function() {
    if ($(this).prop("checked") == true) {
        $('.roles').prop("checked", true);
        $('.role_modules').prop("checked", true);
        $('.child_role_modules').prop("checked", true);
        $('.sub_child_role_modules').prop("checked", true);
    }
    if ($(this).prop("checked") == false) {
        $('.roles').prop("checked", false);
        $('.role_modules').prop("checked", false);
        $('.child_role_modules').prop("checked", false);
        $('.sub_child_role_modules').prop("checked", false);
    }
})
$(document).on("change", '.all_save_medical_system', function() {
    if ($(this).prop("checked") == true) {
        $('.save_roles').prop("checked", true);
        $('.save_role_modules').prop("checked", true);
        $('.save_child_role_modules').prop("checked", true);
        $('.save_sub_child_role_modules').prop("checked", true);
    }
    if ($(this).prop("checked") == false) {
        $('.save_roles').prop("checked", false);
        $('.save_role_modules').prop("checked", false);
        $('.save_child_role_modules').prop("checked", false);
        $('.save_sub_child_role_modules').prop("checked", false);
    }
})
$(document).on("change", '.all_edit_medical_system', function() {
    if ($(this).prop("checked") == true) {
        $('.edit_roles').prop("checked", true);
        $('.edit_role_modules').prop("checked", true);
        $('.edit_child_role_modules').prop("checked", true);
        $('.edit_sub_child_role_modules').prop("checked", true);
    }
    if ($(this).prop("checked") == false) {
        $('.edit_roles').prop("checked", false);
        $('.edit_role_modules').prop("checked", false);
        $('.edit_child_role_modules').prop("checked", false);
        $('.edit_sub_child_role_modules').prop("checked", false);
    }
})
$(document).on("change", '.all_delete_medical_system', function() {
    if ($(this).prop("checked") == true) {
        $('.delete_roles').prop("checked", true);
        $('.delete_role_modules').prop("checked", true);
        $('.delete_child_role_modules').prop("checked", true);
        $('.delete_sub_child_role_modules').prop("checked", true);
    }
    if ($(this).prop("checked") == false) {
        $('.delete_roles').prop("checked", false);
        $('.delete_role_modules').prop("checked", false);
        $('.delete_child_role_modules').prop("checked", false);
        $('.delete_sub_child_role_modules').prop("checked", false);
    }
})
$(document).on("change", '.all_print_medical_system', function() {
    if ($(this).prop("checked") == true) {
        $('.print_roles').prop("checked", true);
        $('.print_role_modules').prop("checked", true);
        $('.print_child_role_modules').prop("checked", true);
        $('.print_sub_child_role_modules').prop("checked", true);
    }
    if ($(this).prop("checked") == false) {
        $('.print_roles').prop("checked", false);
        $('.print_role_modules').prop("checked", false);
        $('.print_child_role_modules').prop("checked", false);
        $('.print_sub_child_role_modules').prop("checked", false);
    }
})
// check uncheck with role
$(document).on("change", '.roles', function() {
    let role_id = $(this).attr('data-role_id');
    if ($(this).prop("checked") == true) {
        $('.roles_'+role_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.roles_'+role_id).prop("checked", false); 
    }
})
// check uncheck with role_modules
$(document).on("change", '.role_modules', function() {
    let role_moddule_id = $(this).attr('data-role_module_id');
    if ($(this).prop("checked") == true) {
        $('.role_modules_'+role_moddule_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.role_modules_'+role_moddule_id).prop("checked", false); 
    }
})
// check uncheck with child_role_modules
$(document).on("change", '.child_role_modules', function() {
    let child_role_module_id = $(this).attr('data-child_role_module_id');
    if ($(this).prop("checked") == true) {
        $('.child_role_modules_'+child_role_module_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.child_role_modules_'+child_role_module_id).prop("checked", false); 
    }
})
$(document).on("change", '.sub_child_role_modules', function() {
    
    let sub_child_role_module_id = $(this).attr('data-sub_child_role_module_id');
    if ($(this).prop("checked") == true) {
        // alert('checked');
        $('.sub_sub_child_role_modules_'+sub_child_role_module_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        // alert('unchecked');
        $('.sub_sub_child_role_modules_'+sub_child_role_module_id).prop("checked", false); 
    }
})
////////////////////////////////////////////////////
// check uncheck with save roles
$(document).on("change", '.save_roles', function() {
    let role_id = $(this).attr('data-role_id');
    if ($(this).prop("checked") == true) {
        $('.save_roles_'+role_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.save_roles_'+role_id).prop("checked", false); 
    }
})
// check uncheck with save role_modules
$(document).on("change", '.save_role_modules', function() {
    let role_moddule_id = $(this).attr('data-role_module_id');
    if ($(this).prop("checked") == true) {
        $('.save_role_modules_'+role_moddule_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.save_role_modules_'+role_moddule_id).prop("checked", false); 
    }
})

// check uncheck with save child_role_modules
$(document).on("change", '.save_child_role_modules', function() {
    let child_role_module_id = $(this).attr('data-child_role_module_id');
    if ($(this).prop("checked") == true) {
        $('.save_child_role_modules_'+child_role_module_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.save_child_role_modules_'+child_role_module_id).prop("checked", false); 
    }
})
////////////////////////////////////////////////////
// check uncheck with edit roles
$(document).on("change", '.edit_roles', function() {
    let role_id = $(this).attr('data-role_id');
    if ($(this).prop("checked") == true) {
        $('.edit_roles_'+role_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.edit_roles_'+role_id).prop("checked", false); 
    }
})
// check uncheck with edit role_modules
$(document).on("change", '.edit_role_modules', function() {
    let role_moddule_id = $(this).attr('data-role_module_id');
    if ($(this).prop("checked") == true) {
        $('.edit_role_modules_'+role_moddule_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.edit_role_modules_'+role_moddule_id).prop("checked", false); 
    }
})
// check uncheck with edit_role_modules
$(document).on("change", '.edit_child_role_modules', function() {
    let child_role_module_id = $(this).attr('data-child_role_module_id');
    if ($(this).prop("checked") == true) {
        $('.edit_child_role_modules_'+child_role_module_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.edit_child_role_modules_'+child_role_module_id).prop("checked", false); 
    }
})
////////////////////////////////////////////////////
// check uncheck with delete roles
$(document).on("change", '.delete_roles', function() {
    let role_id = $(this).attr('data-role_id');
    if ($(this).prop("checked") == true) {
        $('.delete_roles_'+role_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.delete_roles_'+role_id).prop("checked", false); 
    }
})
// check uncheck with delete role_modules
$(document).on("change", '.delete_role_modules', function() {
    let role_moddule_id = $(this).attr('data-role_module_id');
    if ($(this).prop("checked") == true) {
        $('.delete_role_modules_'+role_moddule_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.delete_role_modules_'+role_moddule_id).prop("checked", false); 
    }
})
// check uncheck with delete child_role_modules
$(document).on("change", '.delete_child_role_modules', function() {
    let child_role_module_id = $(this).attr('data-child_role_module_id');
    if ($(this).prop("checked") == true) {
        $('.delete_child_role_modules_'+child_role_module_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.delete_child_role_modules_'+child_role_module_id).prop("checked", false); 
    }
})
////////////////////////////////////////////////////
// check uncheck with print roles
$(document).on("change", '.print_roles', function() {
    let role_id = $(this).attr('data-role_id');
    if ($(this).prop("checked") == true) {
        $('.print_roles_'+role_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.print_roles_'+role_id).prop("checked", false); 
    }
})
// check uncheck with print role_modules
$(document).on("change", '.print_role_modules', function() {
    let role_moddule_id = $(this).attr('data-role_module_id');
    if ($(this).prop("checked") == true) {
        $('.print_role_modules_'+role_moddule_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.print_role_modules_'+role_moddule_id).prop("checked", false); 
    }
})
// check uncheck with print child_role_modules
$(document).on("change", '.print_child_role_modules', function() {
    let child_role_module_id = $(this).attr('data-child_role_module_id');
    if ($(this).prop("checked") == true) {
        $('.print_child_role_modules_'+child_role_module_id).prop("checked", true); 
    }
    if ($(this).prop("checked") == false) {
        $('.print_child_role_modules_'+child_role_module_id).prop("checked", false); 
    }
})
/////////////////////////////////////////////////////////////
///////////////  script for scheme discount  ////////////////
/////////////////////////////////////////////////////////////
$(document).on('keyup', '.scheme_discount_percent', function() {
    const discount_percent = $(this).val();
    const ipid = $(this).attr('data-ipid');
    const service_cart_id = $(this).attr('data-service_cart_id');
    const url = $(this).attr('data-url');
    if(discount_percent>=101)
    {
        get_success_alert_msg('invalid discount Amount');
        $(this).val(100);
    }
    else
    {
        $.ajax({
            url: url,
            type: "get",
            data: {
                ipid: ipid,service_cart_id:service_cart_id,discount_percent:discount_percent
            },
            success: function(return_response) {
                console.log(return_response);
                var decode_response = jQuery.parseJSON(return_response);
                if(decode_response.status==200)
                {
                    get_success_alert_msg(decode_response.msg);
                    $('.scheme_discount_amount_'+service_cart_id).html(decode_response.discount_amt)
                }
                else
                {
                    get_success_alert_msg(decode_response.msg);
                }
            }
        });
    }
})

/////////////////////////////////////////////////////////////
///////////////  script for fource full cancelled service  ////////////////
/////////////////////////////////////////////////////////////
$(document).on('click', '.cancel_opd_ipd_service', function() {
    $(this).prop('disabled', true);
    const service_cart_id = $(this).attr('data-service_cart_id');
    const service_type = $(this).attr('data-service_type');
    const url = $(this).attr('data-url');
    $.ajax({
        url: url,
        type: "get",
        data: {
            service_cart_id: service_cart_id,service_type:service_type
        },
        success: function(return_response) {
            console.log(return_response);
            var decode_response = jQuery.parseJSON(return_response);
            if(decode_response.status==200)
            {
                $(this).html('Cancelled');
                get_success_alert_msg(decode_response.msg);
               
            }
            else
            {
                get_success_alert_msg(decode_response.msg);
            }
        }
    });

})

//////////////////////////////////////////////////////////////
//////////////  script for login creation   //////////////////
//////////////////////////////////////////////////////////////
$(document).on('change','#role_code',function(){
    let role_code = $(this).val();
    let url = $(this).attr('data-url');
    
    $.ajax({
        url: url,
        type: "get",
        data: {
            role_code: role_code,
        },
        success: function(return_response) {
            console.log(return_response);
            $('.return_response').html(return_response);
        }
    });
})

$(document).on('keyup','.login_member_code', function(){
    let member_type = $('.login_member_type').val();
    let login_member_code = $(this).val();
    let url = $(this).attr('data-url');
    if(member_type==''||member_type==null)
    {
        //$(this).val('');
    }
    else
    {
        $.ajax({
            url: url,
            type: "get",
            data: {
                login_member_code: login_member_code,
                member_type:member_type
            },
            success: function(return_response) {
                var decode_response = jQuery.parseJSON(return_response);
                console.log(decode_response);
                $('.login_member_name').val(decode_response.name);
                $('.login_email').val(decode_response.email);
                $('.login_name').val(decode_response.login_name);
                // $('.return_response').html(return_response);
            }
        });
    }
})

//////////////////////////////////////////////////////////////
//////////  start toggle here for user role define  //////////
//////////  toggle for role
$(document).on('click', '.role_name', function(){
    let role_id = $(this).attr('data-role_id');
    $('#role_modules_' + role_id).slideToggle();
});
//////////  toggle for role module 
$(document).on('click', '.role_module_name', function(){
    let role_module_id = $(this).attr('data-role_module_id');
    $('#sub_role_modules_' + role_module_id).slideToggle();
});
//////////  toggle for child role module 
$(document).on('click', '.child_role_module_name', function(){
    let child_role_module_id = $(this).attr('data-child_role_module_id');
    $('#sub_child_role_modules_' + child_role_module_id).slideToggle();
});
//////////  toggle for sub child role module 
$(document).on('click', '.sub_child_role_module_name', function(){
    let sub_child_role_module_id = $(this).attr('data-sub_child_role_module_id');
    $('#sub_sub_child_role_modules_' + sub_child_role_module_id).slideToggle();
});

$(document).on('click','.hospital_service_cancellation', function(){
    const cart_id = $(this).attr('data-cart_id');
    const type = $(this).attr('data-type');
    const cart_order_id = $(this).attr('data-cart_order_id');
    const url = $(this).attr('data-url');
    $.ajax({
        url: url,
        method: 'get',
        data: { cart_id: cart_id, type: type, cart_order_id:cart_order_id },
        success: function(return_response) {
            console.log(return_response);
            get_success_alert_msg(return_response);
            // $('#row_id_'+cart_id).hide();
        }
    });
    return false;


})





$(document).on('change', '#user_id_for_intra_store', function() {
    let request_id = $(this).val();
    let post_url = 'get_intra_store_by_user_id';
    let response_class = 'response_class';
    global_function_for_admin_module_get_data(request_id, post_url, response_class);
});
$(document).on('change', '#user_id_for_departments', function() {
    let request_id = $(this).val();
    let post_url = $(this).attr('data-url');;
    let response_class = 'response_class';
    global_function_for_admin_module_get_data(request_id, post_url, response_class);
});

$(document).on('keyup','.doctor_consult_fee', function(){
    var feeAmt = $(this).val();
    var discount_type = 'percent';
    var discount_type_amount = 0;
    var doctCode = $(this).attr('data-member_code');
    var doc_consultations_id = $(this).attr('data-doc_consultations_id');
    var company_id = $(this).attr('data-company_id');
    var fee_type = $(this).attr('data-fee_type');
    insert_update_doctor_conultation_fee(feeAmt, discount_type,discount_type_amount, doctCode, doc_consultations_id, company_id, fee_type);
})
$(document).on('change','.doct_const_discount_type', function(){
    var feeAmt = 0;
    var discount_type = $(this).val();
    var discount_type_amount = 0;
    var doctCode = $(this).attr('data-member_code');
    var doc_consultations_id = $(this).attr('data-doc_consultations_id');
    var company_id = $(this).attr('data-company_id');
    var fee_type = $(this).attr('data-fee_type');
    insert_update_doctor_conultation_fee(feeAmt, discount_type,discount_type_amount, doctCode, doc_consultations_id, company_id, fee_type);
})
$(document).on('keyup','.discount_type_amount', function(){
    var feeAmt = 0;
    var discount_type = 'percent';
    var discount_type_amount = $(this).val();
    var doctCode = $(this).attr('data-member_code');
    var doc_consultations_id = $(this).attr('data-doc_consultations_id');
    var company_id = $(this).attr('data-company_id');
    var fee_type = $(this).attr('data-fee_type');
    insert_update_doctor_conultation_fee(feeAmt, discount_type, discount_type_amount, doctCode, doc_consultations_id, company_id, fee_type);
})
function insert_update_doctor_conultation_fee(feeAmt, discount_type, discount_type_amount, doctCode, doc_consultations_id, company_id, fee_type)
{
    $.ajax({
        url: '../insert_update_doctor_conultation_fee',
        method: 'get',
        data: { feeAmt: feeAmt, doctCode: doctCode, doc_consultations_id: doc_consultations_id, company_id:company_id,fee_type:fee_type,discount_type:discount_type, discount_type_amount:discount_type_amount },
        success: function(return_response) {
            get_success_alert_msg('Doctor Charge Update Successfully.');
        }
    });
    return false;
}

function global_function_for_admin_module_get_data(request_id, post_url, response_class) {
    let token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'get',
        data: { _token: token, request_id: request_id },
        success: function(return_response) {
            $('.' + response_class).html(return_response);
        }
    });
    return false;
}
