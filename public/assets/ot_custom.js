/////////// script for ot charge master //////////
$(document).on('change', '#ward_id', function() {
    remove_ot_session_data_from_cart_by_session_id();
});
// $(document).on('change', '#service_head_id', function() {
//     remove_ot_session_data_from_cart_by_session_id();
// });
$(document).on('change', '#service_head_id', function() {
    remove_ot_session_data_from_cart_by_session_id();
    var service_head_id = $(this).val();
    var url = $(this).attr('data-url')

    $.ajax({
        url: '../../get_soc_service_master_by_service_head_id',
        // url:url,
        method: 'get',
        data: {service_head_id:service_head_id},
        success: function(return_response) {
            $('.service_master_id').html(return_response);
        }
    });
});
let hospital_ward_id = $('#ward_id').val();
if (hospital_ward_id == '') {
    remove_ot_session_data_from_cart_by_session_id();
}

function remove_ot_session_data_from_cart_by_session_id() {
    $.ajax({
        url: '../remove_ot_session_data_from_cart_by_session_id',
        method: 'get',
        success: function(return_response) {
            
            $('.return_response').load(' .return_response');
        }
    });
}

$(document).on('change', '.service_master_id', function() {
    let company_id = $('#company_id').val();
    let ward_id = $('#ward_id').val();
    let service_head_id = $('#service_head_id').val();
    let service_id = $(this).val();
    if (ward_id == '') {
        alert('Please Select ward');
    } else {
        let request_data = {
            company_id: company_id,
            ward_id: ward_id,
            service_head_id: service_head_id,
            service_id: service_id,
        };
        $.ajax({
            url: '../../../get_service_charge_by_company_ward_service_head_service_code_id',
            method: 'get',
            data: request_data,
            success: function(return_response) {
                var return_response_decode = jQuery.parseJSON(return_response);
                
                $('.soc_service_charge').html(return_response_decode.soc_charge);
                $('.output_data').html(return_response_decode.output);
            }
        });
    }
});
$(document).on('click', '#add_ot_services', function() {
        let company_id = $('#company_id').val();
        let ward_id = $('#ward_id').val();
        let service_head_id = $('#service_head_id').val();
        let service_id = $('.service_master_id').val();
        let ot_service_head_code = $('#service_head_code').val();
        let ot_service_code = $('#service_code').val();
        let ot_service_charge_type = $('#service_charge_type').val();
        let ot_service_charge_type_amount = $('#service_charge_type_amount').val();
        if (ward_id == '' || ot_service_head_code == '' || ot_service_code == '' || ot_service_charge_type == '' || ot_service_charge_type_amount == '') {
            alert('All filed are required');
        } else {
            let request_data = {
                company_id: company_id,
                ward_id: ward_id,
                service_head_id: service_head_id,
                service_id: service_id,
                ot_service_head_code: ot_service_head_code,
                ot_service_code: ot_service_code,
                ot_service_charge_type: ot_service_charge_type,
                ot_service_charge_type_amount: ot_service_charge_type_amount,
            };

            $.ajax({
                url: '../store_ot_charge_in_session_cart',
                method: 'get',
                data: request_data,
                success: function(return_response) {
                    
                    if(return_response=='Service already inserted' || return_response=='Amount is completed')
                    {
                        get_warning_alert_msg(return_response);
                    }
                    else
                    {
                        get_success_alert_msg(return_response);
                    }
                    $('.return_response').load(' .return_response');
                    $('#service_code').val('');
                    $('#service_charge_type_amount').val('');
                }
            });
        }
    })

$(document).on('click','.remove_ot_charge_master_item', function(){
    var cartid = $(this).attr('data-id');
    var url = $(this).attr('data-url');
    $('#ot_charge_master_row').hide();
    $.ajax({
        url: url,
        method: 'get',
        data: {cartid},
        success: function(return_response) {
            
            get_success_alert_msg(return_response);
        }
    });
})
$(document).on('click','.remove_ot_charge_session_item', function(){
    var cartid = $(this).attr('data-id');
    var url = $(this).attr('data-url');
    $('#ot_charge_master_row').hide();
    $.ajax({
        url: url,
        method: 'get',
        data: {cartid},
        success: function(return_response) {
            console.log(return_response);
            $('.return_response').load(' .return_response');
            get_success_alert_msg(return_response);
        }
    });
})
    //////////  script for request ot booking   //////////
$(document).on('keyup', '.ipid_opid', function() {
    if ($('#patient_type').val() == '') {
        alert('please select patient Type');
    } else {
        let patient_type = $('#patient_type').val();
        let opid_ipid = $(this).val();
        $.ajax({
            url: '../../get_opid_ipid_patient_detail_by_patient_type',
            method: 'get',
            data: {
                patient_type: patient_type,
                opid_ipid: opid_ipid
            },
            success: function(return_response) {
                var return_response_decode = jQuery.parseJSON(return_response);
                if(return_response_decode.packageStatus==0)
                {
                    get_danger_alert_msg("Invalid Ipid Package Already Booked.")
                }
                else
                {
                    $('.doa').val(return_response_decode.doa);
                    $('.patient_name').val(return_response_decode.patient_name);
                    $('.age').val(return_response_decode.age);
                    $('.company_name').val(return_response_decode.company_name);
                    $('.doctor_name').val(return_response_decode.doctor_name);
                    $('.department_unit').val(return_response_decode.department_name);
                    $('.ward_bed').val(return_response_decode.ward_name + '/ ' + return_response_decode.bed_name);
                    $('.address').val(return_response_decode.patient_address);
                    $('.uhid').val(return_response_decode.uhid);
                }
                
            }
        });
    }
});
$(document).on('change','#ot_type_id', function(){
    var ot_type_id = $(this).val();
    if(ot_type_id==4 || ot_type_id==7 || ot_type_id==8)
    {
        $('#labour_room').show();
    }
    else
    {
        $('#labour_room').hide();
    }
})
$(document).on('click','#add_labour_room', function(){
    let baby_weight = $('#baby_weight').val();
    let birth_date = $('.birth_date').val();
    let birth_time = $('#birth_time').val();
    let baby_gender = $('#baby_gender').val();
    let delivery_type = $('#delivery_type').val();
    let birth_type = $('#birth_type').val();
    let send_url = $(this).attr('data-url');
    if(baby_weight=='' || birth_date=='' || birth_time =='' || baby_gender=='' || delivery_type=='' || birth_type=='')
    {
        if(birth_type=='')
        {
            get_warning_alert_msg("Baby Weight field are required");
        }
        if(delivery_type=='')
        {
            get_warning_alert_msg("Baby Weight field are required");
        }
        if(baby_gender=='')
        {
            get_warning_alert_msg("Baby Weight field are required");
        }
        if(birth_time=='')
        {
            get_warning_alert_msg("Baby Weight field are required");
        }
        if(birth_date=='')
        {
            get_warning_alert_msg("Baby Weight field are required");
        }        
        if(baby_weight=='')
        {
            get_warning_alert_msg("Baby Weight field are required");
        }
    } 
    else
    {
        {
            $.ajax({
                url: send_url,
                type: "get",
                data: {
                    baby_weight: baby_weight,
                    birth_date: birth_date,
                    birth_time: birth_time,
                    baby_gender: baby_gender,
                    delivery_type: delivery_type,
                    birth_type: birth_type,
                },
                cache: false,
                success: function(return_response) {
                    get_success_alert_msg(return_response);
                    $('#baby_weight').val('');
                    $('#birth_date').val('');
                    $('#birth_time').val('');
                    $('#baby_gender').val('');
                    $('#delivery_type').val('');
                    $('#birth_type').val('');
                    $('.demo_ot_types').load(' .demo_ot_types');
                }
            });
        } 
    }
});
$(document).on('click','.deleteDemoOtType', function(){
    var demo_id = $(this).attr('data-id');
    var send_url = $(this).attr('data-url');
    $.ajax({
        url: send_url,
        type: "get",
        data: {
            demo_id: demo_id,
        },
        cache: false,
        success: function(return_response) {
            get_success_alert_msg(return_response);
            $('.demo_ot_types').load(' .demo_ot_types');
        }
    });
})
$(document).on('click','#add_surgery', function(){
    let service_head_id = $('#service_head_id').val();
    let service_master_id = $('#service_master_id').val();
    let surgon_doctor_code = $('#surgon_doctor_code').val();
    let send_url = $(this).attr('data-url');
    if(service_head_id=='' || service_master_id=='' || surgon_doctor_code =='')
    {
       
        if(surgon_doctor_code=='')
        {
            get_warning_alert_msg("Surgeon Name field are required");
        }
        if(service_master_id=='')
        {
            get_warning_alert_msg("Surgery field are required");
        }
        if(service_head_id=='')
        {
            get_warning_alert_msg("Surgery Type field are required");
        }
    } 
    else
    {
        {
            $.ajax({
                url: send_url,
                type: "get",
                data: {
                    service_head_id: service_head_id,
                    service_master_id: service_master_id,
                    surgon_doctor_code: surgon_doctor_code,
                },
                cache: false,
                success: function(return_response) {
                    get_success_alert_msg(return_response);
                    $('#service_head_id').val('');
                    $('#service_master_id').val('');
                    $('#surgon_doctor_code').val('');
                    $('.demo_ot_surgery').load(' .demo_ot_surgery');
                }
            });
        } 
    }
});

//         let order_id = $(this).attr('data-order_id');
//         let service_order_id = $(this).attr('data-service_order_id');
//         let request_id = $(this).attr('data-request_id');
//         let reporting_id = $(this).attr('data-reporting_id');
//         let page_url = '/diagnostics/reports/print-authorized-report/' + order_id + '/' + service_order_id + '/' + request_id + '/' + reporting_id;
//         global_print_function_for_ot_open_in_new_widow(page_url);
//     })
////////////////////////////////////////////////////////////////
/////////////    global function for ot   //////////////
///////////////////////////////////////////////////////////////
$(document).on('click','.bifercation_info', function(){
    let company_name = $(this).attr('data-company');
    let ward_name = $(this).attr('data-ward');
    let service_head = $(this).attr('data-service_head');
    let service_master = $(this).attr('data-service_master');
    let soc_charge = $(this).attr('data-soc_charge');
    let treatingDoctor = $(this).attr('data-treatingDoctor');
    let primarySurgeon = $(this).attr('data-primarySurgeon');
    let tableData = $(this).attr('data-tableData');

    $('#tableData').html(tableData);
    $('#company_name').html(company_name);
    $('#ward').html(ward_name);
    $('#ward').html(ward_name);
    $('#service_head').html(service_head);
    $('#service_name').html(service_master);
    $('#soc_charge').html(soc_charge);
    $('#treatingDoctor').html(treatingDoctor);
    $('#primarySurgeon').html(primarySurgeon);
})
$(document).on('change','#anesthesia',function(){
    const post_url = $(this).attr('data-url');
    const anesthesia = $(this).val();
    const send_type = $(this).attr('data-send_type');
    const response_class = 'anesthesia_data';
    const post_data = {
        anesthesia:anesthesia,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please select Anesthesia");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','.anesthesia_remove',function(){
    const post_url = $(this).attr('data-url');
    const remove_key = $(this).attr('data-remove_key');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'anesthesia_data';
    const post_data = {
        remove_key:remove_key,
        send_type:send_type
    };
    
    if(remove_key==null)
    {
        get_warning_alert_msg("Invalid Item");
    }
    else
    {
        // global_post_ot_function_for_get_response(post_data, post_url, response_class);
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('change','#anesthesist_doctor_code',function(){
    const post_url = $(this).attr('data-url');
    const anesthesist_doctor_code = $(this).val();
    const send_type = $(this).attr('data-send_type');
    const response_class = 'anesthesist_doctor_code_data';
    const post_data = {
        anesthesist_doctor_code:anesthesist_doctor_code,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select Anesthesist Doctor");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','#anesthesist_doctor_code',function(){
    $('.anesthesist_doctor_data').hide();
    const post_url = $(this).attr('data-url');
    const anesthesist_doctor_code = $(this).attr('data-member_code');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'anesthesist_doctor_code_data';
    const post_data = {
        anesthesist_doctor_code:anesthesist_doctor_code,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select Anesthesist Doctor");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','.anesthesia_doctor_code_remove',function(){
    const post_url = $(this).attr('data-url');
    const remove_key = $(this).attr('data-remove_key');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'anesthesist_doctor_code_data';
    const post_data = {
        remove_key:remove_key,
        send_type:send_type
    };
    
    if(remove_key==null)
    {
        get_warning_alert_msg("Invalid Item");
    }
    else
    {
        // global_post_ot_function_for_get_response(post_data, post_url, response_class);
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on("keyup", ".get_ot_equipment_by_name", function() {
    $('.equipment_data').show();
    const equipment_name = $(this).val();
    get_ot_equipment_by_name(equipment_name);
});
function get_ot_equipment_by_name(equipment_name)
{
    $.ajax({
        // 
        url: '/ot/get_ot_equipment_by_name',
        type: "get",
        data: {
            equipment_name: equipment_name
        },
        cache: false,
        success: function(response) {
            console.log(response);
            $(".equipment_data").html(response);
        }
    });
}
$(document).on('change','#equipment_id',function(){
    const post_url = $(this).attr('data-url');
    const equipment_id = $(this).val();
    const send_type = $(this).attr('data-send_type');
    const response_class = 'equipment_id_data';
    const post_data = {
        equipment_id:equipment_id,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select equipment_id");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','#equipment_id',function(){
    $('.equipment_data').hide();
    const post_url = $(this).attr('data-url');
    const equipment_id = $(this).attr('data-id');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'equipment_id_data';
    const post_data = {
        equipment_id:equipment_id,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select equipment_id");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','.equipment_id_remove',function(){
    const post_url = $(this).attr('data-url');
    const remove_key = $(this).attr('data-remove_key');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'equipment_id_data';
    const post_data = {
        remove_key:remove_key,
        send_type:send_type
    };
    
    if(remove_key==null)
    {
        get_warning_alert_msg("Invalid Item");
    }
    else
    {
        // global_post_ot_function_for_get_response(post_data, post_url, response_class);
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('change','#asistant_surgeon_doctor_code',function(){
    const post_url = $(this).attr('data-url');
    const asistant_surgeon_doctor_code = $(this).val();
    const send_type = $(this).attr('data-send_type');
    const response_class = 'asistant_surgeon_doctor_data';
    const post_data = {
        asistant_surgeon_doctor_code:asistant_surgeon_doctor_code,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select Asistant Surgeon");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','#asistant_surgeon_doctor_code',function(){
    $('.asistant_doctor_data').hide();
    const post_url = $(this).attr('data-url');
    const asistant_surgeon_doctor_code = $(this).attr('data-member_code');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'asistant_surgeon_doctor_data';
    const post_data = {
        asistant_surgeon_doctor_code:asistant_surgeon_doctor_code,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select Asistant Surgeon");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','.asistant_surgeon_doctor_code_remove',function(){
    const post_url = $(this).attr('data-url');
    const remove_key = $(this).attr('data-remove_key');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'asistant_surgeon_doctor_data';
    const post_data = {
        remove_key:remove_key,
        send_type:send_type
    };
    
    if(remove_key==null)
    {
        get_warning_alert_msg("Invalid Item");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('change','#surub_nurse_user_id',function(){
    const post_url = $(this).attr('data-url');
    const surub_nurse_user_id = $(this).val();
    const send_type = $(this).attr('data-send_type');
    const response_class = 'surub_nurse_user_id_data';
    const post_data = {
        surub_nurse_user_id:surub_nurse_user_id,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select Asistant Surgeon");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','#surub_nurse_user_id',function(){
    $('.scrubNurse_data').hide();
    const post_url = $(this).attr('data-url');
    const surub_nurse_user_id = $(this).attr('data-id');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'surub_nurse_user_id_data';
    const post_data = {
        surub_nurse_user_id:surub_nurse_user_id,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select Asistant Surgeon");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','.surub_nurse_user_id_remove',function(){
    const post_url = $(this).attr('data-url');
    const remove_key = $(this).attr('data-remove_key');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'surub_nurse_user_id_data';
    const post_data = {
        remove_key:remove_key,
        send_type:send_type
    };
    
    if(remove_key==null)
    {
        get_warning_alert_msg("Invalid Item");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('change','#circulatory_user_id',function(){
    const post_url = $(this).attr('data-url');
    const circulatory_user_id = $(this).val();
    const send_type = $(this).attr('data-send_type');
    const response_class = 'circulatory_user_id_data';
    const post_data = {
        circulatory_user_id:circulatory_user_id,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select Circulatory User");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','#circulatory_user_id',function(){
    $('.circulatory_data').hide();
    const post_url = $(this).attr('data-url');
    const circulatory_user_id = $(this).attr('data-id');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'circulatory_user_id_data';
    const post_data = {
        circulatory_user_id:circulatory_user_id,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select Circulatory User");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','.circulatory_user_id_remove',function(){
    const post_url = $(this).attr('data-url');
    const remove_key = $(this).attr('data-remove_key');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'circulatory_user_id_data';
    const post_data = {
        remove_key:remove_key,
        send_type:send_type
    };
    
    if(remove_key==null)
    {
        get_warning_alert_msg("Invalid Item");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('change','#technical_user_id',function(){
    const post_url = $(this).attr('data-url');
    const technical_user_id = $(this).val();
    const send_type = $(this).attr('data-send_type');
    const response_class = 'technical_user_id_data';
    const post_data = {
        technical_user_id:technical_user_id,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select technical User");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','#technical_user_id',function(){
    $('.ottechnician_data').hide();
    const post_url = $(this).attr('data-url');
    const technical_user_id = $(this).attr('data-id');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'technical_user_id_data';
    const post_data = {
        technical_user_id:technical_user_id,
        send_type:send_type
    };
    
    if(anesthesia==null)
    {
        get_warning_alert_msg("Please Select technical User");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','.technical_user_id_remove',function(){
    const post_url = $(this).attr('data-url');
    const remove_key = $(this).attr('data-remove_key');
    const send_type = $(this).attr('data-send_type');
    const response_class = 'technical_user_id_data';
    const post_data = {
        remove_key:remove_key,
        send_type:send_type
    };
    
    if(remove_key==null)
    {
        get_warning_alert_msg("Invalid Item");
    }
    else
    {
        global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class)
    }
})
$(document).on('click','#update_ot_booking', function(){
    
    let req_time_stamps = $('#req_time_stamps').val();
    let ot_req_id = $('#ot_req_id').val();
    let date_of_operation = $('#date_of_operation').val();
    let ot_type = $('#ot_type').val();
    let ot_grade = $('#ot_grade').val();
    let send_url = $(this).attr('data-url');
    alert('hello');
    if(req_time_stamps=='' || ot_req_id=='')
    {
        if(surgon_doctor_code=='')
        {
            get_warning_alert_msg("No Item Selected");
        }
    } 
    else
    {
        {
            $.ajax({
                // url: send_url,
                type: "get",
                data: {
                    // date_of_operation: date_of_operation,
                    // ot_type: ot_type,
                    // ot_grade: ot_grade,
                },
                cache: false,
                success: function(return_response) {
                    
                    // get_success_alert_msg(return_response);
                    // $('#service_head_id').val('');
                    // $('#service_master_id').val('');
                    // $('#surgon_doctor_code').val('');
                    // $('.demo_ot_surgery').load(' .demo_ot_surgery');
                }
            });
        } 
    }
});
$(document).on('click','#modify_charge_master_for_post_ot', function(){
    var new_date_of_operation = $('.new_date_of_operation').val();
    $('.date_of_operation').html(new_date_of_operation);
})
$(document).on('click','.cancel_request_booking_id', function(){
    const row_id = $(this).attr('data-row_id');
    const request_ipid_opid = $(this).attr('data-request_ipid_opid');
    $('#request_ipid_opid').val(request_ipid_opid);
    $('#request_row_id').val(row_id);
})
function global_print_function_for_ot_open_in_new_widow(page_url) {
    window.open(page_url, 'mywindow', 'location=0,status=0,scrollbars=0,width=1000,height=600');
}
/////////////// global post function for mrd response data ///////////////
function global_post_ot_function_for_request_id(request_id, post_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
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
/////////////// global post function for get response ///////////////
function global_post_ot_function_for_get_response(post_data, post_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'get',
        data: post_data,
        success: function(return_response) {
            
            $('.' + response_class).html(return_response);
            // alert(return_response);
        }
    });
    // return return_response;
}
/////////////// global post function store data ///////////////
function global_post_ot_function_for_store_data_load_div(post_data, post_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'get',
        data: post_data,
        success: function(return_response) {
            var return_response_decode = jQuery.parseJSON(return_response);
            console.log(return_response_decode);
            if(return_response_decode.status==200)
            {
                get_success_alert_msg(return_response_decode.msg);
            }
            else
            {
                get_warning_alert_msg(return_response_decode.msg);
            }
            $('.' + response_class).load(' .' + response_class);
          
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
            
            alert('item remove successfully.');
            $('.' + response_class).load(' .' + response_class);
        }
    });
    return false;
}