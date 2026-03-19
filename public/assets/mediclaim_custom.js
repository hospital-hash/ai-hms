///////////////////////////////////////////////////////////////
//////////  script for package master   //////////////////////
//////////////////////////////////////////////////////////////

$(document).on('change', '.group_code', function() {
    let request_id = $(this).val();
    let get_url = '../get_package_head_by_group_id';
    let response_class = 'package_head_id';
    get_global_get_function_for_mediclaim_by_request_id(request_id, get_url, response_class);

});
$(document).on('change', '.package_head_id', function() {
    let request_id = $(this).val();
    let get_url = '../get_package_by_package_head_id';
    let response_class = 'package_id';
    get_global_get_function_for_mediclaim_by_request_id(request_id, get_url, response_class);

});

$(document).on('change', '.group_code_for_package', function() {
    let request_id = $(this).val();
    let get_url = '../get_package_by_group_id';
    let response_class = 'package_id';
    get_global_get_function_for_mediclaim_by_request_id(request_id, get_url, response_class);

});
$(document).on('change', '.service_head_id', function() {
    let group_code = $('.group_code').val();
    let package_head_id = $('.package_head_id').val();
    let package_id = $('.package_id').val();
    let service_head_id = $(this).val();
    let request_data = {
        group_code: group_code,
        package_head_id: package_head_id,
        package_id: package_id,
        service_head_id: service_head_id,
    };
    let get_url = '../get_soc_service_master_by_service_head_id';
    let response_class = 'return_response';
    get_global_get_function_for_mediclaim_by_request_data(request_data, get_url, response_class);
    let service_url = '../get_package_service_by_response_data';
    let package_services_response = 'package_services';
    get_package_service_by_response_data(request_data, service_url, package_services_response);
});

function get_package_service_by_response_data(request_data, service_url, package_services_response) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: service_url,
        method: 'get',
        data: request_data,
        success: function(return_response) {
            console.log(return_response);
            $('.' + package_services_response).html(return_response);
        }
    });
    return false;
}
$('#store_procedure').on('submit', function(event) {
    console.log($(this).serialize());
    event.preventDefault();
    $.ajax({
        url: '../store_procedure_in_package',
        method: 'get',
        data: $(this).serialize(),
        success: function(return_response_data) {
            alert(return_response_data);
            $('.services_for_packages').load(' .services_for_packages');
            $('.package_service_table').load(' .package_service_table');
            let group_code = $('.group_code').val();
            let package_head_id = $('.package_head_id').val();
            let package_id = $('.package_id').val();
            let service_head_id = $('.service_head_id').val();
            let request_data = {
                group_code: group_code,
                package_head_id: package_head_id,
                package_id: package_id,
                service_head_id: service_head_id,
            };
            let get_url = '../get_soc_service_master_by_service_head_id';
            let response_class = 'return_response';
            get_global_get_function_for_mediclaim_by_request_data(request_data, get_url, response_class);
            let service_url = '../get_package_service_by_response_data';
            let package_services_response = 'package_services';
            get_package_service_by_response_data(request_data, service_url, package_services_response);
        }
    });
    return false;

});
////////////    script for soc charge   //////////
$(document).on('keyup','.tpa_billing_head_package_ward_price',function(){
    var tpa_id = $(this).attr('data-tpa_id');
    var billing_head_id = $(this).attr('data-billing_head_id');
    var package_id = $(this).attr('data-package_id');
    var ward_master_id = $(this).attr('data-ward_master_id');
    var url = $(this).attr('data-url');
    var package_charge = $(this).val();
    $.ajax({
        url: url,
        type: "get",
        data: {
            billing_head_id: billing_head_id,
            tpa_id:tpa_id,
            package_id: package_id,
            ward_master_id: ward_master_id,
            package_charge: package_charge,
        },
        cache: false,
        success: function(response) {
            // console.log(response);
            get_success_alert_msg(response);
        }
    });
})
$('#remove_service_from_package').on('submit', function(event) {
    event.preventDefault();
    $.ajax({
        url: '../remove_service_from_package',
        method: 'get',
        data: $(this).serialize(),
        success: function(return_response_data) {
            alert(return_response_data);
            $('.services_for_packages').load(' .services_for_packages');
            $('.package_service_table').load(' .package_service_table');
            let group_code = $('.group_code').val();
            let package_head_id = $('.package_head_id').val();
            let package_id = $('.package_id').val();
            let service_head_id = $('.service_head_id').val();
            let request_data = {
                group_code: group_code,
                package_head_id: package_head_id,
                package_id: package_id,
                service_head_id: service_head_id,
            };
            let get_url = '../get_soc_service_master_by_service_head_id';
            let response_class = 'return_response';
            get_global_get_function_for_mediclaim_by_request_data(request_data, get_url, response_class);
            let service_url = '../get_package_service_by_response_data';
            let package_services_response = 'package_services';
            get_package_service_by_response_data(request_data, service_url, package_services_response);
        }
    });
    return false;

});
//////////////////////////////////////////////////////
$(document).on('change', '.item_type_id', function() {
    let group_code = $('.group_code').val();
    let package_head_id = $('.package_head_id').val();
    let package_id = $('.package_id').val();
    let item_type_id = $(this).val();
    let request_data = {
        group_code: group_code,
        package_head_id: package_head_id,
        package_id: package_id,
        item_type_id: item_type_id,
    };
    let get_url = '../get_pharmacy_item_by_item_type_id';
    let response_class = 'return_response';
    get_global_get_function_for_mediclaim_by_request_data(request_data, get_url, response_class);
    let service_url = '../get_pharmacy_service_by_response_data';
    let package_services_response = 'package_services';
    get_pharmacy_service_by_response_data(request_data, service_url, package_services_response);
});

function get_pharmacy_service_by_response_data(request_data, service_url, package_services_response) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: service_url,
        method: 'get',
        data: request_data,
        success: function(return_response) {
            console.log(return_response);
            $('.' + package_services_response).html(return_response);
        }
    });
    return false;
}
$('#store_pharmacy_package').on('submit', function(event) {
    event.preventDefault();
    $.ajax({
        url: '../store_pharmacy_in_package',
        method: 'get',
        data: $(this).serialize(),
        success: function(return_response_data) {
            alert(return_response_data);
            $('.services_for_packages').load(' .services_for_packages');
            $('.package_service_table').load(' .package_service_table');
            let group_code = $('.group_code').val();
            let package_head_id = $('.package_head_id').val();
            let package_id = $('.package_id').val();
            let item_type_id = $('.item_type_id').val();
            let request_data = {
                group_code: group_code,
                package_head_id: package_head_id,
                package_id: package_id,
                item_type_id: item_type_id,
            };
            let get_url = '../get_pharmacy_item_by_item_type_id';
            let response_class = 'return_response';
            get_global_get_function_for_mediclaim_by_request_data(request_data, get_url, response_class);
            let service_url = '../get_pharmacy_service_by_response_data';
            let package_services_response = 'package_services';
            get_pharmacy_service_by_response_data(request_data, service_url, package_services_response);
        }
    });
    return false;
});
$('#remove_pharmacy_item_from_package').on('submit', function(event) {
    event.preventDefault();
    $.ajax({
        url: '../remove_pharmacy_item_from_package',
        method: 'get',
        data: $(this).serialize(),
        success: function(return_response_data) {
            alert(return_response_data);
            $('.services_for_packages').load(' .services_for_packages');
            $('.package_service_table').load(' .package_service_table');
            let group_code = $('.group_code').val();
            let package_head_id = $('.package_head_id').val();
            let package_id = $('.package_id').val();
            let item_type_id = $('.item_type_id').val();
            let request_data = {
                group_code: group_code,
                package_head_id: package_head_id,
                package_id: package_id,
                item_type_id: item_type_id,
            };
            let get_url = '../get_pharmacy_item_by_item_type_id';
            let response_class = 'return_response';
            get_global_get_function_for_mediclaim_by_request_data(request_data, get_url, response_class);
            let service_url = '../get_pharmacy_service_by_response_data';
            let package_services_response = 'package_services';
            get_pharmacy_service_by_response_data(request_data, service_url, package_services_response);
        }
    });
    return false;

});
////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////     query for tpa tracker   ////////////////////////////////////////////
$(document).on('keyup', '.approve_amt', function(){
    const estimate_amt = $('.estimate_amt').val();
    const approve_amt = $(this).val();
    if(parseInt(approve_amt) >  parseInt(estimate_amt))
    {
        get_danger_alert_msg('Invlaid Approved Amount');
        $(this).val('');
    }
    
})
// $('#tpa_ipd_patient_pharmacy_medicine').hide();
$(document).on('click', '#hospital_service', function(){
    $('#tpa_ipd_patient_hospital_services').show();
    $('#tpa_ipd_patient_pharmacy_medicine').hide();
});
$(document).on('click', '#pharmacy_service', function(){
    $('#tpa_ipd_patient_hospital_services').hide();
    $('#tpa_ipd_patient_pharmacy_medicine').show();
});
$(document).on('keyup', '.check_tpa_patient',function(){
    const ipid = $(this).val();
    const data = {
        'ipid':ipid,
    }
    const url = $(this).attr('data-tpa_url');
    const tpa_type = $(this).attr('data-tpa_type');
    $.ajax({
        url: url,
        method: 'get',
        data: { ipid: ipid },
        success: function(return_response) {
            var encode_response = jQuery.parseJSON(return_response);
            console.log(encode_response);
            $('.tracker_no').val(encode_response.data.tracker_no);
            if(tpa_type=='tpa_tracker')
            {
                if(encode_response.data.final_submit=='final_submit')
                {
                    get_success_alert_msg('This Patient Record Final Submited. You Can Not Update Again.');
                }
                
                
                $('#caseId').val(encode_response.data.caseId);
                $('#claimId').val(encode_response.data.claimId);
                $('#estimate_amt').val(encode_response.data.estimate_amount);
                $('.estimate_date').val(encode_response.data.estimate_date);
                $('#estimate_time').val(encode_response.data.estimate_time);
                $('#approve_amt').val(encode_response.data.approved_amount);
                $('.approve_date').val(encode_response.data.approved_date);
                $('#approve_time').val(encode_response.data.approved_time);
                $('#status').val(encode_response.data.status);
                $('#remarks').val(encode_response.data.remarks);
            }
            else if(tpa_type=='final_submit')
            {
                $('.return_response_msg').html(encode_response.msg);
                if(encode_response.status==200)
                {
                    const ipd_conslt_url = '/get_ipid_patient_on_key_up';
                    get_ipid_patient_on_key_up(ipd_conslt_url,data);
                    $('.ipd_hospital_services').html(encode_response.ipd_service_output);
                    $('.ipd_tpa_services').html(encode_response.tpa_service_output);
                    $('.ipd_pharmacy_medicine').html(encode_response.ipd_medicine_output);
                    $('.tpa_pharmacy_medicine').html(encode_response.tpa_pharmacy_output);
                }
                else
                {
                    $('.ipd_hospital_services').html('');
                    $('.ipd_pharmacy_medicine').html('');
                }
            }     
        }
    });
})
$(document).on('submit','#store_ipd_service_in_tpa_tracker_cart',function(event){
    event.preventDefault();
    const url = $(this).attr('action');
    const ipid = $('.check_tpa_patient').val();
    const data = $(this).serialize();
    $.ajax({
        url: url,
        method: 'post',
        data: data,
        ipd_data: { ipid: ipid },
        success: function(return_response) {
            console.log(return_response);
            var encode_response = jQuery.parseJSON(return_response);
            get_success_alert_msg(encode_response.msg)
            $('.check_tpa_patient').focus();
        }
    });
    return false;
})
$(document).on('submit','#delete_ipd_service_in_tpa_tracker_cart',function(event){
    event.preventDefault();
    const url = $(this).attr('action');
    const data = $(this).serialize();
    $.ajax({
        url: url,
        method: 'get',
        data: data,
        success: function(return_response) {
            var encode_response = jQuery.parseJSON(return_response);
            get_success_alert_msg(encode_response.msg)
            $('.check_tpa_patient').focus();
        }
    });
    return false;
})
$(document).on('submit','#store_ipd_pharmacy_in_tpa_tracker_cart',function(event){
    event.preventDefault();
    const url = $(this).attr('action');
    const data = $(this).serialize();
    $.ajax({
        url: url,
        method: 'post',
        data: data,
        success: function(return_response) {
            var encode_response = jQuery.parseJSON(return_response);
            get_success_alert_msg(encode_response.msg)
            $('.check_tpa_patient').focus();
        }
    });
    return false;
})
$(document).on('submit','#delete_ipd_pharmacy_in_tpa_tracker_cart',function(event){
    event.preventDefault();
    const url = $(this).attr('action');
    const data = $(this).serialize();
    $.ajax({
        url: url,
        method: 'get',
        data: data,
        success: function(return_response) {
            var encode_response = jQuery.parseJSON(return_response);
            get_success_alert_msg(encode_response.msg)
            $('.check_tpa_patient').focus();
        }
    });
    return false;
})

//////////  script for transaction >> payment receive  //////////
$('.payment_receive').hide();
$('.payment_bifurcation').hide();
$('.opd_payment_receive').hide();
$(document).on('click','#payment_receive', function(){
    if ($(this).prop("checked") == true) {
        $('.payment_receive').show();
        $('.payment_bifurcation').hide();
        $('.opd_payment_receive').hide();
    }
})
$(document).on('click','#payment_bifurcation', function(){
    if ($(this).prop("checked") == true) {
        $('.payment_receive').hide();
        $('.payment_bifurcation').show();
        $('.opd_payment_receive').hide();
    }
})
$(document).on('click','#opd_payment_receive', function(){
    if ($(this).prop("checked") == true) {
        $('.payment_receive').hide();
        $('.payment_bifurcation').hide();
        $('.opd_payment_receive').show();
    }
})

$(document).on('keyup', '.payment_receive_ipid',function(){
    const ipid = $(this).val();
    const data = {
        'ipid':ipid,
    }
    const url = $(this).attr('data-tpa_url');
    const tpa_type = $(this).attr('data-tpa_type');
    $.ajax({
        url: url,
        method: 'get',
        data: { ipid: ipid,tpa_type:tpa_type },
        success: function(return_response) {
            var encode_response = jQuery.parseJSON(return_response);
            $('.return_response_msg').html(encode_response.msg);
            if(encode_response.status==200)
            {
                const ipd_conslt_url = '/get_ipid_patient_on_key_up';
                const ipd_conult_data = get_ipid_patient_on_key_up(ipd_conslt_url,data);
                console.log(ipd_conult_data);
                $('.claim_amount').val(encode_response.data.estimate_amount);
                $('#approve_amount').val(encode_response.data.approved_amount);
                // $('#deducation_amount').val(encode_response.data.approved_amount);
            }
            else
            {
                $('.claim_amount').val('');
                $('#approve_amount').val('');
                $('#deducation_amount').val('');
            }
        }
    });
})
$(document).on('keyup', '.payment_bifurcation_ipid',function(){
    const ipid = $(this).val();
    const data = {
        'ipid':ipid,
    }
    const url = $(this).attr('data-tpa_url');
    const tpa_type = $(this).attr('data-tpa_type');
    $.ajax({
        url: url,
        method: 'get',
        data: { ipid: ipid,tpa_type:tpa_type },
        success: function(return_response) {
            console.log(return_response);
            var encode_response = jQuery.parseJSON(return_response);
            $('.return_response_msg').html(encode_response.msg);
            if(encode_response.status==200)
            {
                const ipd_conslt_url = '/get_ipid_patient_on_key_up';
                const ipd_conult_data = get_ipid_patient_on_key_up(ipd_conslt_url,data);
                // ipd transaction 
                const hospital_charge = encode_response.ipd_bill_transactions.totalHospitalServiceCharge;
                const pharmacy_charge = encode_response.ipd_bill_transactions.totalPharmacyCharge;
                const net_ipd_charge = parseInt(hospital_charge) - parseInt(pharmacy_charge);
                const ipd_paid_amount = encode_response.ipd_bill_transactions.totalPaidAmount;
                const ipd_refund_amount = encode_response.ipd_bill_transactions.totalRefundAmount;
                const ipd_paid_amount_after_refund = ipd_paid_amount - ipd_refund_amount;
                const company_paid_amount = encode_response.data.payment_amount;
                const total_bifurecation_paid_amount =  parseInt(company_paid_amount) + parseInt(ipd_paid_amount_after_refund);
                const tpa_bill_amount = encode_response.data.estimate_amount;
                const bifurecation_balance_amount = tpa_bill_amount - total_bifurecation_paid_amount;
                const total_bifurecation_deducation = net_ipd_charge - company_paid_amount;

                $('.tracker_number').val(encode_response.data.tracker_no);
                $('.claim_amount').val(encode_response.data.estimate_amount);
                $('.approve_amount').val(encode_response.data.approved_amount);
                $('.company_receive').val(encode_response.data.payment_amount);
                $('.company_deducation').val(encode_response.data.deducation_amount);
                $('.company_tds_rs').val(encode_response.data.tds_amount);
                $('.bill_no').val(encode_response.data.ipd_bill_no);
                $('.total_receive').val(total_bifurecation_paid_amount);
                $('.total_bifurecation_paid').val(total_bifurecation_paid_amount);
                $('.total_bifurecation_balance').val(bifurecation_balance_amount);
                $('.total_bifurecation_deducation').val(total_bifurecation_deducation);
                $('#deducation_amount').val(encode_response.data.approved_amount);
            }
            else
            {
                $('.claim_amount').val('');
                $('#approve_amount').val('');
                $('#deducation_amount').val('');
            }
        }
    });
})
$(document).on('keyup', '.hospital_paid', function(){
    const hospital_calim = $('.totalHospitalServiceCharge').val();
    const company_receive = $('.company_receive').val();
    const hospital_paid = $(this).val();
    const pharmacy_paid = $('.pharmacy_paid').val();
    const hospital_pharmacy_paid = parseInt(hospital_paid) + parseInt(pharmacy_paid);
    if(parseInt(hospital_paid) > parseInt(hospital_calim))
    {
        get_danger_alert_msg('Invalid Hospital Charge');
        $(this).val('');
    }
    if(parseInt(hospital_pharmacy_paid) > parseInt(company_receive))
    {
        get_danger_alert_msg('Invalid Amount Charge');
        $(this).val('');
    }
});
$(document).on('keyup', '.pharmacy_paid', function(){
    const pharmacy_calim = $('.totalPharmacyCharge').val();
    const company_receive = $('.company_receive').val();
    const hospital_paid = $('.hospital_paid').val();
    const pharmacy_paid = $(this).val();
    const hospital_pharmacy_paid = parseInt(hospital_paid) + parseInt(pharmacy_paid);
    if(parseInt(pharmacy_paid) > parseInt(pharmacy_calim))
    {
        get_danger_alert_msg('Invalid Pharmacy Charge');
        $(this).val('');
    }
    if(parseInt(hospital_pharmacy_paid) > parseInt(company_receive))
    {
        get_danger_alert_msg('Invalid Amount Charge');
        $(this).val('');
    }
});
// $(document).on('keyup','.mediclaim_payment_amount', function(){
//     const claim_amount = $('.claim_amount').val();
//     const approve_amount = $('.approve_amount').val();
//     const payment_amount = $(this).val();
//     const total_paid_amount_after_refund_amount = $('.total_paid_amount_after_refund_amount').val();
//     const deduction_amount_without_tds = parseInt(claim_amount) - parseInt(total_paid_amount_after_refund_amount);
//     const mediclaim_tds_percent = $('.mediclaim_tds_percent').val('');
//     $('#payment_amount').val(payment_amount);
//     if(parseInt(claim_amount) >= parseInt(payment_amount))
//     {
//         $('.deducation_amount').val('');
//         $('.mediclaim_tds_percent').val('');
//         $('.deducation_amount').val(deduction_amount_without_tds);
//     }
//     else
//     {
//         get_danger_alert_msg('Invalid Payment Amount');
//         $(this).val(''); $('.mediclaim_tds_percent').val(''); $('.tds_rupees').val('');
//         $('.deducation_amount').val(deduction_amount_without_tds);
//     }
// })
$(document).on('keyup','.mediclaim_receive_amount', function(){
    const claim_amount = $('.claim_amount').val();
    const approve_amount = $('.approve_amount').val();
    const receive_amount = $(this).val();
    const total_paid_amount_after_refund_amount = $('.total_paid_amount_after_refund_amount').val();
    const deduction_amount_without_tds = parseInt(claim_amount) - parseInt(total_paid_amount_after_refund_amount) - parseInt(receive_amount);
    $('.deducation_amount').val(deduction_amount_without_tds);
    $('.net_payment_amount').val(receive_amount);
    // if(parseInt(deduction_amount_without_tds) >= parseInt(receive_amount))
    // {
    //     $('.deducation_amount').val(deduction_amount_without_tds);
    //     $('.net_payment_amount').val(receive_amount);
    // }
    // else
    // {
    //     get_danger_alert_msg('Invalid Payment Amount');
    //     $('.deducation_amount').val('');
    //     $('.net_payment_amount').val('');
    //     $(this).val();
    // }
})
// calculate payment receive tds
$(document).on('keyup','.mediclaim_tds_percent', function(){
    const mediclaim_tds_percent = $(this).val();
    const claim_amount = $('.claim_amount').val();
    const approve_amount = $('.approve_amount').val();
    const receive_amount = $('.mediclaim_receive_amount').val();
    const net_payment_amount = parseInt(claim_amount) - parseInt(receive_amount);
    const total_paid_amount_after_refund_amount = $('.total_paid_amount_after_refund_amount').val();
    const deduction_amount_without_tds = parseInt(claim_amount) - parseInt(total_paid_amount_after_refund_amount);

    $('.tds_percent').val(mediclaim_tds_percent);
    if(claim_amount>0)
    {
        const tds_amount = (receive_amount * mediclaim_tds_percent)/100;
        const deducation_amount = receive_amount - tds_amount;
        if(parseInt(tds_amount)>parseInt(receive_amount))
        {
            get_danger_alert_msg('Invalid TDS Percentage');
            $('.mediclaim_tds_rupees').val(0);
            $(this).val(0);
            $('.net_payment_amount').val(deduction_amount_without_tds);
        }
        else
        {
            $('.mediclaim_tds_rupees').val(parseInt(tds_amount));
            $('.net_payment_amount').val(parseInt(deducation_amount));
        }
    }
})
$(document).on('keyup','.mediclaim_tds_rupees',function(){
    const mediclaim_tds_percent = $(this).val();
    const claim_amount = $('.claim_amount').val();
    const approve_amount = $('.approve_amount').val();
    const receive_amount = $('.mediclaim_receive_amount').val();
    const net_payment_amount = parseInt(claim_amount) - parseInt(receive_amount);
    const total_paid_amount_after_refund_amount = $('.total_paid_amount_after_refund_amount').val();
    const deduction_amount_without_tds = parseInt(claim_amount) - parseInt(total_paid_amount_after_refund_amount);

    if(claim_amount>0)
    {
        const tds_amount = $(this).val();
        const deducation_amount = receive_amount - tds_amount;
        const mediclaim_tds_percent = (tds_amount/receive_amount)*100;
        if(parseInt(tds_amount)>=parseInt(receive_amount))
        {
            $('.tds_percent').val(0);
            $('.mediclaim_tds_percent').val(0);
            $(this).val('');
            $('.net_payment_amount').val(receive_amount);
            get_danger_alert_msg('Invalid TDS Percentage');
        }
        else
        {
            $('.tds_percent').val(mediclaim_tds_percent);
            $('.mediclaim_tds_percent').val(mediclaim_tds_percent.toFixed(2));
            $('.net_payment_amount').val(deducation_amount);
        }
    }
})


function get_global_get_function_for_mediclaim_by_request_id(request_id, get_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: get_url,
        method: 'get',
        data: { _token: token, request_id: request_id },
        success: function(return_response) {
            console.log(return_response);
            $('.' + response_class).html(return_response);
        }
    });
    return false;
}

function get_global_get_function_for_mediclaim_by_request_data(request_data, get_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: get_url,
        method: 'get',
        data: request_data,
        success: function(return_response) {
            console.log(return_response);
            $('.' + response_class).html(return_response);
        }
    });
    return false;
}