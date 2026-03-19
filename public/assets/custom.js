$('.btn_form').hide();
$(document).on('click', '.add_btn', function(e) {
    var data = $(this).attr('data-add_data');
    $('.btn_form').show();
    $('.btn_list').hide();
    $('.previous_btn').removeClass('active');
    $('.btn_title').html(data);
    $('.btn_append').append('<li class="active"><i class="fa fa-angle-right"></i>' + data + '</li>')
});
$(document).on('click', '.list_button', function(e) {
    $('.list').show();
    $('.form').hide();
});
$('.report_header').hide();
//////////  function for allow_only_mobile_number
$(document).on('keyup','.allow_only_mobile_number', function(){
    $(this).val($(this).val().replace(/[^0-9]/g, ''));  
});
  
$(document).on('keyup','.allow_only_name_without_space', function(){
    this.value = this.value.replace(/\s/g, "");    
});
$(document).on('keyup','.remove_all_characters', function(){
    this.value = this.value.replace(/\s/g, "");    
    $(this).val($(this).val().replace(/[^0-9]/g, ''));  
});
$('.submit_form').submit(function() {
    $(this).find("button[type='submit']").prop('disabled',true);
});
$(document).on('keyup','.allow_only_number_with_two_decimal_point', function(){
    var self = $(this);
    self.val(self.val().replace(/[^0-9\.]/g, ''));
    if ((evt.which != 46 || self.val().indexOf('.') != -1) && (evt.which < 48 || evt.which > 57)) 
    {
        evt.preventDefault();
    }  
});
$(document).on('click','#bulk_upload', function(){
    $('.btn_form').hide();
    $('.btn_list').hide();
    $('.bulk_upload').show();
});

/////// select dropdown live search code start here //////////

let currentFocus = -1;
$('#service_name_demo').on('input', function() {
    const filter = $(this).val().toLowerCase();
    let isMatch = false;
    $('#dropdownList .dropdown-item').each(function() {
        if ($(this).text().toLowerCase().includes(filter)) {
            $(this).show();
            isMatch = true;
        } else {
            $(this).hide();
        }
    });
    $('#dropdownList').css('display', isMatch ? 'block' : 'none');
});
$('#service_name_demo').on('keydown', function(e) {
    const items = $('#dropdownList .dropdown-item:visible');
    if (e.key === 'ArrowDown') {
        currentFocus++;
        addActive(items);
    } else if (e.key === 'ArrowUp') {
        currentFocus--;
        addActive(items);
    } else if (e.key === 'Enter') {
        e.preventDefault();
        console.log(currentFocus);
        if (currentFocus > -1) {
            if (items[currentFocus]) {
                $(this).val($(items[currentFocus]).text());
                $('#dropdownList').hide();
            }
        }
    }
});

$('#dropdownList').on('click', '.dropdown-item', function() {
    $('#dropdownInput').val($(this).text());
    $('#dropdownList').hide();
});

$(document).on('click', function(e) {
    if (!$(e.target).closest('.dropdown').length) {
        $('#dropdownList').hide();
    }
});

function addActive(items) {
    if (!items) return false;
    removeActive(items);
    if (currentFocus >= items.length) currentFocus = 0;
    if (currentFocus < 0) currentFocus = items.length - 1;
    $(items[currentFocus]).addClass('active');
}

function removeActive(items) {
    items.removeClass('active');
}


/////// select dropdown live search code end here //////////




//////////////////////////////////////////////////////////////////
// #############    global function goese here  ############### //
//////////////////////////////////////////////////////////////////
//////////////////  script for print function   //////////////////
function print_function(paraval) {
    $('.report_header').show();
    var backup = document.body.innerHTML;
    var div_content = document.getElementById(paraval).innerHTML;
    document.body.innerHTML = div_content;
    window.print();
    document.body.innerHTML = backup;
}
function get_warning_alert_msg(message)
{
    $('.alert_message').html(message);
    $('.custome_alert').removeClass('hide');
    $('.custome_alert').addClass('show');
    $('.custome_alert').addClass('showAlert');
    setTimeout(function(){
        $('.custome_alert').addClass('hide');
        $('.custome_alert').removeClass('show');
    }, 3000);
}
function get_success_alert_msg(message)
{
    $('.success_message').html(message);
    $('.custome_success').removeClass('hide');
    $('.custome_success').addClass('show');
    $('.custome_success').addClass('showAlert');
    setTimeout(function(){
        $('.custome_success').addClass('hide');
        $('.custome_success').removeClass('show');
    }, 3000);
}
function get_danger_alert_msg(message)
{
    $('.danger_message').html(message);
    $('.custome_danger').removeClass('hide');
    $('.custome_danger').addClass('show');
    $('.custome_danger').addClass('showAlert');
    setTimeout(function(){
        $('.custome_danger').addClass('hide');
        $('.custome_danger').removeClass('show');
    }, 3000);
}
// ###############################################################
window.onload = function() {
        // document.getElementById("print_receipt").addEventListener("click", () => {
        //     const invoice = this.document.getElementById("print_receipt");
        //     html2pdf().from(invoice).save();
        // })
    }
    //////////////////  script for excal function   ////////////////
function excel_export_function($file_name) {
    
    let export_data = document.getElementById('excel_export_data');
    // let export_data = document.getElementsByClassName('excel_export_data');
    var fp = XLSX.utils.table_to_book(export_data, { sheet: 'sheet1' });
    XLSX.write(fp, {
        bookType: 'xlsx',
        type: 'base64'
    });
    XLSX.writeFile(fp, $file_name + '.xlsx');

}
//////////////////  check uncheck with loop //////////////////////////////
$('.checkall').change(function() {
    $(".checkbox_rows").prop("checked", $(this).prop("checked"));
})
$('.checkbox_rows').change(function() {
        if ($(this).prop("checked") == false) {
            $('.checkall').prop("checked", false);
        }
        if ($(".checkbox_rows:checked").length == $(".checkbox_rows").length) {
            $('.checkall').prop("checked", true);
        }

    })
    ///////////////////////////////////////////////////////////////////////
    //##################### jquery code goes here   ####################//
    //////////////////////////////////////////////////////////////////////

////////// payment model for all section

$('.payment_mode_cheque').hide();
$('.payment_mode_online').hide();
$('.payment_mode_upi').hide();
$('.upi_mode').click(function() {
    $('.payment_mode_cheque').hide();
    $('.payment_mode_online').hide();
    $('.payment_mode_upi').show();
    $('.upi_number').prop("required", true);
    $('.online_payment_type_id').prop("required", false);
    $('.online_card_number').prop("required", false);
    $('.online_bank_id').prop("required", false);
    $('.online_reference_no').prop("required", false);
    $('.bank_id').prop("required", false);
    $('.cheque_date').prop("required", false);
    $('.check_number').prop("required", false);
})
$('.cheque_mode').click(function() {
    $('.payment_mode_upi').hide();
    $('.payment_mode_cheque').show();
    $('.payment_mode_online').hide();
    $('.bank_id').prop("required", true);
    $('.cheque_date').prop("required", true);
    $('.check_number').prop("required", true);
    $('.upi_number').prop("required", false);
    $('.online_payment_type_id').prop("required", false);
    $('.online_card_number').prop("required", false);
    $('.online_bank_id').prop("required", false);
    $('.online_reference_no').prop("required", false);
})
$('.online_mode').click(function() {
    $('.payment_mode_cheque').hide();
    $('.payment_mode_upi').hide();
    $('.payment_mode_online').show();
    $('.online_payment_type_id').prop("required", true);
    $('.online_card_number').prop("required", true);
    $('.online_bank_id').prop("required", true);
    $('.online_reference_no').prop("required", true);
    $('.upi_number').prop("required", false);
    $('.bank_id').prop("required", false);
    $('.cheque_date').prop("required", false);
    $('.check_number').prop("required", false);
})
$('.cash_mode').click(function() {
        $('.payment_mode_cheque').hide();
        $('.payment_mode_online').hide();
        $('.payment_mode_upi').hide();
        $('.upi_number').prop("required", false);
        $('.online_payment_type_id').prop("required", false);
        $('.online_card_number').prop("required", false);
        $('.online_bank_id').prop("required", false);
        $('.online_reference_no').prop("required", false);
        $('.bank_id').prop("required", false);
        $('.cheque_date').prop("required", false);
        $('.check_number').prop("required", false);
    })
    /////////   script for pharmacy => ph_sale
$('.ph_mobile_no').hide();
$('.walk_patient').click(function() {
    const wpid = $(this).attr('data-current_wp_id');
    $('#search_with_uhid_ipid').val(wpid);
    $('.search_member_code').attr('readonly', true);
    $('.search_member_code').prop('required', false);
    $('.patient_name').attr('readonly', false);
    $('.patient_name').prop('required', true);
    $('.patient_address').attr('readonly', false);
    $('.patient_address').prop('required', false);
    $('.ph_mobile_no').show();
    $('.ph_mobile_no').prop('required', true);
});
$('.uhid_patient').click(function() {
    $('#search_with_uhid_ipid').val('');
    $('.search_member_code').attr('readonly', false);
    $('.search_member_code').prop('required', true);
    $('.patient_name').attr('readonly', true);
    $('.patient_address').attr('readonly', true);
    $('.ph_mobile_no').hide();
});
////// get users on key up
$('.show_users').hide();
$(document).on('keyup','.user_name',function(){
    $('.show_users').show();
    const username = $(this).val();
    const url = $(this).attr('data-url');
    const source = $(this).attr('data-source');
    get_user_list_by_name(username,url,source);
});
function get_user_list_by_name(username,url,source)
{
    $.ajax({
        url: url,
        type: "get",
        data: {
            username: username,
            source:source
        },
        cache: false,
        success: function(response) {
            console.log(response);
            if(source=='scrubNurse')
            {
                $('.scrubNurse_data').show();
                $('.scrubNurse_data').html(response);
            }
            if(source=='circulatory')
            {
                $('.circulatory_data').show();
                $('.circulatory_data').html(response);
            }
            if(source=='ottechnician')
            {
                $('.ottechnician_data').show();
                $('.ottechnician_data').html(response);
            }
            $('.show_users').html(response);
        }
    });
}
$(document).on('click','.user_details_by_name', function(){
    const user_id = $(this).attr('data-id');
    const user_name = $(this).attr('data-name');
    const requestData = $('.user_name').attr('data-request_data');
    let response_class = 'response_class';
    $('.user_id').val(user_id)
    $('.user_name').val(user_name)
    request_data = {
        request_id : user_id,
    }
    $('.show_users').hide();
    global_compain_function_for_get_single_response_data(request_data, requestData, response_class);

})

/////////////////////////////////////////////
$(document).ready(function() {
    $('.select_country').on('change', function() {
        var country_id = this.value;
        // var url = "{{route('states_by_country')}";
        $.ajax({
            url: '/../states_by_country',
            type: "get",
            data: {
                country_id: country_id,
            },
            cache: false,
            success: function(state_result) {
                $("#state-dropdown").html(state_result);
                $('#city-dropdown').html('<option value="">Select State First</option>');
            }
        });
    });
    ////////////////////////////////////////////////
    $('.select_state').on('change', function() {
        var state_id = this.value;
        $.ajax({
            url: "/../city_by_state",
            type: "get",
            data: {
                state_id: state_id,
            },
            cache: false,
            success: function(city_result) {
                $("#city-dropdown").html(city_result);
            }
        });
    });
    $('.select_city').on('change', function() {
        var city_id = this.value;
        $.ajax({
            url: "/../area_by_city",
            type: "get",
            data: {
                city_id: city_id,
            },
            cache: false,
            success: function(area_result) {
                $(".select_area").html(area_result);
            }
        });
    });
    $('.select_area').on('change', function() {
        var area_id = this.value;
        $.ajax({
            url: "/../area_by_area_id",
            type: "get",
            data: {
                area_id: area_id,
            },
            cache: false,
            success: function(area_row) {
                $(".area_pin_code").val(area_row);
            }
        });
    });
    //////////////////////////////////////////////////
    ////////////    script for soc charge   //////////
    $(document).on('keyup','.soc_service_charge',function(){
        var billing_head_id = $(this).attr('data-billing_head_id');
        var tpa_id = $(this).attr('data-tpa_id');
        var service_head_id = $(this).attr('data-service_head_id');
        var service_master_id = $(this).attr('data-service_master_id');
        var ward_id = $(this).attr('data-ward_id');
        var serviceFor = $(this).attr('data-serviceFor');
        var service_charge = $(this).val();
        $.ajax({
            url: "/admin/modify-soc-service-charge",
            type: "get",
            data: {
                billing_head_id: billing_head_id,
                tpa_id:tpa_id,
                service_head_id: service_head_id,
                service_master_id:service_master_id,
                ward_id: ward_id,
                service_charge: service_charge,
                serviceFor: serviceFor,
            },
            cache: false,
            success: function(response) {
                get_success_alert_msg(response);
            }
        });
    })
    
    //////////////////////////////////////////////////
    /////// code for soc apply & Modify //////////////
    ////////////////////////////////////////////////// 
    $(document).on('change','#soc_apply_modify_billing_head_id',function(){
        const billingHeadId = $(this).val();
        const company_id = $('#soc_company_id').val();
        const ward_id = $('#ward_id').val();
        if(company_id=='' || ward_id=='')
        {
            get_success_alert_msg('Please Select Company & Ward');
            $(this).val('');
        }
        else
        {
            get_service_head_and_services_by_billing_head_id(billingHeadId,company_id, ward_id);
        }
        
    });
    $(document).on('keyup','.service_master_discount_amount', function(){
        const company_id = $('#soc_company_id').val();
        const ward_id = $('#ward_id').val();
        const billingHeadId = $('#soc_apply_modify_billing_head_id').val();
        const effective_date = $('.effective_date').val();
        const end_date = $('.end_date').val();
        const service_head_id = $(this).attr('data-service_head_id');
        const service_master_id = $(this).attr('data-service_master_id');
        const discount_amount = $(this).val();
        $.ajax({
            url: "/admin/modify_soc_service_master_discount",
            type: "get",
            data: {
                company_id: company_id,
                ward_id :ward_id,
                billingHeadId: billingHeadId,
                service_head_id: service_head_id,
                service_master_id: service_master_id,
                discount_amount :discount_amount
            },
            cache: false,
            success: function(return_response) {
                console.log(return_response);
                get_success_alert_msg(return_response);
            }
        })
    });
    function get_service_head_and_services_by_billing_head_id(billingHeadId,company_id,ward_id)
    {
        $.ajax({
            url: "/admin/get_service_head_and_services_by_billing_head_id",
            type: "get",
            data: {
                billingHeadId: billingHeadId,
                company_id: company_id,
                ward_id :ward_id
            },
            cache: false,
            success: function(return_response) {
                console.log(return_response);
                var encode_response = jQuery.parseJSON(return_response);
                if(encode_response.status==200)
                {
                    $('.service_response').html(encode_response.output);
                    $('#billing_head_discount_type').val(encode_response.billing_head_discount_type);
                    $('#billing_head_discount_amt').val(encode_response.billing_head_discount_amt);
                    $('.effective_date').val(encode_response.effective_date);
                    $('.end_date').val(encode_response.end_date);
                }
                
            }
        })
    }


    $('.ward_id').on('change', function() {
        $company_id = $('#soc_company_id').val();
        $dep_comp_id = $('#soc_dep_company_id').val();
        $ward_id = $(this).val();
        get_soc_details($company_id, $dep_comp_id, $ward_id);
    });

    function get_soc_details($company_id, $dep_comp_id, $ward_id) {
        $.ajax({
            url: "/admin/get_soc_details",
            type: "get",
            data: {
                company_id: $company_id,
                dep_comp_id: $dep_comp_id,
                ward_id: $ward_id
            },
            cache: false,
            success: function(soc_detail_response) {
                var soc_detail_response_decode = jQuery.parseJSON(soc_detail_response);
                if (soc_detail_response_decode.message == 'Data available' && soc_detail_response_decode.response_code == 1) {
                    var total_billing_head_row = soc_detail_response_decode.billing_head_data.length;
                    var total_service_head_row = soc_detail_response_decode.service_head_data.length;
                    var total_service_master_row = soc_detail_response_decode.service_master_data.length;
                    for (i = 0; i < total_billing_head_row; i++) {
                        var billing_head_id = soc_detail_response_decode.billing_head_data[i].billing_head_id;
                        var discount_type = soc_detail_response_decode.billing_head_data[i].discount_type;
                        var discount_amt = soc_detail_response_decode.billing_head_data[i].discount_amt;
                        $('#soc_billing_discount_amt_' + billing_head_id + '_' + i).val(discount_amt);
                        $('#soc_billing_discount_type_' + billing_head_id + '_' + i).val(discount_type);
                        for (j = 0; j < total_service_head_row; j++) {
                            var service_head_billing_id = soc_detail_response_decode.service_head_data[j].billing_head_id;
                            if (billing_head_id == service_head_billing_id) {
                                var soc_service_head_id = soc_detail_response_decode.service_head_data[j].service_head_id;
                                var soc_service_head_dis_type = soc_detail_response_decode.service_head_data[j].discount_type;
                                var soc_service_head_dis_amt = soc_detail_response_decode.service_head_data[j].discount_amt;
                                $('#soc_service_head_discount_amt_' + billing_head_id + '_' + soc_service_head_id).val(soc_service_head_dis_amt);
                                $('#soc_service_head_discount_type_' + billing_head_id + '_' + soc_service_head_id).val(soc_service_head_dis_type);
                            }
                            for (k = 0; k < total_service_master_row; k++) {
                                var soc_service_master_billing_head_id = soc_detail_response_decode.service_master_data[k].billing_head_id;
                                var soc_service_master_service_head_id = soc_detail_response_decode.service_master_data[k].service_head_id;
                                if (billing_head_id == soc_service_master_billing_head_id && soc_service_head_id == soc_service_master_service_head_id) {
                                    var soc_service_master_service_master_id = soc_detail_response_decode.service_master_data[k].service_master_id;
                                    var soc_service_master_discount_type = soc_detail_response_decode.service_master_data[k].discount_type;
                                    var soc_service_master_discount_amt = soc_detail_response_decode.service_master_data[k].discount_amt;
                                    $('#soc_service_master_discount_amt_' + soc_service_master_billing_head_id + '_' + soc_service_master_service_head_id + '_' + soc_service_master_service_master_id).val(soc_service_master_discount_amt);
                                    $('#soc_service_master_discount_type_' + soc_service_master_billing_head_id + '_' + soc_service_master_service_head_id + '_' + soc_service_master_service_master_id).val(soc_service_master_discount_type);
                                }

                            }
                        }
                    }
                }

            }
        });
    }
    $(document).on('keyup','.opd_ipd_service_qty', function(){
        var type = $(this).attr('data-service_type');
        var qty = $(this).val().trim(); // Get the value and remove extra spaces
        
        // Ensure qty is a valid number
        if (qty === "" || isNaN(qty)) {
            qty = 0; // Default to 0 if input is invalid
        } else {
            qty = parseFloat(qty);
        }
        if(type=='opd')
        {
            var hdn_opd_service_charge = $('#hidden_opd_service_charge').val();
            var hdn_opd_service_net_charge = $('#hidden_opd_service_net_charge').val();
            hdn_opd_service_charge = qty * hdn_opd_service_charge;
            hdn_opd_service_net_charge = qty * hdn_opd_service_net_charge;
            $('#opd_service_charge').val(hdn_opd_service_charge);
            $('#net_opd_service_charge').val(hdn_opd_service_net_charge);
        }
        if(type=='ipd')
        {
            var hdn_ipd_service_charge = $('#hdn_ipd_service_charge').val();
            var hdn_net_ipd_service_charge = $('#hdn_net_ipd_service_charge').val();
            hdn_ipd_service_charge = qty * hdn_ipd_service_charge;
            hdn_net_ipd_service_charge = qty * hdn_net_ipd_service_charge;
            $('#ipd_service_charge').val(hdn_ipd_service_charge);
            $('#net_ipd_service_charge').val(hdn_net_ipd_service_charge);
        }
        if(type=='uhid')
            {
                var hdn_ipd_service_charge = parseFloat($('#hdn_ipd_service_charge').val()) || 0;
                var hdn_net_ipd_service_charge = parseFloat($('#hdn_net_ipd_service_charge').val()) || 0;
                console.log(qty+' - '+hdn_ipd_service_charge);
                // Calculate total charges
                var ipd_service_charge = qty * hdn_ipd_service_charge;
                var net_ipd_service_charge = qty * hdn_net_ipd_service_charge;
                console.log(hdn_ipd_service_charge+' - '+hdn_net_ipd_service_charge);
                $('#ipd_service_charge').val(ipd_service_charge.toFixed(2)); // Keep 2 decimal places
                $('#net_ipd_service_charge').val(net_ipd_service_charge.toFixed(2));
            }
    })
    
    ///////////// script for show & hide other tables
    $('.plus_billing_head').click(function() {
        var billing_head_id = $(this).attr('data-billing_head_id');
        $('#service_head_model_' + billing_head_id).slideToggle();
    });
    // $('.plus_service_head').click(function() {
    $(document).on('click','.plus_service_head',function(){
            var service_head_id = $(this).attr('data-service_head_id');
            $('#service_master_model_' + service_head_id).slideToggle();
        })
        //////////////////////////////////////////////////
        /////// code for opd consultation //////////////
        //////////////////////////////////////////////////    
        // ###### calculate member age

    //////////  search for opd table rows    //////////
    $('.search_opid').keyup(function() {
        $search_opid = $(this).val();
        $search_uhid = $('.search_uhid').val();
        $search_patient = $('.search_patient_name').val();
        $search_company = $('.search_company_name').val();
        $search_create_at = $('.search_create_at').val();
        get_result_for_opd_table_search($search_opid, $search_uhid, $search_patient, $search_company, $search_create_at);
    });
    $('.search_uhid').keyup(function() {
        $search_opid = $('.search_opid').val();
        $search_uhid = $(this).val();
        $search_patient = $('.search_patient_name').val();
        $search_company = $('.search_company_name').val();
        $search_create_at = $('.search_create_at').val();
        get_result_for_opd_table_search($search_opid, $search_uhid, $search_patient, $search_company, $search_create_at);
    });
    $('.search_patient_name').keyup(function() {
        $search_opid = $('.search_opid').val();
        $search_uhid = $('.search_uhid').val();
        $search_patient = $(this).val();
        $search_company = $('.search_company_name').val();
        $search_create_at = $('.search_create_at').val();
        get_result_for_opd_table_search($search_opid, $search_uhid, $search_patient, $search_company, $search_create_at);
    });
    $('.search_company_name').keyup(function() {
        $search_opid = $('.search_opid').val();
        $search_uhid = $('.search_uhid').val();
        $search_patient = $('.search_patient_name').val();
        $search_company = $(this).val();
        $search_create_at = $('.search_create_at').val();
        get_result_for_opd_table_search($search_opid, $search_uhid, $search_patient, $search_company, $search_create_at);
    });
    $('.search_create_at').keyup(function() {
        $search_opid = $('.search_opid').val();
        $search_uhid = $('.search_uhid').val();
        $search_patient = $('.search_patient_name').val();
        $search_company = $('.search_company_name').val();
        $search_create_at = $(this).val();
        get_result_for_opd_table_search($search_opid, $search_uhid, $search_patient, $search_company, $search_create_at);
    });
    // $('.referred_by_master_id').hide();
    $('.walkinGroup').hide();
    $('#walk_in_patient').click(function() {
        $('.patient_type').val('walk_in_patient');
        $('.walkinGroup').show();
        $('.patientGroup').hide();
        $(".search_member_code").attr("readonly", false);
        $(".outsider_doctor").attr("readonly", false);
        $('.referred_by_master_name').hide();
        $('.referred_by_master_id').show();

    })

    function get_result_for_opd_table_search($search_opid, $search_uhid, $search_patient, $search_company, $search_create_at) {
        $.ajax({
            url: "/opd/get_result_for_opd_table_search",
            type: "get",
            data: {
                search_opid: $search_opid,
                search_uhid: $search_uhid,
                search_patient: $search_patient,
                search_company: $search_company,
                search_create_at: $search_create_at
            },
            success: function(return_response) {
                $('.opd_table_response_data').html(return_response);
            }
        });
    }
    //////////  close search for table rows    //////////
    $('.search_member_code').keyup(function() {
        $('.patient_list').show();
        $member_code = $(this).val();
        get_patient_info($member_code);
        get_patient_list_with_code($member_code);
    });

    function get_patient_list_with_code($member_code) {
        $.ajax({
            url: "/opd/get_patient_list_with_code",
            type: "get",
            data: {
                member_code: $member_code,
            },
            success: function(return_response) {
                $('.patient_list').html(return_response);
            }
        });
    }
    $(document).on('click', '.get_patient_info', function() {
        $member_code = $(this).attr('data-member_code');
        $wpid = $(this).attr('data-wp_id');
        $company_id = $(this).attr('data-member_company');
        $('.opid').val($wpid);
        $('.cart_uhid').val($member_code);
        $('.cart_opid').val($wpid);
        $('.company_id').val($company_id);
        $('.search_member_code').val($member_code);
        get_patient_info($member_code);
        $('.patient_list').hide();
    });

    function get_patient_info($member_code) {
        $.ajax({
            url: "/opd/get_patient_info",
            type: "get",
            data: {
                member_code: $member_code,
            },
            success: function(member_info_response) {
                var json_decode_member_info = jQuery.parseJSON(member_info_response);
                if (json_decode_member_info.status == 200) {
                    $('.opd_service_discount_btn').show();
                    if (json_decode_member_info.data.first_name == null) {
                        $first_name = '';
                    } else {
                        $first_name = json_decode_member_info.data.first_name;
                    }
                    if (json_decode_member_info.data.middle_name == null) {
                        $middle_name = '';
                    } else {
                        $middle_name = json_decode_member_info.data.middle_name;
                    }
                    if (json_decode_member_info.data.last_name == null) {
                        $last_name = '';
                    } else {
                        $last_name = json_decode_member_info.data.last_name;
                    }
                    if (json_decode_member_info.data.days == null) {
                        $days = '';
                    } else {
                        $days = json_decode_member_info.data.days + ' Days ';
                    }
                    $year = json_decode_member_info.data.no_of_month_or_year + json_decode_member_info.data.month_year;
                    var name = $first_name + ' ' + $middle_name + ' ' + $last_name;
                    $('.member_code').val($member_code);
                    $('.patient_name').val(name);
                    $('.ph_mobile_no').val(json_decode_member_info.data.mobile);
                    $('.patient_address').val(json_decode_member_info.data.local_address);
                    $('.first_name').val(json_decode_member_info.data.first_name);
                    $('.middle_name').val(json_decode_member_info.data.middle_name);
                    $('.last_name').val(json_decode_member_info.data.last_name);
                    $('.email').val(json_decode_member_info.data.email);
                    $('.mobile').val(json_decode_member_info.data.mobile);
                    $('.gender_id').val(json_decode_member_info.data.gender_id);
                    $('.register_date').val(json_decode_member_info.data.created_at);
                    $('.dob').val(json_decode_member_info.data.dob);
                    $('.gender').val(json_decode_member_info.other_data.gender);
                    $('.age').val(json_decode_member_info.data.age);
                    $('.local_address').val(json_decode_member_info.data.local_address);
                    $('.area').val(json_decode_member_info.other_data.new_area);
                    $('.marital_status').val(json_decode_member_info.other_data.marital_status);
                    $('.country_name').val(json_decode_member_info.other_data.country_name);
                    $('.state_name').val(json_decode_member_info.other_data.state_name);
                    $('.city_name').val(json_decode_member_info.other_data.city_name);
                    $('.company_name').val(json_decode_member_info.other_data.company_name);
                    $('.pin_code').val(json_decode_member_info.data.pin_code);
                    $('.guardian_name').val(json_decode_member_info.data.guardian_name);
                    $('.id_card_no').val(json_decode_member_info.other_data.id_card_no);
                    $('.patient_list').val(json_decode_member_info.patient_list);
                    $('.ipd_cart_uhid').val($member_code);
                    $('.ipd_company_id').val(json_decode_member_info.data.scheme_id);
                }
            }
        });
    }
    $('.department_id').on('change', function() {
        $department_id = $(this).val();
        get_doctor_by_department($department_id);
        // get_sub_ward_by_department_id($department_id);
    });

    function get_doctor_by_department($department_id) {
        $.ajax({
            url: "/opd/get_doctor_by_department",
            type: "get",
            data: {
                department_id: $department_id,
            },
            success: function(doctor_info_response) {
                $('.member_code').html(doctor_info_response);
            }
        });
    }
    function get_sub_ward_by_department_id($department_id) {
        $.ajax({
            url: "/ipd/get_sub_ward_by_department_id",
            type: "get",
            data: {
                department_id: $department_id,
            },
            success: function(response_status) {
                console.log(response_status);
                $('.sub_ward_id').html(response_status);
            }
        });
    }
    $('.member_code').on('change', function() {
        $member_code = $(this).val();
        $consultation_id = $('.consultation_id').val();
        $company_id = $('.company_id').val();
        if ($member_code == '' || $company_id == '') {
            alert('please select a compnay and doctor.');
        } else {
            get_doctor_unit_by_doctor_id($member_code);
            get_doctor_charge_by_company_doctor_consultation_id($consultation_id, $member_code, $company_id);
        }
    });

    function get_doctor_unit_by_doctor_id($member_code) {
        $.ajax({
            url: "/opd/get_doctor_unit_by_doctor_id",
            type: "get",
            data: {
                member_code: $member_code,
            },
            success: function(doctor_unit_response) {
                $('.doctor_unit_id').html(doctor_unit_response);
            }
        });
    }
    $('.outsider_doctor').keyup(function() {
        // alert('hello');
        $outsider_doctor = $(this).val();
        $('.outsider_doctor').val($outsider_doctor);
    })
    $('.referralBy').hide();
    $('.referral_type_id').on('change', function() {
        $referral_type_id = $(this).val();
        $(this).val($referral_type_id);
        $(".referred_by_master_name").attr("required", "true");
        $(".referred_by_master_id").attr("required", "true");
        $('.referralBy').show();
        get_referral_master_by_referral_type_id($referral_type_id);
        

    });

    function get_referral_master_by_referral_type_id($referral_type_id) {
        $.ajax({
            url: "/opd/get_referral_master_by_referral_type_id",
            type: "get",
            data: {
                referral_type_id: $referral_type_id,
            },
            success: function(referral_master_response) {
                $('.referred_by_master_id').html(referral_master_response);
            }
        });
    }
    $('.show_chief_complain').hide();
    $('.referred_by_master_name').on('keyup', function() {
        const referral_master_name = $(this).val();
        const referral_type_id = $('.referral_type_id').val();
        if(referral_type_id=='' || referral_type_id==undefined || referral_type_id==null)
        {
            alert('Please Select Referral Type First');
        }
        else
        {
            $('.show_chief_complain').show();
            get_referral_master_by_referral_type_id_for_search(referral_type_id,referral_master_name);
        }
        
    });
    function get_referral_master_by_referral_type_id_for_search(referral_type_id,referral_master_name) {
        $.ajax({
            url: "/opd/get_referral_master_by_referral_type_id_for_search",
            type: "get",
            data: {
                referral_type_id: referral_type_id,referral_master_name:referral_master_name
            },
            success: function(response) {
                $('.show_chief_complain').html(response);
            }
        });
    }
    $(document).on('click','.referred_by_master', function(){
        const referral_master_name = $(this).attr('data-referred_by_master_name');
        const referred_by_master_id = $(this).attr('data-referred_by_master_id');
        $('.referred_by_master_name').val(referral_master_name);
        $('.referred_by_master_id').val(referred_by_master_id);
        $('.show_chief_complain').hide();
    })
    $('.referred_by_master_id').on('change', function() {
        $code = $(this).val();
        $('.referred_by_master_id').val($code);
    })
    $('.consultation_id').on('change', function() {
        $consultation_id = $(this).val();
        $member_code = $('.member_code').val();
        $company_id = $('.company_id').val();
        // alert($member_code);
        if ($member_code == '' || $company_id == '') {
            alert('please select a compnay and doctor.');
        } else {
            get_doctor_charge_by_company_doctor_consultation_id($consultation_id, $member_code, $company_id);
        }
    });

    function get_doctor_charge_by_company_doctor_consultation_id($consultation_id, $member_code, $company_id) {
        $.ajax({
            url: "/opd/get_doctor_charge_by_company_doctor_consultation_id",
            type: "get",
            data: {
                consultation_id: $consultation_id,
                member_code: $member_code,
                company_id: $company_id
            },
            success: function(consulation_response) {
                // console.log(consulation_response);
                var consulation_response_decode = jQuery.parseJSON(consulation_response);
                $('#consulting_fee').val(consulation_response_decode.consultation_fee);
                $('#paid_amount').val(consulation_response_decode.consultation_fee);
                var discount_type = consulation_response_decode.discount_type;
                $('#fee_discount').val(consulation_response_decode.fee_discount + ' ' + discount_type);
                $('#after_discount_fee').val(consulation_response_decode.payable_amt);
            }
        });
    }
    ////////////////////////////////////////////////////
    /////////// script for opd services ////////////////
    ////////////////////////////////////////////////////
    $('#packageBtn').hide();
    $('.package_charge').hide();
    $('.opd_service_discount_btn').hide();
    $(document).on('click', '.get_opd_data', function(e) {
        $opid = $(this).attr('data-opid');
        get_opd_data($opid);
        get_opd_services($opid);
        get_opd_payment_details_by_opid($opid);
        get_cancel_opd_service_cart_by_opid($opid);
        get_opd_refund_row_by_opid($opid);
    });

    function get_opd_data($opid) {
        $.ajax({
            url: "/opd/get_opd_data",
            type: "get",
            data: {
                opid: $opid,
            },
            success: function(opd_response) {
                var opd_response_decode = jQuery.parseJSON(opd_response);
                if (opd_response_decode.status == 200) {
                    if (opd_response_decode.data.first_name == null) {
                        $first_name = '';
                    } else {
                        $first_name = opd_response_decode.data.first_name;
                    }
                    if (opd_response_decode.data.middle_name == null) {
                        $middle_name = '';
                    } else {
                        $middle_name = opd_response_decode.data.middle_name;
                    }
                    if (opd_response_decode.data.last_name == null) {
                        $last_name = '';
                    } else {
                        $last_name = opd_response_decode.data.last_name;
                    }
                    var name = $first_name + ' ' + $middle_name + ' ' + $last_name;
                    if(opd_response_decode.opd_service_discount_status=='false')
                    {
                        $('.opd_service_discount_btn').show();
                    }
                    $('#search_member_code').val(opd_response_decode.data.member_code);
                    $('#opid').val(opd_response_decode.data.op_id);
                    $('#patient_name').val(name);
                    $('#gender_id').val(opd_response_decode.data.gender);
                    $('#age').val(opd_response_decode.data.age);
                    $('#payment_mode').val(opd_response_decode.data.payment_mode);
                    $('#department_id').val(opd_response_decode.department_id);
                    $('#department').val(opd_response_decode.department);
                    $('#company_name').val(opd_response_decode.company_name);
                    $('#company_id').val(opd_response_decode.company_id);
                    $('#doctor_name').val(opd_response_decode.doctor);
                    $('.outsider_doctor').val(opd_response_decode.outside_doctor);
                    $('.cart_uhid').val(opd_response_decode.data.member_code);
                    $('.cart_opid').val(opd_response_decode.data.op_id);
                    $('.uhid').val(opd_response_decode.data.member_code);
                    $('.opid').val(opd_response_decode.data.op_id);
                    $('.company_id').val(opd_response_decode.company_id);
                    $('.chief_complain').val(opd_response_decode.chief_complain);
                    $('.referral_type_id').val(opd_response_decode.referred_type);
                    $('.referred_by_master_name').val(opd_response_decode.referred_by);
                    $('.referred_by_master_id').val(opd_response_decode.referred_by_id);
                    $('.referred_by_master_code').val(opd_response_decode.referred_by_code);
                    // $('#total_cart_uhid').val(opd_response_decode.data.member_code);
                    // $('#total_cart_opid').val(opd_response_decode.data.op_id);
                    if(opd_response_decode.defineGroupStatus==1)
                    {
                        $('#packageBtn').show();
                        $("#package_group_id").html(opd_response_decode.defineGroupOutput);
                        $("#define_package_id").html(opd_response_decode.definePackageOutput);
                    }
                    $('.opd_cart_list').load(' .opd_cart_list');
                } else {
                    alert('invalid member');
                }


            }
        });
    }
    $(document).on('click','#packageBtn', function(){
        $('.service_charge').hide();
        $('.package_charge').show();
    })
    $('.discount_msg').hide();

    function get_opd_services($opid) {
        $.ajax({
            url: "/opd/get_opd_services",
            type: "get",
            data: {
                opid: $opid,
            },
            success: function(opd_service_response) {
                var opd_service_response_decode = jQuery.parseJSON(opd_service_response);
                $('.opd_service_detail').html(opd_service_response_decode.data);
                $('.due_bill_number').html(opd_service_response_decode.due_output);
                $('.opd_due_amount').val(opd_service_response_decode.due_amt);
                $('.opd_discount_amount').val(opd_service_response_decode.discount_amt);
                // $('.pay_amt').val(opd_service_response_decode.payable_amount);
                if (opd_service_response_decode.due_amt == 0) {
                    $('.opd_discount').show();
                }
                // alert(opd_service_response_decode.discount_status);
                if (opd_service_response_decode.discount_status == 1) {
                    // $('.opd_discount').hide();
                    // $('.discount_msg').html('Discount Status Pending').show();
                    $('.opd_payment_btn').prop('disabled', true);
                }
                if (opd_service_response_decode.discount_status == 2) {
                    // $('.opd_discount').hide();
                    $('.discount_msg').html('Discount Approved').show();
                }
            }
        });
    }
    $(document).on("change", '.opd_checkbox_due_amount', function() {
        const due_bill_id = $(this).val();
        const due_amount = $(this).attr("data-due_amount");
        const opd_bill_type = $(this).attr("data-opd_due_bill_type");
        $('#opd_due_bill_type_'+due_bill_id).val(opd_bill_type);
        $('.pay_amt').val(due_amount);
        $('.net_pay_amt').val(due_amount);
        $('#tds').val('');
        $('#write_off_amount').val('');
        // if ($(this).prop("checked") == false) {
        //     const net_pay_amount = pay_amt - due_amount;
        //     $('.pay_amt').val(net_pay_amount);
        // }
        // if ($(this).prop("checked") == true) {
        //     const net_pay_amount = (+pay_amt) + (+due_amount);
        //     $('.pay_amt').val(net_pay_amount);
        // }
    })
    $(document).on('change','#write_off_amount', function(){
        const  pay_amount = $('.pay_amt').val();
        const net_pay_amt = $('.net_pay_amt').val();
        const write_of_amount = $(this).val();
        const net_pay_amt_after_write_of = pay_amount - write_of_amount;
        // alert(write_of_amount+' '+net_pay_amt);
        if(parseInt(write_of_amount)>parseInt(net_pay_amt))
        {
            $(this).val('');
            $('.net_pay_amt').val(pay_amount);
        }
        else
        {
            $('.net_pay_amt').val(net_pay_amt_after_write_of);
        }
        console.log(write_of_amount+' '+net_pay_amt);
        
    })
    $(document).on('keyup','#tds', function(){
        const  pay_amount = $('.pay_amt').val();
        const net_pay_amt = $('.net_pay_amt').val();
        const write_of_amount = $('#write_off_amount').val();
        const tds_percnet = $(this).val();
        const net_pay_amt_after_write_of = pay_amount - write_of_amount;
        const tds_amount = (net_pay_amt_after_write_of * tds_percnet)/100;
        const net_pay_amt_after_tds_amount = net_pay_amt_after_write_of - tds_amount;
        if(parseInt(tds_amount)>parseInt(net_pay_amt_after_write_of))
        {
            $(this).val('');
            $('#opd_tds_in_amount').val('');
            $('.net_pay_amt').val(net_pay_amt_after_write_of);
        }
        else
        {
            $('#opd_tds_in_amount').val(tds_amount);
            $('.net_pay_amt').val(net_pay_amt_after_tds_amount);
        }
    })
    $(document).on('keyup','#opd_tds_in_amount', function(){
        const  pay_amount = $('.pay_amt').val();
        const net_pay_amt = $('.net_pay_amt').val();
        const write_of_amount = $('#write_off_amount').val();
        const opd_tds_in_amount = $(this).val();
        const net_pay_amt_after_write_of = pay_amount - write_of_amount;
        const tds_percnet = (opd_tds_in_amount/net_pay_amt_after_write_of)*100;
        // const tds_amount = (net_pay_amt_after_write_of * tds_percnet)/100;
        const net_pay_amt_after_tds_amount = net_pay_amt_after_write_of - opd_tds_in_amount;
        if(parseInt(opd_tds_in_amount)>parseInt(net_pay_amt_after_write_of))
        {
            $(this).val('');
            $('#tds').val('');
            $('.net_pay_amt').val(net_pay_amt_after_write_of);
            
        }
        else
        {
            $('#tds').val(tds_percnet.toFixed(2));
            $('.net_pay_amt').val(net_pay_amt_after_tds_amount);
        }
    })
    function get_cancel_opd_service_cart_by_opid($opid) {
        $.ajax({
            url: "/opd/get_cancel_opd_service_cart_by_opid",
            type: "get",
            data: {
                opid: $opid,
            },
            success: function(return_response) {
                var decode_return_response = jQuery.parseJSON(return_response);
                $('.refund_request_payment').html(decode_return_response.refund_request_output);
                $('.cancel_opd_service_detail').html(decode_return_response.data);
                $('.total_opd_refund_amount').val(decode_return_response.total_charge);
                if(decode_return_response.reuest_flag_status==1)
                {
                    $('.send_refund_request').show();
                    $('.make_refund_payment').hide();
                }
                else
                {
                    $('.send_refund_request').hide();
                    $('.make_refund_payment').show();
                }

                
            }
        });
    }
    $(document).on('click','.refund_request_id', function(){
        
        var cancel_order_id = $(this).attr('data-cancel_order_id');
        var refund_request_amount = $(this).attr('data-refund_request_amount');
        $('.cancel_order_id').val(cancel_order_id);
        $('.refund_request_amount').val(refund_request_amount);
    })
    function get_opd_payment_details_by_opid($opid) {
        $.ajax({
            url: "/opd/get_opd_payment_details_by_opid",
            type: "get",
            data: {
                opid: $opid,
            },
            success: function(return_response) {
                var decode_return_response = jQuery.parseJSON(return_response);
                $('.opd_payment_detail').html(decode_return_response.data);
            }
        });
    }
    $('.make_refund_payment').hide();
    $('.opd_bill_refund').hide();

    function get_opd_refund_row_by_opid($opid) {
        $.ajax({
            url: "/opd/get_opd_refund_row_by_opid",
            type: "get",
            data: {
                opid: $opid,
            },
            success: function(return_response) {
                var return_response_decode = jQuery.parseJSON(return_response);
                if (return_response_decode.status == 200) {
                    //  if refund request go for approval
                    // if (return_response_decode.data.status == 0) {
                    //     // $('.approval_btn').hide();
                    //     $('.reset_btn').html('Waiting for Approval');
                    // }
                    // //  if refund request appoved
                    // if (return_response_decode.data.status == 1) {
                    //     $('.send_refund_request').hide();
                    //     $('.make_refund_payment').show();
                    //     $('.opd_refund_id').val(return_response_decode.data.id);
                    // }
                    // //  if refund requst paid
                    // if (return_response_decode.data.status == 3) {
                    //     // $('.approval_btn').hide();
                    //     $('.reset_btn').hide();
                    //     $('.total_opd_refund_amount').val('');
                    // }

                }
            }
        });
    }
    ////////////////////////////////////////////
    $(document).on('show.bs.modal', '#largeModel', function(e) {
        $('.hospital_discount_view').hide();
        $service_type = $('.service_type').val();
        $uhid = $('.search_member_code').val();
        $opid = $('.opid').val();
        get_opd_cart_list($uhid, $opid);
    });
    $(document).on('keyup','.search_with_uhid_ipid', function(){
        let uhid_ipid = $(this).val();
        $.ajax({
            url: "/pharmacy/search_with_uhid_ipid",
            type: "get",
            data: {
                uhid_ipid: uhid_ipid,
            },
            success: function(return_response) {
                // console.log(return_response);
                var json_decode = jQuery.parseJSON(return_response);
                $('.search_member_code').val(json_decode.uhid);
                $('.patient_name').val(json_decode.patient_name);
                $('.patient_address').val(json_decode.patient_addr);
                $('.ph_mobile_no').val(json_decode.mobile);
                $('.company_name').val(json_decode.company_name);
                $('#ph_net_discount_amt').val(json_decode.discount_amount);
                $('#department_discount_amount').val(json_decode.discount_amount);
                $('#after_discount_payable_amt').val(json_decode.balance_amount);
            
                
            }
        });
    })

    function get_opd_cart_list($uhid, $opid) {
        $.ajax({
            url: "/opd/get_opd_cart_list",
            type: "get",
            data: {
                opid: $opid,
                uhid: $uhid,
            },
            success: function(return_response) {
                var return_response_decode = jQuery.parseJSON(return_response);
                $('.opd_service_list').html(return_response_decode.data);
            }
        });
    }
    $(document).on('keyup', '#opd_discount_percent', function(e) {
        $percent = $(this).val();
        $fixed = $('#opd_discount_fixed').val();
        $opd_discountable_amt = $('#opd_discountable_amt').val();
        $discount_amt = $opd_discountable_amt * $percent / 100;
        $('#opd_discount_fixed').val($discount_amt);
        if(parseInt($discount_amt)>parseInt($opd_discountable_amt))
        {
            $('#opd_discount_fixed').val('');
            $('#opd_discount_percent').val('');
            get_warning_alert_msg('Discount Amount not More than balance Amount.');
        }
    });
    $(document).on('keyup', '#opd_discount_fixed', function(e) {
        $percent = $('#opd_discount_percent').val();
        $fixed = $(this).val();
        $opd_discountable_amt = $('#opd_discountable_amt').val();
        $discount_percent = ($fixed / $opd_discountable_amt) * 100;
        $('#opd_discount_percent').val($discount_percent.toFixed(2));
        if(parseInt($fixed)>parseInt($opd_discountable_amt))
        {
            $('#opd_discount_fixed').val('');
            $('#opd_discount_percent').val('');
            get_warning_alert_msg('Discount Amount not More than balance Amount.');
        }
    });
    ///////////////////////////////////////////
    $('#opd_discount_type').change(function(){
        // $('.ipd_balance_amt').val('');
        // $('.opd_paid_amount').val('');
        $('#opd_discount_type_amt').val('');
        $('#other_discount_amount').val('');
    })
    ///////////////////////////////////////////
    $('#opd_discount_type_amt').keyup(function() {
        var discount_type_amt = $(this).val();
        var opd_discount_type = $('#opd_discount_type').val();
        var total_servie_charge = $('.opd_total_charge').val();
        var opd_paid_amount = $('.opd_paid_amount').val();
        var discountable_amount = parseInt(total_servie_charge) - parseInt(opd_paid_amount);
        if(opd_discount_type=='percent')
        {
            var discount_amt = (discountable_amount * discount_type_amt) / 100;
        }
        if(opd_discount_type=='fixed')
        {
            var discount_amt =  discount_type_amt;
        }
        if(opd_discount_type=='' || opd_discount_type==null)
        {
            get_warning_alert_msg('Please Select Discount Type');
        }
        else
        {
            //////////   check discount amount is not more then bill amount
            if(parseInt(discountable_amount) < parseInt(discount_amt))
            {
                $(this).val('')
                $('.other_discount_amount').val('');
                // $('.opd_paid_amount').val('');
                get_warning_alert_msg('Invalid Discount Amount');
            }
            else
            {
                $('.other_discount_amount').val(discount_amt);
                var payable_amt = total_servie_charge - discount_amt;
                var balance_amt = payable_amt - opd_paid_amount;
                // $('.opd_paid_amount').val(payable_amt);
                $('.ipd_balance_amt').val(balance_amt);
            }

        }        
    })
    ///////////////////////////////////////////
    $('.opd_paid_amount').keyup(function() {
        var ipd_cart_amt = $('.total_cart_service_amt').val();
        var ipd_paid_amt = $(this).val();
        var other_discount_amount = $('.other_discount_amount').val();
        var payable_amt = ipd_cart_amt - other_discount_amount;
        var balance_amt = payable_amt - ipd_paid_amt;
        $('.ipd_balance_amt').val(balance_amt);
        $('.opd_total_charge').val(ipd_cart_amt);
    })
    ////////////////////////////////////////
    /////   get service data by service name
    $('.service_name').keyup(function() {
        $('.show_services').show();
        $service_name = $(this).val();
        $uhid = $('.cart_uhid').val();
        $opid = $('.opid').val();
        $ipid = $('.ipid').val();
        $tempIpid = $('.tempIpid').val();
        $ip_ward = $('.ipd_patient_ward_master_id').val();
        $conslt_id = '';
        if ($opid == undefined && $ipid != '') {
            $conslt_id = $ipid;
            $ward = $ip_ward;
            $type = "IPD";
        }
        if ($ipid == undefined && $opid != '') {
            $conslt_id = $opid;
            $type = "OPD";
            $ward = '';
        }
        if(($ipid == undefined && $ipid != '') && ($opid == undefined && $opid != ''))
        {
            $conslt_id = $tempIpid;
            $type = "UHID";
            $ward = '';
        }
        if($type=='UHID' && ($uhid == undefined || $uhid == ''))
        {
            get_warning_alert_msg('Kindly Select Patient First.');
            return null;        
        }
        get_service_master_by_name($service_name, $conslt_id, $type, $ward, $uhid);
    });

    function get_service_master_by_name($service_name, $conslt_id, $type, $ward, $uhid) {
        console.log($type+' - '+$conslt_id+' - '+$uhid);
        $.ajax({
            url: '/jquery_controller/get_service_master_by_name',
            type: "get",
            data: {
                service_name: $service_name,
                conslt_id: $conslt_id,
                type: $type,
                ward: $ward,
                uhid: $uhid
            },
            cache: false,
            success: function(get_service_master_by_name_response) {
                $('.show_services').html(get_service_master_by_name_response);
            }
        });
    }
    

    ////////////////////////////////////////
    $('.billing_head_id').on('change', function() {
        $billing_head_id = $(this).val();
        get_services_head_by_billing_head_id($billing_head_id);
    });

    function get_services_head_by_billing_head_id($billing_head_id) {
        $.ajax({
            url: '/opd/get_services_head_by_billing_head_id',
            type: "get",
            data: {
                billing_head_id: $billing_head_id,
            },
            cache: false,
            success: function(service_head_response) {
                $("#service_head_id").html(service_head_response);
            }
        });
    }
    $('.service_head_id').on('change', function() {
        $service_head_id = $(this).val();
        get_services_by_service_head_id($service_head_id);
    });

    function get_services_by_service_head_id($service_head_id) {
        $.ajax({
            url: '/opd/get_services_by_service_head_id',
            type: "get",
            data: {
                service_head_id: $service_head_id,
            },
            cache: false,
            success: function(services_response) {
                $("#service_id").html(services_response);
            }
        });
    }

    $('.soc_service_head_by_name').on('keyup', function() {
        const service_head_name = $(this).val();
        const sources = $(this).attr('data-sources');
        $('.soc_service_head_data').show();
        get_soc_service_head_by_name(service_head_name,sources);
    });
    function get_soc_service_head_by_name(service_head_name,sources)
    {
        $.ajax({
            url: '/hospital/get_soc_service_head_by_name',
            type: "get",
            data: {
                service_head_name: service_head_name,sources:sources
            },
            cache: false,
            success: function(response) {
                console.log(response);
                $(".soc_service_head_data").html(response);
            }
        });
    }
    $(document).on("click", ".get_service_master_by_service_head_id", function() {
        $('.soc_service_head_data').hide();
        service_master = $(this).val();
        const service_head_name = $(this).attr('data-name');
        const service_head_id = $(this).attr('data-id');
        $('.soc_service_head_id').val(service_head_id);
        $('.soc_service_head_by_name').val(service_head_name);
        const service_master_name = '';
        get_services_by_service_head_id_with_search(service_head_id,service_master_name);
    });
    $(document).on("keyup", ".soc_service_master_by_name_or_service_head_id", function() {
        $('.soc_service_master_data').show();
        const soc_service_head_id = $('#soc_service_head_id').val();
        console.log(soc_service_head_id);
        if(soc_service_head_id==null || soc_service_head_id==undefined || soc_service_head_id=='')
        {
            alert('Kindly Select Service Head');
        }
        else
        {
            const service_master_name = $(this).val();
            get_services_by_service_head_id_with_search(soc_service_head_id,service_master_name);
        }
    });
    function get_services_by_service_head_id_with_search(service_head_id,service_master_name)
    {
        $.ajax({
            url: '/hospital/get_services_by_service_head_id_with_search',
            type: "get",
            data: {
                service_head_id: service_head_id,service_master_name:service_master_name
            },
            cache: false,
            success: function(response) {
                console.log(response);
                $(".soc_service_master_data").html(response);
            }
        });
    }
    $(document).on("keyup", ".get_doctor_by_doctor_name", function() {
        $('.anesthesist_doctor_data').show();
        $('.asistant_doctor_data').show();
        $('.doctor_list').show();
        const doctor_name = $(this).val();
        const source = $(this).attr('data-source');
        get_doctor_by_doctor_name(doctor_name, source);
    });
    function get_doctor_by_doctor_name(doctor_name,source)
    {
        $.ajax({
            // 
            url: '/hospital/get_doctor_by_doctor_name',
            type: "get",
            data: {
                doctor_name: doctor_name,source:source
            },
            cache: false,
            success: function(response) {
                console.log(response);
                if(source=='anesthesist')
                {
                    $(".anesthesist_doctor_data").html(response);
                }
                if(source=='asistant')
                {
                    $(".asistant_doctor_data").html(response);
                }
                if(source=='account')
                {
                    $(".doctor_list").html(response);
                }
            }
        });
    }
    $(document).on("click", ".get_service_master_by_name", function() {
        $('.soc_service_master_data').hide();
        const service_master_name = $(this).attr('data-name');
        const service_master_sm_code = $(this).attr('data-sm_code');
        $('.service_master_id').val(service_master_sm_code);
        $('.soc_service_master_by_name_or_service_head_id').val(service_master_name);
    });

    $('.service_id').on('change', function() {
        $service_id = $(this).val();
        $service_head_id = $('.service_head_id').val();
        $billing_head_id = $('.billing_head_id').val();
        $company_id = $('.company_id').val();
        get_opd_service_chages($service_id, $service_head_id, $billing_head_id, $company_id);
    });

    function get_opd_service_chages($service_id, $service_head_id, $billing_head_id, $company_id) {
        $.ajax({
            url: '/opd/get_opd_service_chages',
            type: "get",
            data: {
                service_id: $service_id,
                service_head_id: $service_head_id,
                billing_head_id: $billing_head_id,
                company_id: $company_id,
            },
            cache: false,
            success: function(soc_service_response) {

                var soc_service_response_decode = jQuery.parseJSON(soc_service_response);
                $("#opd_service_charge").val(soc_service_response_decode.service_charge);
            }
        });
    }
    // $(document).on("submit", ".store_service_data_in_session", function(event){ 
    $('#store_service_data_in_session').on('submit', function(event) {
        event.preventDefault();
        var data = $(this).serialize();

        $.ajax({
            url: '/opd/store_service_data_in_session',
            method: 'POST',
            data: $(this).serialize(),
            success: function(opd_service_data_response) {
                // console.log(opd_service_data_response);
                var opd_service_data_response_decode = jQuery.parseJSON(opd_service_data_response);
                if (opd_service_data_response_decode.status == 200) {
                    get_success_alert_msg('Services added successfully.');
                    $('.opd_cart_list').load(' .opd_cart_list');
                    $(".billing_head_name").val('');
                    $(".billing_head_id").val('');
                    $(".service_head_name").val('');
                    $(".service_head_id").val('');
                    $(".opd_service_charge").val('');
                    $(".net_opd_service_charge").val('');
                    // $("#doctor_code").val('');
                    $(".service_name").val('');
                    $(".service_id").val('');
                }
                else
                {
                    get_warning_alert_msg(opd_service_data_response_decode.msg);
                }
            }
        });
        return false;
    });
    ///////////////////////////////////////////////////////////
    $(document).on("click", ".remove_opd_session_cart", function() {
        $cart_id = $(this).attr('data-cart_id');
        remove_opd_cart($cart_id);
    });

    function remove_opd_cart($cart_id) {
        $.ajax({
            url: '/opd/remove_opd_cart',
            type: "get",
            data: {
                cart_id: $cart_id,
            },
            cache: false,
            success: function(opd_cart_response) {
                var opd_cart_response_decode = jQuery.parseJSON(opd_cart_response);
                if (opd_cart_response_decode.status == 200) {
                    alert('Services cart item remove successfully.');
                    $('.opd_cart_list').load(' .opd_cart_list');
                }
            }
        });
    }
    ///////////////////////////////////////////////////////////

    ////////////////////////////////////////////////////
    /////////// script for ipd consultations ///////////
    ////////////////////////////////////////////////////
    $('.sub_ward_id').on('change', function() {
        $sub_ward_id = $(this).val();
        get_beds_by_sub_ward_id($sub_ward_id);
    });

    function get_beds_by_sub_ward_id($sub_ward_id) {
        $.ajax({
            url: '/ipd/get_beds_by_sub_ward_id',
            type: "get",
            data: {
                sub_ward_id: $sub_ward_id,
            },
            cache: false,
            success: function(beds_response) {
                $("#bed_id").html(beds_response);
            }
        });
    }
    $('.show_ipd_cart_services').hide();
    $('.package').hide();
    $('#surgical_package_btn').hide();
    $('.surgical_package_form_details').hide();
    $(document).on("click", ".get_ipd_patient_data", function(){
        $('#surgical_package_btn').show();
        $('.ipd_payment').attr('style', 'background-color: #0dcaf0 !important; border-color: #0dcaf0;');
        $('.package').hide();
        $member_code = $(this).attr('data-uhid');
        $ipid = $(this).attr('data-ipid');
	const manualType = $("#ipd_manual_service").attr('data-type');
        let safe_ipid = $ipid.replace(/\//g, "_");
        $("#ipd_manual_service").attr("href", "/ipd/transaction/ipd-manual-service/" +safe_ipid+"/"+manualType);
        remove_all_ipd_session_cart_service_by_session_id();
        get_ipd_patient_data_by_uhid_ipid($member_code, $ipid);
        get_ipd_transaction_details($member_code, $ipid);
        ipd_service_details($member_code, $ipid)
        ipd_package_details($member_code, $ipid)
        ipd_service_details_for_discharge_bill($member_code, $ipid)
        ipd_pharmacy_intra_store_issue_to_patient_items($member_code, $ipid)
    })
    $('#package_btn').click(function(){
        $('.charge').hide();
        $('.package').show();
        // $('.btn_list').hide();
    })
    function remove_all_ipd_session_cart_service_by_session_id() {
        $.ajax({
            url: '/ipd/remove_all_ipd_session_cart_service_by_session_id',
            type: "get",
            cache: false,
            success: function(response_data) {
                $('.ipd_cart_list').load(' .ipd_cart_list');
            }
        });
    }
    $(document).on("click", ".remove_ipd_session_cart", function() {
        $cart_id = $(this).attr('data-cart_id');
        remove_ipd_sesion_cart($cart_id);
    });

    function remove_ipd_sesion_cart($cart_id) {
        $.ajax({
            url: '/ipd/remove_ipd_sesion_cart',
            type: "get",
            data: {
                cart_id: $cart_id,
            },
            cache: false,
            success: function(ipd_cart_response) {
                var ipd_cart_response_decode = jQuery.parseJSON(ipd_cart_response);
                if (ipd_cart_response_decode.status == 200) {
                    alert('Services cart item remove successfully.');
                    $('.ipd_cart_list').load(' .ipd_cart_list');
                }
            }
        });
    }
    function get_ipd_patient_data_by_uhid_ipid($member_code, $ipid) {
        $.ajax({
            url: "/ipd/get_ipd_patient_data_by_uhid_ipid",
            type: "get",
            data: {
                member_code: $member_code,
                ipid: $ipid
            },
            success: function(ipd_data_response) {
                var ipd_data_response_decode = jQuery.parseJSON(ipd_data_response);
                if (ipd_data_response_decode.status == 200) {
                    $('.uhid').val(ipd_data_response_decode.data.uhid);
                    $('.ipid').val(ipd_data_response_decode.data.ipid);
                    $('.ipd_patient_name').val(ipd_data_response_decode.data.patient_name);
                    $('.doctor_name').val(ipd_data_response_decode.data.doctor_name);
                    $('.gender_age').val(ipd_data_response_decode.data.age + ' ' + ipd_data_response_decode.data.gender);
                    $('.ipd_depratment').val(ipd_data_response_decode.data.department);
                    $('.pid_patient_ward').val(ipd_data_response_decode.data.ward);
                    $('.ipd_bed_no').val(ipd_data_response_decode.data.bed_no);
                    $('.ipd_patient_ward_master_id').val(ipd_data_response_decode.data.ward_master_id);
                    $('.ipd_company_id').val(ipd_data_response_decode.data.ipd_company_id);
                    $('.ipd_company_name').val(ipd_data_response_decode.data.ipd_company_name);
                    $('.ipd_cart_uhid').val(ipd_data_response_decode.data.uhid);
                    $('.ipd_cart_ipid').val(ipd_data_response_decode.data.ipid);
                    $('.referred_by_master_id').val(ipd_data_response_decode.data.referred_by_master_id);
                    $('.date_of_admission').val(ipd_data_response_decode.data.created_at);
                    $('.ipd_balance_amount').val(ipd_data_response_decode.data.balance_amt);
                    
                    get_tpa_surgical_packages_by_ipd_tpa_id(ipd_data_response_decode.data.ipd_company_id,ipd_data_response_decode.data.ward_master_id);

                    if(ipd_data_response_decode.data.ipdDiscountFlag==0)
                    {
                        $('.ipd_discount').hide();
                        $('.ipd_discharge_row').hide();
                    }
                    if(ipd_data_response_decode.data.ipdDiscountFlag==1)
                    {
                        $('.ipd_discount').show();
                        $('.ipd_discharge_row').show();
                    }
                }
            }
        });
    }

    function get_ipd_transaction_details($member_code, $ipid) {
        $.ajax({
            url: "/ipd/get_ipd_transaction_details",
            type: "get",
            data: {
                member_code: $member_code,
                ipid: $ipid
            },
            success: function(transaction_response) {

                var transaction_response_decode = jQuery.parseJSON(transaction_response);
                $('.ipd_transaction_details').html(transaction_response_decode.table_data);
                $('.credit_amount').html(transaction_response_decode.credit_amt);
                $('.debit_amount').html(transaction_response_decode.debit_amt);
                $('.discount_amount').html(transaction_response_decode.discount_amt);
                $('.remaining_amount').html(transaction_response_decode.remaining_amt);
                // $('.total_ipd_refund_amt').val(transaction_response_decode.total_refund_amt);
                // $('.ipd_paid_amount').val(transaction_response_decode.ipd_paid_amount);
            }
        });
    }

    function ipd_service_details($member_code, $ipid) {
        $.ajax({
            url: "/ipd/ipd_service_details",
            type: "get",
            data: {
                member_code: $member_code,
                ipid: $ipid
            },
            success: function(return_response) {
                var return_response_decode = jQuery.parseJSON(return_response);
                $('.show_ipd_services').html(return_response_decode.table_data);
            }
        });
    }

    function ipd_package_details($member_code, $ipid) {
        $.ajax({
            url: "/ipd/ipd_package_details",
            type: "get",
            data: {
                member_code: $member_code,
                ipid: $ipid
            },
            success: function(response) {
                
                var return_response_decode = jQuery.parseJSON(response);
                console.log(return_response_decode)
                $('.show_ipd_packages').html(return_response_decode.table_data);
            }
        });
    }
    function ipd_pharmacy_intra_store_issue_to_patient_items($member_code, $ipid) {
        $.ajax({
            url: "/ipd/ipd_pharmacy_intra_store_issue_to_patient_items",
            type: "get",
            data: {
                member_code: $member_code,
                ipid: $ipid
            },
            success: function(return_response) {
                // console.log(return_response)
                var transaction_response_decode = jQuery.parseJSON(return_response);
                $('.ipd_pharamcy_details').html(transaction_response_decode.table_data);
                // $('.pharmacy_charge').val(transaction_response_decode.pharamcy_total_amt);
                // $('.pharmacy_discount').val(transaction_response_decode.pharamcy_total_discount_amt);
               
            }
        });
    }
    /////   get service data by service name
    $('.show_packges').hide();
    $('.pacakge_name').keyup(function() {
        $('.show_packges').show();
        $service_name = $(this).val();
        $uhid = $('.cart_uhid').val();
        $opid = $('.opid').val();
        $ipid = $('.ipid').val();
        $company_id = $('.ipd_company_id').val();
        $ip_ward = $('.ipd_patient_ward_master_id').val();
        $conslt_id = '';
        if ($opid == undefined && $ipid != '') {
            $conslt_id = $ipid;
            $ward = $ip_ward;
            $type = "IPD";
        }
        if ($ipid == undefined && $opid != '') {
            $conslt_id = $opid;
            $type = "OPD";
            $ward = '';
        }
        get_tpa_surgical_packages_by_ipd_tpa_id($company_id, $ip_ward, $service_name);
    });
    function get_tpa_surgical_packages_by_ipd_tpa_id(companyId,ward_master_id, service_name)
    {
        $.ajax({
            url: "/ipd/ipd_tpa_packages",
            type: "get",
            data: {
                companyId: companyId,ward_master_id:ward_master_id, service_name: service_name
            },
            success: function(return_response) {
                console.log(return_response);
                $('.show_packges').html(return_response);
            }
        });
    } 
    
    $(document).on('submit', '.get_ipd_service_cart_by_service_receipt_no', function(event) {
        event.preventDefault();
        $('.show_ipd_cart_services').show();
        $('.update_ipd_service_cart').show();
        $.ajax({
            url: '/ipd/get_ipd_service_cart_by_service_receipt_no',
            method: 'post',
            data: $(this).serialize(),
            success: function(ipd_cart_service) {
                var ipd_cart_service_decode = jQuery.parseJSON(ipd_cart_service);
                if (ipd_cart_service_decode.status == 200) {
                    $('.show_ipd_cart_services').html(ipd_cart_service_decode.table_data);
                }
            }
        });
        return false;
    });

    function ipd_service_details_for_discharge_bill($member_code, $ipid) {
        $.ajax({
            url: "/ipd/ipd_service_details_for_discharge_bill",
            type: "get",
            data: {
                member_code: $member_code,
                ipid: $ipid
            },
            success: function(return_response) {
                // console.log(return_response);
                var return_response_decode = jQuery.parseJSON(return_response);
                $service_net_charge = return_response_decode.total_service_charge - return_response_decode.total_service_discount;
                $ipd_wallet_balance = return_response_decode.ipd_wallet_balance;
                $('.ipd_service_details').html(return_response_decode.table_data);
                $('.hospital_charge').val(return_response_decode.totalHospitalServiceCharge);
                $('.hospital_discount').val(return_response_decode.totalHospitalDiscount);
                $('.pharmacy_charge').val(return_response_decode.totalPharmacyCharge);
                $('.pharmacy_discount').val(return_response_decode.totalPharmacyDiscountAmt);
                $('.package_inclusions').val(return_response_decode.totalIpdPackageAmount);
                $('.package_discount').val(return_response_decode.totalIpdPackageDiscount);
                $('.net_package_amount').val(return_response_decode.totalIpdPackageAmountAfterDiscount);
                $('.service_netcharge').val(return_response_decode.totalNetCharge);
                $('.ipd_paid_amount').val(return_response_decode.totalPaidAmount);
                $('.total_ipd_refund_amt').val(return_response_decode.totalRefundAmount);
                $('.ipd_due_amount').val(return_response_decode.totalDueAmount);
                $('.tpa_approve_amount').val(return_response_decode.totalTpaTrackerApproveAmount);
                if(return_response_decode.totalTpaTrackerApproveAmount==0.00)
                {
                    $('.tpa_approve_amount').hide();
                }
                // if(return_response_decode.company_discount_status==0)
                // {
                //     $('.ipd_discount').hide();
                // }
                // if(return_response_decode.company_discount_status==1)
                // {
                //     $('.ipd_discount').show();
                // }
                
                
                
                // $('.ipd_due_amount').val($ipd_wallet_balance);
            }
        });
    }
    $('.store_balane_in_ipd_payment').on('submit', function(event) {
        event.preventDefault();
        var data = $(this).serialize();

        $.ajax({
            url: '/ipd/store_balane_in_ipd_payment',
            method: 'post',
            data: $(this).serialize(),
            success: function(ipd_transaction_response) {
                // console.log(ipd_transaction_response);
                var ipd_transaction_response_decode = jQuery.parseJSON(ipd_transaction_response);
                if (ipd_transaction_response_decode.status == 200) {
                    var receipt_no = ipd_transaction_response_decode.receipt_no;
                    var ipid = ipd_transaction_response_decode.ipid;
                    alert(ipd_transaction_response_decode.msg);
                    location.reload();
                    if (ipd_transaction_response_decode.receipt_status == 1) {
                        window.open('/ipd/transaction/ipd-payment-receipt/' + receipt_no +'/'+ipid, '_blank');
                    }
                    
                }
                else
                {
                    alert(ipd_transaction_response_decode.msg);
                    location.reload();
                }
            }
        });
        return false;
    });
    ////////////////////////////////////////////////////
    /////////// script for iod services ///////////
    ////////////////////////////////////////////////////
    $('.ipd_service_id').on('change', function() {
        $ipd_service_id = $(this).val();
        $ipd_service_head_id = $('.service_head_id').val();
        $ipd_billing_head_id = $('.billing_head_id').val();
        $ipd_company_id = $('#ipd_company_id').val();
        $ipd_patient_ward_master_id = $('.ipd_patient_ward_master_id').val();
        // alert($ipd_company_id + $ipd_service_id + $ipd_service_head_id + $ipd_billing_head_id + $ipd_patient_ward_master_id);
        get_ipd_service_chages($ipd_company_id, $ipd_service_id, $ipd_service_head_id, $ipd_billing_head_id, $ipd_patient_ward_master_id);
    });

    function get_ipd_service_chages($ipd_company_id, $ipd_service_id, $ipd_service_head_id, $ipd_billing_head_id, $ipd_patient_ward_master_id) {
        $.ajax({
            url: '/ipd/get_ipd_service_chages',
            type: "get",
            data: {
                ipd_service_id: $ipd_service_id,
                ipd_service_head_id: $ipd_service_head_id,
                ipd_billing_head_id: $ipd_billing_head_id,
                ipd_company_id: $ipd_company_id,
                ipd_patient_ward_master_id: $ipd_patient_ward_master_id
            },
            cache: false,
            success: function(ipd_service_chages_response) {
                var ipd_service_chages_response_decode = jQuery.parseJSON(ipd_service_chages_response);
                $("#ipd_service_charge").val(ipd_service_chages_response_decode.service_charge);
            }
        });
    }
    $('#store_ipd_service_data_in_session').on('submit', function(event) {
        event.preventDefault();
        var data = $(this).serialize();
        $.ajax({
            url: '/ipd/store_ipd_service_data_in_session',
            method: 'post',
            data: $(this).serialize(),
            success: function(ipd_service_data_response) {
                var ipd_service_data_response_decode = jQuery.parseJSON(ipd_service_data_response);
                if (ipd_service_data_response_decode.status == 200) {
                    get_success_alert_msg('Services added successfully.');
                    $('.ipd_cart_list').load(' .ipd_cart_list');
                    $(".billing_head_name").val('');
                    $(".billing_head_id").val('');
                    $(".service_head_name").val('');
                    $(".service_head_id").val('');
                    $(".opd_service_charge").val('');
                    $('.ipd_service_charge').val('');
                    $('.net_ipd_service_charge').val('');
                    $("#quantity").val(1);
                    $(".service_name").val('');
                    $(".service_id").val('');
                }
                else
                {
                    get_warning_alert_msg(ipd_service_data_response_decode.msg);
                }
            }
        });
        return false;
    });
    ////////////////////////////////////////////////////
    /////////// script for pharmacy ///////////
    ////////////////////////////////////////////////////
    // script for item master
    $('.sgst').change(function() {
        $sgst = $(this).val();
        $cgst = $('.cgst').val();
        $('.igst').val((+$sgst) + (+$cgst));
    })
    $('.cgst').change(function() {
        $cgst = $(this).val();
        $sgst = $('.sgst').val();
        $('.igst').val((+$sgst) + (+$cgst));
    })
    // $('#ph_add_item').click(function() {
    $(document).on("click", "#ph_add_item", function() {
        // $("#ph_add_item").prop('disabled', true);
        $generic_strength = $('#ph_generic_strength').val();
        $generic_id = $('#ph_generic_id').val();
        if ($generic_strength == '' || $generic_id == '') {
            alert('invalid data');
        } else {
            get_generic_session_data($generic_strength, $generic_id);
        }
    })

    function get_generic_session_data($generic_strength, $generic_id) {
        $.ajax({
            url: '/pharmacy/get_generic_session_data',
            type: "get",
            data: {
                generic_strength: $generic_strength,
                generic_id: $generic_id
            },
            cache: false,
            success: function(generic_session_response) {
                console.log(generic_session_response);
                alert(generic_session_response);
                $('.show_generic_data').load(' .show_generic_data');
                $('#ph_generic_strength').val('');
                $('#ph_generic_id').val('');
                $("#ph_add_item").prop('disabled', false);
            }
        });
    }
    // $.ajax({
    //     url: '/pharmacy/show_generic_session_cart',
    //     type: "get",
    //     cache: false,
    //     success: function(show_generic_session_cart) {
    //         $('.show_generic_data').html(show_generic_session_cart);
    //     }
    // });
    $(document).on("click", ".remove_generic_cart", function() {
        $key = $(this).attr('data-key');
        remove_generic_cart($key);
    });

    function remove_generic_cart($key) {
        $.ajax({
            url: '/pharmacy/remove_generic_cart',
            type: "get",
            data: {
                key: $key,
            },
            cache: false,
            success: function(remove_generic_cart_response) {
                //  alert(remove_generic_cart_response);
                alert('cart item remove successfully.');
                // $(".show_generic_data").load("item-master");
                $('.show_generic_data').load(' .show_generic_data');
            }
        });
    }
    $('.ph_item_name').keyup(function() {
        $item_name = $(this).val();
        //get_item_by_name($item_name);
    })

    function get_item_by_name($item_name) {
        $.ajax({
            url: '/pharmacy/get_item_by_name',
            type: "get",
            data: {
                item_name: $item_name,
            },
            cache: false,
            success: function(get_item_by_name_response) {
                $('#ph_show_item_names').html(get_item_by_name_response);
            }
        });
    }
    ////////////////////////////////////////////////////
    //  pharmacy grn sale
    $('.sale_item_name').keyup(function() {
        $sale_item_name = $(this).val();
        $('.show_items').show();
        get_sale_item_by_item_name($sale_item_name)
    });

    function get_sale_item_by_item_name($sale_item_name) {
        $.ajax({
            url: '/pharmacy/get_sale_item_by_item_name',
            type: "get",
            data: {
                sale_item_name: $sale_item_name,
            },
            cache: false,
            success: function(all_item_response) {
                $('.show_items').html(all_item_response);
                $('.show_items_name').html(all_item_response);
            }
        });
    }
    $('.discount_form').hide();
    $('#ph_discount_amt').change(function() {
        $ph_dis_amt = $(this).val();
        if (true ) {
            $ph_dis_type = $('#ph_discount_type').val();
            $paid_amt = $('.paid_amt').val();
            if ($ph_dis_type == 'percent') {
                $net_dis_amt = $paid_amt * $ph_dis_amt / 100;
            }
            if ($ph_dis_type == 'fixed') {
                $net_dis_amt = $ph_dis_amt;
            }
            //////////   check discount amount is not more then net amount
            if(parseInt($paid_amt) < parseInt($net_dis_amt))
            {
                $(this).val('')
                $('#ph_net_discount_amt').val('');
                $('#after_discount_payable_amt').val('');
                get_warning_alert_msg('Invalid Discount Amount');
            }
            else
            {
                $net_payable_amt = $paid_amt - $net_dis_amt;
                $('#after_discount_payable_amt').val($net_payable_amt.toFixed());
                $('#ph_net_discount_amt').val($net_dis_amt.toFixed());
            }
        } else {
            alert('discount allowed only 10% off.');
            $('#ph_net_discount_amt').val('');
            $('#after_discount_payable_amt').val('');
            $(this).val('');
        }
    });
    $('#ph_discount_type').change(function() {
        $('#ph_discount_amt').val('');
    })
    $('.discount_btn').click(function() {
            $(this).hide();
            $('.discount_form').show();
        })
        /////////////////////////////////////////////////////
        //  pharmacy direct grn purchase
    $(document).on('keyup','.after_bill_discount', function(){
        const total_amt = $('#payable_amount').val();
        const tax_amount = $('#tax_amount').val();
        var tcs_amt = 0;
        if ($('#tcs_percent').prop("checked") == true) {
            tcs_amt = ((total_amt - tax_amount) * (0.10))/100;
            tcs_amt = tcs_amt.toFixed(2);
        }
        
        const discount_amt = $(this).val();
        const net_amt = ((+total_amt) + (+tcs_amt)) - discount_amt;
        $('.grn_total_amt').val(Math.round(net_amt));
        $('#tcs_tax_amt').val(tcs_amt);
    })
    $(document).on('keyup','.other_amount', function(){
        const total_amt = $('#payable_amount').val();
        const tax_amount = $('#tax_amount').val();
        const discount_amt = $('.after_bill_discount').val();
        var tcs_amt = 0;
        if ($('#tcs_percent').prop("checked") == true) {
            tcs_amt = ((total_amt - tax_amount) * (0.10))/100;
            tcs_amt = tcs_amt.toFixed(2);
        }
        const net_amt_after_discount = ((+total_amt) + (+tcs_amt)) - discount_amt;
        const other_amount = $(this).val();
        const net_amt = (+net_amt_after_discount) + (+other_amount);
        $('.grn_total_amt').val(Math.round(net_amt));
        $('#tcs_tax_amt').val(tcs_amt);
    })
    $('#tcs_percent').change(function() {
        const total_amt = $('#payable_amount').val();
        const discount_amt = $('.after_bill_discount').val();
        const other_amount = $('.other_amount').val();
        const tax_amount = $('#tax_amount').val();
        var tcs_amt = 0;
        if ($(this).prop("checked") == false) {
            tcs_amt = 0;
        }
        if ($(this).prop("checked") == true) {
            
            tcs_amt = ((total_amt - tax_amount) * (0.10))/100;
            tcs_amt = tcs_amt.toFixed(2);
        }
        const net_amt_after_discount = ((+total_amt) + (+tcs_amt)) - discount_amt;
        var net_amt = (+net_amt_after_discount) + (+other_amount);
        $('.grn_total_amt').val(Math.round(net_amt));
        $('#tcs_tax_amt').val(tcs_amt);
    })
    $(document).on('keyup','.item_name',function(){
        $item_name = $(this).val();
        const itemFor = $(this).attr('data-itemFor');
        const dataCartId = $(this).attr('data-cart-id');
        if(dataCartId)
        {
            $('.show_items_'+dataCartId).show();
        }
        else
        {
            $('.show_items').show();
        }
        
        get_item_by_item_name($item_name, itemFor, dataCartId)
    })
    // $('.item_name').keyup(function() {
    //     $item_name = $(this).val();
    //     const itemFor = $(this).attr('data-itemFor');
    //     $('.show_items').show();
    //     get_item_by_item_name($item_name, itemFor)
    // });

    function get_item_by_item_name($item_name, itemFor='',dataCartId='') {
        $.ajax({
            url: '/pharmacy/get_item_by_item_name',
            type: "get",
            data: {
                item_name: $item_name,
                itemFor:itemFor,
                dataCartId:dataCartId
            },
            cache: false,
            success: function(all_item_response) {
                
                if(dataCartId)
                {
                    $('.show_items_'+dataCartId).html(all_item_response);
                }
                else
                {
                    $('.show_items').html(all_item_response);
                }
            }
        });
    }
    $('.item_mrp').keyup(function() {
        $item_mrp = $(this).val();
        $item_id = $('.item_id').val();
        if ($item_id == '') {
            alert('please Select Item');
        } else {
            get_item_by_id($item_id, $item_mrp);
        }

    });

    function get_item_by_id($item_id, $item_mrp) {
        $.ajax({
            url: '/pharmacy/get_item_by_id',
            type: "get",
            data: {
                item_mrp: $item_mrp,
                item_id: $item_id
            },
            cache: false,
            success: function(item_row_response) {
                var item_row_response_decode = jQuery.parseJSON(item_row_response);
                $gst_percent = (+item_row_response_decode.data.sgst) + (+item_row_response_decode.data.cgst);
                $gst_amt = ($item_mrp * $gst_percent) / 100;
                $('.sale_tax_amt').val($gst_amt);
                $('.item_sgst').val(item_row_response_decode.data.sgst);
                $('.item_cgst').val(item_row_response_decode.data.cgst);
                $('.item_igst').val(item_row_response_decode.igst);
                $('.item_sale_rs').val($item_mrp);

            }
        });
    }
    $('.item_grn_qty').keyup(function() {
        var item_ptr = $('.item_ptr').val();
        var item_grn_qty = $(this).val();
        var base_price = item_ptr * item_grn_qty;
        var igst = $('.item_igst').val();
        var tax_amt = (base_price * igst) / 100;
        var total_amt = base_price + tax_amt;
        $('.item_base').val(base_price);
        $('.item_tax_amt').val(tax_amt);
        $('.item_amount').val(total_amt);
        // get gst amount
        $item_mrp = $('.item_mrp').val();
        $item_id = $('.item_id').val();
        get_item_by_id($item_id, $item_mrp);
    });
    $('.item_ptr').keyup(function() {
        var item_grn_qty = $('.item_grn_qty').val();
        var item_ptr = $(this).val();
        var base_price = item_ptr * item_grn_qty;
        var igst = $('.item_igst').val();
        var tax_amt = (base_price * igst) / 100;
        var total_amt = base_price + tax_amt;
        $('.item_base').val(base_price);
        $('.item_tax_amt').val(tax_amt);
        $('.item_amount').val(total_amt);
        // get gst amount
        $item_mrp = $('.item_mrp').val();
        $item_id = $('.item_id').val();
        get_item_by_id($item_id, $item_mrp);
    });
    // $('.discount_percent').on('change keyup paste',function(){
    $('.discount_percent').keyup(function() {
        var discount_percent = $(this).val();
        var item_ptr = $('.item_ptr').val();
        var item_grn_qty = $('.item_grn_qty').val();
        var base_price = item_ptr * item_grn_qty; //$('.item_base').val();
        var igst = $('.item_igst').val();
        var item_tax_amt = (base_price * igst) / 100;
        // var item_tax_amt = $('.item_tax_amt').val();
        var item_amt = $('.item_amount').val();
        var discount_price = (base_price * discount_percent) / 100;
        $('.discount_amount').val(discount_price);
        $('.item_tax_amt').val(item_tax_amt - ((item_tax_amt * discount_percent) / 100));
        $('.item_amount').val((base_price - discount_price) + item_tax_amt - ((item_tax_amt * discount_percent) / 100));
        $('.item_base').val(base_price - discount_price);
    })
    $('.discount_amount').keyup(function() {
        var discount_amount = $(this).val();
        var item_ptr = $('.item_ptr').val();
        var item_grn_qty = $('.item_grn_qty').val();
        var base_price = item_ptr * item_grn_qty; //$('.item_base').val();
        var igst = $('.item_igst').val();
        var item_tax_amt = (base_price * igst) / 100;
        var discount_percent = (discount_amount * 100) / base_price;
        var discount_price = discount_amount;
        $('.item_tax_amt').val(item_tax_amt - ((item_tax_amt * discount_percent) / 100));
        $('.item_amount').val((base_price - discount_price) + item_tax_amt - ((item_tax_amt * discount_percent) / 100));
        $('.item_base').val(base_price - discount_price);
        $('.discount_percent').val(discount_percent);
    })
    $('#store_grn_purchase_cart').on('submit', function(event) {
        event.preventDefault();
        var data = $(this).serialize();
        $.ajax({
            url: '/pharmacy/store_grn_purchase_cart',
            method: 'post',
            data: $(this).serialize(),
            success: function(grn_purchase_cart_reponse) {
                get_success_alert_msg(grn_purchase_cart_reponse);
                $('#item_name').val('');
                $('#item_id').val('');
                $('#item_unit').val('');
                $('#item_category').val('');
                $('#batch_no').val('');
                $('#exp_date').val('');
                $('#item_mrp').val('');
                $('#item_sale_rs').val('');
                $('.sale_tax_amt').val('');
                $('.item_sgst').val('');
                $('.item_cgst').val('');
                $('.item_igst').val('');
                $('.item_sale_rs').val('');
                $('#item_grn_qty').val('');
                $('#item_fr_qty').val('');
                $('#item_ptr').val('');
                $('#discount_percent').val('');
                $('#discount_amount').val('');
                $('#item_sgst').val('');
                $('#item_cgst').val('');
                $('#item_igst').val('');
                $('#item_base').val('');
                $('#item_tax_amt').val('');
                $('#item_amount').val('');
                $('.show_cart_item').load(' .show_cart_item');
                $('.show_items').hide();

            }
        });
        return false;
    });
    // $.ajax({
    //     url: '/pharmacy/show_grn_session_cart',
    //     type: "get",
    //     cache: false,
    //     success: function(show_grn_session_cart_response) {
    //         $('.show_cart_item').html(show_grn_session_cart_response);
    //     }
    // });
    // $('.pack_quantity').keyup(function() {
    $(document).on('keyup', '.pack_quantity', function() {
        $batch_id = $('.batch_id').val();
        $batch_no = $('.batch_no').val();
        $item_mrp = $('.item_mrp').val();
        $item_id = $('.item_id').val();
        $quantity = $(this).val();
        $item_unit = $('.item_unit').val();
        $('.loose_quantity').val('');
        $total_amt = $quantity * $item_mrp;
        $('.sale_item_amount').val($total_amt);
        if ($batch_id == '' || $batch_no == '') {
            alert('Please Insert Batch data');
            $(this).val('');
        } else {
            $('.loose_quantity').val($item_unit * $quantity);
            get_batch_quantity_by_batch_id($batch_id, $batch_no, $quantity);
            get_item_by_id($item_id, $total_amt);
        }
    });

    function get_batch_quantity_by_batch_id($batch_id, $batch_no, $quantity) {
        $.ajax({
            url: '/sale/get_batch_quantity_by_batch_id',
            method: 'get',
            data: {
                batch_id: $batch_id,
                batch_no: $batch_no,
                quantity: $quantity
            },
            success: function(return_response) {
                console.log(return_response);
                if (return_response==201) {
                    get_success_alert_msg("Invalid Pack Quantity");
                    $('.pack_quantity').val('');
                    $('.loose_quantity').val('');
                    $('.sale_item_amount').val('');
                }
            }
        });
    }
    $(document).on('keyup','.loose_quantity',function() {
        
        $('.pack_quantity').val('');
        $batch_id = $('.batch_id').val();
        $batch_no = $('.batch_no').val();
        $item_mrp = $('.item_mrp').val();
        $item_unit = $('.item_unit').val();
        $loose_qty = $(this).val();
        $item_id = $('.item_id').val();
        if ($batch_id == '' || $batch_no == '') {
            alert('Please Insert Batch data');
            $(this).val('');
        } else {
            // $loose_price = Math.round($item_mrp/$item_unit);
            $loose_price = $item_mrp / $item_unit;
            $total_amt = $loose_price * $loose_qty;
            $net_amt = $total_amt.toFixed(2);
            $('.sale_item_amount').val($net_amt);
            get_item_by_id($item_id, $net_amt);
            get_loose_qty_by_batch_id($batch_id, $batch_no, $loose_qty)
        }
    });

    function get_loose_qty_by_batch_id($batch_id, $batch_no, $loose_qty) {
        $.ajax({
            url: '/sale/get_loose_qty_by_batch_id',
            method: 'get',
            data: {
                batch_id: $batch_id,
                batch_no: $batch_no,
                loose_qty: $loose_qty
            },
            success: function(return_response) {
                if (return_response==201) {
                    get_success_alert_msg("Invalid Loose Quantity");
                    $('.pack_quantity').val(0);
                    $('.loose_quantity').val(0);
                    $('.sale_item_amount').val(0);
                }

            }
        });
    }
    $('#store_grn_sale_cart').on('submit', function(event) {
        event.preventDefault();
        var data = $(this).serialize();

        $.ajax({
            url: '/sale/store_grn_sale_cart',
            method: 'post',
            data: $(this).serialize(),
            success: function(return_response) {
                $('.show_sale_cart_item').load(' .show_sale_cart_item');
                get_success_alert_msg(return_response);
                $('#sale_item_name').focus();
                $('#sale_item_name').val('');
                $('#item_id').val('');
                $('#item_unit').val('');
                $('#item_category').val('');
                $('#batch_no').val('');
                $('#batch_id').val('');
                $('#exp_date').val('');
                $('#item_mrp').val('');
                $('#pack_quantity').val('');
                $('#loose_quantity').val('');
                $('#discount_percent').val('');
                $('#discount_amount').val('');
                $('#item_sgst').val('');
                $('#item_cgst').val('');
                $('#sale_tax_amt').val('');
                $('#sale_item_amount').val('');

            }
        });
        return false;
    });
    // $.ajax({
    //     url: '/sale/show_sale_session_cart',
    //     type: "get",
    //     cache: false,
    //     success: function(show_sale_session_cart_response) {
    //         $('.show_sale_cart_item').html(show_sale_session_cart_response);
    //     }
    // });
    /////////////////////////////////////////////////////////////////
    /////////////////// script for counter collection //////////////

    $('.ph_number_two_thousend').change(function() {
        $no = $(this).val();
        $total = $no * 2000;
        $('.ph_amount_two_thousend').val($total);
        $system_amt = $('.ph_total_system_amt').val();

        $one_amt = $('.ph_amount_one').val();
        $five_amt = $('.ph_amount_five').val();
        $ten_amt = $('.ph_amount_ten').val();
        $twenty_amt = $('.ph_amount_twenty').val();
        $fifteen_amt = $('.ph_amount_fifteen').val();
        $one_hundred_amt = $('.ph_amount_one_hundred').val();
        $five_hundred_amt = $('.ph_amount_five_hundred').val();
        $two_one_amt = $('.ph_amount_one_thousend').val();
        $two_thousend_amt = $('.ph_amount_two_thousend').val();
        $total_cash_deposit = (+$two_thousend_amt) + (+$two_one_amt) + (+$five_hundred_amt) + (+$one_hundred_amt) + (+$fifteen_amt) + (+$twenty_amt) + (+$ten_amt) + (+$five_amt) + (+$one_amt);
        $('.ph_total_cash_deposit').html($total_cash_deposit);
        $('.ph_total_cash_deposit').val($total_cash_deposit);
        $('.ph_pending_amount').val($system_amt - $total_cash_deposit);
        $('.ph_pending_amount').html($system_amt - $total_cash_deposit);
    });
    $('.ph_number_one_thousend').change(function() {
        $no = $(this).val();
        $total = $no * 1000;
        $('.ph_amount_one_thousend').val($total);
        $system_amt = $('.ph_total_system_amt').val();

        $one_amt = $('.ph_amount_one').val();
        $five_amt = $('.ph_amount_five').val();
        $ten_amt = $('.ph_amount_ten').val();
        $twenty_amt = $('.ph_amount_twenty').val();
        $fifteen_amt = $('.ph_amount_fifteen').val();
        $one_hundred_amt = $('.ph_amount_one_hundred').val();
        $five_hundred_amt = $('.ph_amount_five_hundred').val();
        $two_one_amt = $('.ph_amount_one_thousend').val();
        $two_thousend_amt = $('.ph_amount_two_thousend').val();
        $total_cash_deposit = (+$two_thousend_amt) + (+$two_one_amt) + (+$five_hundred_amt) + (+$one_hundred_amt) + (+$fifteen_amt) + (+$twenty_amt) + (+$ten_amt) + (+$five_amt) + (+$one_amt);
        $('.ph_total_cash_deposit').html($total_cash_deposit);
        $('.ph_total_cash_deposit').val($total_cash_deposit);
        $('.ph_pending_amount').val($system_amt - $total_cash_deposit);
        $('.ph_pending_amount').html($system_amt - $total_cash_deposit);
    });
    $('.ph_number_five_hundred').change(function() {
        $no = $(this).val();
        $total = $no * 500;
        $('.ph_amount_five_hundred').val($total);
        $system_amt = $('.ph_total_system_amt').val();

        $one_amt = $('.ph_amount_one').val();
        $five_amt = $('.ph_amount_five').val();
        $ten_amt = $('.ph_amount_ten').val();
        $twenty_amt = $('.ph_amount_twenty').val();
        $fifteen_amt = $('.ph_amount_fifteen').val();
        $one_hundred_amt = $('.ph_amount_one_hundred').val();
        $five_hundred_amt = $('.ph_amount_five_hundred').val();
        $two_one_amt = $('.ph_amount_one_thousend').val();
        $two_thousend_amt = $('.ph_amount_two_thousend').val();
        $total_cash_deposit = (+$two_thousend_amt) + (+$two_one_amt) + (+$five_hundred_amt) + (+$one_hundred_amt) + (+$fifteen_amt) + (+$twenty_amt) + (+$ten_amt) + (+$five_amt) + (+$one_amt);
        $('.ph_total_cash_deposit').html($total_cash_deposit);
        $('.ph_total_cash_deposit').val($total_cash_deposit);
        $('.ph_pending_amount').val($system_amt - $total_cash_deposit);
        $('.ph_pending_amount').html($system_amt - $total_cash_deposit);
    });
    $('.ph_number_one_hundred').change(function() {
        $no = $(this).val();
        $total = $no * 100;
        $('.ph_amount_one_hundred').val($total);
        $system_amt = $('.ph_total_system_amt').val();

        $one_amt = $('.ph_amount_one').val();
        $five_amt = $('.ph_amount_five').val();
        $ten_amt = $('.ph_amount_ten').val();
        $twenty_amt = $('.ph_amount_twenty').val();
        $fifteen_amt = $('.ph_amount_fifteen').val();
        $one_hundred_amt = $('.ph_amount_one_hundred').val();
        $five_hundred_amt = $('.ph_amount_five_hundred').val();
        $two_one_amt = $('.ph_amount_one_thousend').val();
        $two_thousend_amt = $('.ph_amount_two_thousend').val();
        $total_cash_deposit = (+$two_thousend_amt) + (+$two_one_amt) + (+$five_hundred_amt) + (+$one_hundred_amt) + (+$fifteen_amt) + (+$twenty_amt) + (+$ten_amt) + (+$five_amt) + (+$one_amt);
        $('.ph_total_cash_deposit').html($total_cash_deposit);
        $('.ph_total_cash_deposit').val($total_cash_deposit);
        $('.ph_pending_amount').val($system_amt - $total_cash_deposit);
        $('.ph_pending_amount').html($system_amt - $total_cash_deposit);
    });
    $('.ph_number_fifteen').change(function() {
        $no = $(this).val();
        $total = $no * 50;
        $('.ph_amount_fifteen').val($total);
        $system_amt = $('.ph_total_system_amt').val();

        $one_amt = $('.ph_amount_one').val();
        $five_amt = $('.ph_amount_five').val();
        $ten_amt = $('.ph_amount_ten').val();
        $twenty_amt = $('.ph_amount_twenty').val();
        $fifteen_amt = $('.ph_amount_fifteen').val();
        $one_hundred_amt = $('.ph_amount_one_hundred').val();
        $five_hundred_amt = $('.ph_amount_five_hundred').val();
        $two_one_amt = $('.ph_amount_one_thousend').val();
        $two_thousend_amt = $('.ph_amount_two_thousend').val();
        $total_cash_deposit = (+$two_thousend_amt) + (+$two_one_amt) + (+$five_hundred_amt) + (+$one_hundred_amt) + (+$fifteen_amt) + (+$twenty_amt) + (+$ten_amt) + (+$five_amt) + (+$one_amt);
        $('.ph_total_cash_deposit').html($total_cash_deposit);
        $('.ph_total_cash_deposit').val($total_cash_deposit);
        $('.ph_pending_amount').val($system_amt - $total_cash_deposit);
        $('.ph_pending_amount').html($system_amt - $total_cash_deposit);
    });
    $('.ph_number_twenty').change(function() {
        $no = $(this).val();
        $total = $no * 20;
        $('.ph_amount_twenty').val($total);
        $system_amt = $('.ph_total_system_amt').val();

        $one_amt = $('.ph_amount_one').val();
        $five_amt = $('.ph_amount_five').val();
        $ten_amt = $('.ph_amount_ten').val();
        $twenty_amt = $('.ph_amount_twenty').val();
        $fifteen_amt = $('.ph_amount_fifteen').val();
        $one_hundred_amt = $('.ph_amount_one_hundred').val();
        $five_hundred_amt = $('.ph_amount_five_hundred').val();
        $two_one_amt = $('.ph_amount_one_thousend').val();
        $two_thousend_amt = $('.ph_amount_two_thousend').val();
        $total_cash_deposit = (+$two_thousend_amt) + (+$two_one_amt) + (+$five_hundred_amt) + (+$one_hundred_amt) + (+$fifteen_amt) + (+$twenty_amt) + (+$ten_amt) + (+$five_amt) + (+$one_amt);
        $('.ph_total_cash_deposit').html($total_cash_deposit);
        $('.ph_total_cash_deposit').val($total_cash_deposit);
        $('.ph_pending_amount').val($system_amt - $total_cash_deposit);
        $('.ph_pending_amount').html($system_amt - $total_cash_deposit);
    });
    $('.ph_number_ten').change(function() {
        $no = $(this).val();
        $total = $no * 10;
        $('.ph_amount_ten').val($total);
        $system_amt = $('.ph_total_system_amt').val();

        $one_amt = $('.ph_amount_one').val();
        $five_amt = $('.ph_amount_five').val();
        $ten_amt = $('.ph_amount_ten').val();
        $twenty_amt = $('.ph_amount_twenty').val();
        $fifteen_amt = $('.ph_amount_fifteen').val();
        $one_hundred_amt = $('.ph_amount_one_hundred').val();
        $five_hundred_amt = $('.ph_amount_five_hundred').val();
        $two_one_amt = $('.ph_amount_one_thousend').val();
        $two_thousend_amt = $('.ph_amount_two_thousend').val();
        $total_cash_deposit = (+$two_thousend_amt) + (+$two_one_amt) + (+$five_hundred_amt) + (+$one_hundred_amt) + (+$fifteen_amt) + (+$twenty_amt) + (+$ten_amt) + (+$five_amt) + (+$one_amt);
        $('.ph_total_cash_deposit').html($total_cash_deposit);
        $('.ph_total_cash_deposit').val($total_cash_deposit);
        $('.ph_pending_amount').val($system_amt - $total_cash_deposit);
        $('.ph_pending_amount').html($system_amt - $total_cash_deposit);
    });
    $('.ph_number_five').change(function() {
        $no = $(this).val();
        $total = $no * 5;
        $('.ph_amount_five').val($total);
        $system_amt = $('.ph_total_system_amt').val();

        $one_amt = $('.ph_amount_one').val();
        $five_amt = $('.ph_amount_five').val();
        $ten_amt = $('.ph_amount_ten').val();
        $twenty_amt = $('.ph_amount_twenty').val();
        $fifteen_amt = $('.ph_amount_fifteen').val();
        $one_hundred_amt = $('.ph_amount_one_hundred').val();
        $five_hundred_amt = $('.ph_amount_five_hundred').val();
        $two_one_amt = $('.ph_amount_one_thousend').val();
        $two_thousend_amt = $('.ph_amount_two_thousend').val();
        $total_cash_deposit = (+$two_thousend_amt) + (+$two_one_amt) + (+$five_hundred_amt) + (+$one_hundred_amt) + (+$fifteen_amt) + (+$twenty_amt) + (+$ten_amt) + (+$five_amt) + (+$one_amt);
        $('.ph_total_cash_deposit').html($total_cash_deposit);
        $('.ph_total_cash_deposit').val($total_cash_deposit);
        $('.ph_pending_amount').val($system_amt - $total_cash_deposit);
        $('.ph_pending_amount').html($system_amt - $total_cash_deposit);
    });
    $('.ph_number_one').change(function() {
        $no = $(this).val();
        $total = $no * 1;
        $('.ph_amount_one').val($total);
        $system_amt = $('.ph_total_system_amt').val();

        $one_amt = $('.ph_amount_one').val();
        $five_amt = $('.ph_amount_five').val();
        $ten_amt = $('.ph_amount_ten').val();
        $twenty_amt = $('.ph_amount_twenty').val();
        $fifteen_amt = $('.ph_amount_fifteen').val();
        $one_hundred_amt = $('.ph_amount_one_hundred').val();
        $five_hundred_amt = $('.ph_amount_five_hundred').val();
        $two_one_amt = $('.ph_amount_one_thousend').val();
        $two_thousend_amt = $('.ph_amount_two_thousend').val();
        $total_cash_deposit = (+$two_thousend_amt) + (+$two_one_amt) + (+$five_hundred_amt) + (+$one_hundred_amt) + (+$fifteen_amt) + (+$twenty_amt) + (+$ten_amt) + (+$five_amt) + (+$one_amt);
        $('.ph_total_cash_deposit').html($total_cash_deposit);
        $('.ph_total_cash_deposit').val($total_cash_deposit);
        $('.ph_pending_amount').val($system_amt - $total_cash_deposit);
        $('.ph_pending_amount').html($system_amt - $total_cash_deposit);
    });


    //////////////////////////////////////////////////////////////////////////////
    ///////////////////// script for pharmacy role   ////////////////////////////
    //////////////////////////////////////////////////////////////////////////////
    ////////// script for grn return 

    $('.expire_date').change(function() {
        $grn_vendor = $('.vendor_id').val();
        $grn_rec_no = $('.receipt_no').val();
        $grn_exp = $('.expire_date').val();
        if ($grn_vendor == '') {
            alert('Please Select Vendor');
            $('.expire_date').val('');
        }
        get_grn_item_by_exp_date_or_receipt_no($grn_vendor, $grn_rec_no, $grn_exp);
    });
    $('.receipt_no').keyup(function() {
        $grn_vendor = $('.vendor_id').val();
        $grn_rec_no = $('.receipt_no').val();
        $grn_exp = $('.expire_date').val();
        if ($grn_vendor == '') {
            alert('Please Select Vendor');
            $('.receipt_no').val('');
        }
        get_grn_item_by_exp_date_or_receipt_no($grn_vendor, $grn_rec_no, $grn_exp)
    });

    function get_grn_item_by_exp_date_or_receipt_no($grn_vendor, $grn_rec_no, $grn_exp) {
        $.ajax({
            url: '/pharmacy/get_grn_return_data',
            type: "get",
            data: {
                grn_vendor: $grn_vendor,
                grn_rec_no: $grn_rec_no,
                grn_exp: $grn_exp
            },
            cache: false,
            success: function(get_grn_return_data) {
                    // console.log(get_grn_return_data);
                if (get_grn_return_data == 'data not avaibale') {
                    alert('data not avaibale');
                    $null = '';
                    $('#grn_return_response').html($null);
                } else {
                    $('#grn_return_response').html(get_grn_return_data);
                }
                //$('.show_sale_cart_item').html(show_sale_session_cart_response);
            }
        });
    }
    //////////////////////////////////////
    $('.return_quantity').change(function() {
        $grn_return_total_net_amt = $('#grn_return_total_net_amt').val();
        $grn_return_total_discount_amt = $('#grn_return_total_discount_amt').val();
        $grn_return_total_collect_amt = $('#grn_return_total_collect_amt').val();
        $total_collect_amt = $('#total_collect_amt').val();
        $current_row = $(this).attr('id');
        $return_qty = $(this).val();
        $current_pack_qty = $('.current_p_qty_' + $current_row).val();
        $purchase_pack_qty = $('.purchase_p_qty_' + $current_row).val();
        $item_ptr = $('.item_ptr_' + $current_row).val();
        $discount_percent = $('.discount_percent_' + $current_row).val();
        $igst = $('.igst_' + $current_row).val();
        if (parseInt($current_pack_qty) < $return_qty) {
            alert('invalid quantity');
            $(this).val('0');
        } else {
            $base_price = $item_ptr * $return_qty;
            $discount = ($base_price * $discount_percent) / 100;
            $base_price_after_discount = $base_price - $discount;
            $tax_amt = ($base_price_after_discount * $igst) / 100;
            $item_amount = $base_price_after_discount + $tax_amt;
            ////////// change base price
            $('.base_price_' + $current_row).val($base_price_after_discount);
            $('.base_price_' + $current_row).html($base_price_after_discount);
            ////////// change discount amount
            $('.discount_amt_' + $current_row).val($discount);
            $('.discount_amt_' + $current_row).html($discount);
            ////////// change tax amount
            $('.tax_amt_' + $current_row).val($tax_amt);
            $('.tax_amt_' + $current_row).html($tax_amt);
            ////////// change item amount
            $('.item_amount_' + $current_row).val($item_amount);
            $('.item_amount_' + $current_row).html($item_amount);
            //////////  add amount in total summary
            
            $('#return_quantity_amount_' + $current_row).val($item_amount);
            $('#grn_return_total_net_amt').val((+$grn_return_total_net_amt) + (+$item_amount));
            $('#grn_return_total_discount_amt').val((+$grn_return_total_discount_amt) + (+$discount));
            $('#grn_return_total_collect_amt').val((+$grn_return_total_collect_amt) + (+$item_amount.toFixed()));
        }
    });
    $('.fr_return_quantity').change(function() {
        $current_row = $(this).attr('id');
        $fr_return_quantity = $(this).val();
        $purchase_p_fr_qty = $('.purchase_p_fr_qty_' + $current_row).val();
        if (parseInt($purchase_p_fr_qty) < $fr_return_quantity) {
            alert('invalid quantity');
            $(this).val('0');
        }
    });
    ////////// script for sale return
    $('.return_loose_qty').change(function() {
        $current_row = $(this).attr('id');
        $return_loose_qty = $(this).val();
        $loose_qty = $('.sale_return_loose_qty_' + $current_row).val();
        $item_unit = $('.sale_return_item_unit_' + $current_row).val();
        $item_mrp = $('.sale_return_item_mrp_' + $current_row).val();
        $discount_type = $('.sale_return_discount_type_' + $current_row).val();
        $discount_type_amt = $('.sale_return_dis_type_amt_' + $current_row).val();
        $item_cgst = $('.sale_return_cgst_' + $current_row).val();
        $item_sgst = $('.sale_return_sgst_' + $current_row).val();
        ///////////////////////////////////////////////////////
        $gross_amt = $('#sale_return_gross_amt').val();
        $total_tax_amt = $('#sale_return_tax_amt').val();
        $total_amt = $('#sale_return_total_amt').val();
        if (parseInt($loose_qty) < $return_loose_qty) {
            alert('invalid quantity');
            $(this).val('0');
        } else {
            $igst = (+$item_cgst) + (+$item_sgst);
            $loose_qty_price = $item_mrp / $item_unit;
            $sale_return_amt = $return_loose_qty * $loose_qty_price;
            $tax_amt = (($sale_return_amt * $igst) / 100);
            $amt_after_tax = ($sale_return_amt - $tax_amt).toFixed(2);

            $discount_amt = 0;
            if ($discount_type == 'percent') {
                $discount_amt = $sale_return_amt * $discount_type_amt / 100;
            }
            if ($discount_type == 'fixed') {
                $discount_amt = $sale_return_amt * $discount_type_amt / 100;
            }
            $sale_return_amt_after_discount = $sale_return_amt - $discount_amt;
            $total_gross_amt = (+$gross_amt) + (+$sale_return_amt_after_discount);

            // var total_sale_return_amt = 0;
            // $('.sale_return_total_amount').each(function(){
            //     total_sale_return_amt += parseFloat($(this).val());
            // });

            

            $('.sale_return_discount_amt_' + $current_row).html($discount_amt.toFixed(2));
            $('.sale_return_discount_amount_' + $current_row).val($discount_amt.toFixed(2));
            $('.sale_return_tax_amt_' + $current_row).html($tax_amt.toFixed(2));
            $('.sale_return_tax_amt_' + $current_row).val($tax_amt.toFixed(2));
            $('.sale_return_qty_amount_' + $current_row).html($sale_return_amt.toFixed(2));
            $('.sale_return_qty_amount_' + $current_row).val($sale_return_amt.toFixed(2));
            
            $('#sale_return_tax_amt').val((+$total_tax_amt) + (+$tax_amt.toFixed(2)));
            

            var total_sale_return_amt = 0;
            $(".sale_return_total_amount").each(function(){
                if($(this).val() !== "")
                total_sale_return_amt += parseInt($(this).val(), 10);   
            });
            var total_sale_return_tax_amt = 0;
            $(".sale_return_total_tax_amount").each(function(){
                if($(this).val() !== "")
                total_sale_return_tax_amt += parseInt($(this).val(), 10);   
            });
            var total_return_total_discount_amount = 0;
            $(".sale_return_total_discount_amount").each(function(){
                if($(this).val() !== "")
                total_return_total_discount_amount += parseInt($(this).val(), 10);   
            });
            $('#sale_return_gross_amt').val(total_sale_return_amt.toFixed(2));
            $('#sale_return_discount_amt').val(total_return_total_discount_amount.toFixed(2));

            $('#sale_return_total_amt').val(((+total_sale_return_amt) + (+total_sale_return_tax_amt) - total_return_total_discount_amount).toFixed(2));
        }
    });
    //////////  pharmacy => transaction => intra store  //////////
    ////////////////////////////////////////////////////
    //  pharmacy grn sale
    $('.batch_item_name').keyup(function() {
        $('.show_batch_items').show();
        $sale_item_name = $(this).val();
        get_batch_item_by_name($sale_item_name)
    });

    function get_batch_item_by_name($sale_item_name) {
        $.ajax({
            url: '/pharmacy/get_batch_item_by_name',
            type: "get",
            data: {
                sale_item_name: $sale_item_name,
            },
            cache: false,
            success: function(all_item_response) {
                $('.show_batch_items').html(all_item_response);
            }
        });
    }
    $(document).on("click", ".get_batch_data", function() {
        $('.show_batch_items').hide();
        $batch_id = $(this).attr('data-id');
        $item_id = $(this).attr('data-item_id');
        $item_name = $(this).attr('data-item_name');
        $item_batch_no = $(this).attr('data-item_batch_no');
        $item_unit = $(this).attr('data-item_unit');
        $item_category = $(this).attr('data-item_category');
        $item_mrp = $(this).attr('data-item_mrp');
        $item_sale_rs = $(this).attr('data-item_sale_rs');
        $item_sys_qty = $(this).attr('data-item_sys_qty');
        $item_loose_qty = $(this).attr('data-item_loose_qty');
        $item_expiry_date = $(this).attr('data-item_expiry_date');
        $item_ptr = $(this).attr('data-item_ptr');
        $('.category').val($item_category);
        $('.unit').val($item_unit);
        $('.sys_qty').val($item_loose_qty);
        $('.mrp').val($item_mrp);
        $('.ptr').val($item_ptr);
        $('.exp_date').val($item_expiry_date);
        $('.batch_no').val($item_batch_no);
        $('.batch_item_id').val($item_id);
        $('.batch_item_name').val($item_name);
    });
    $(document).on('change','#ward_master_id', function(){
        var request_id = $(this).val();
        var post_url = $(this).attr('data-url');
        var response_class = 'sub_ward_id';
        get_global_dependence_dorpdown_by_request_id(request_id, post_url, response_class);
    })
    /////////////// hospital dependency dropdown ///////////////
    $(document).on('change', '.billing_head_id', function() {
        var request_id = $(this).val();
        var post_url = '../../opd/get_service_heads_by_billing_head_id';
        var response_class = 'service_head_id';
        get_global_dependence_dorpdown_by_request_id(request_id, post_url, response_class);
    });
    $(document).on('change', '.service_head_id', function() {
        var request_id = $(this).val();
        var post_url = '../../opd/get_service_masters_by_service_head_id';
        var response_class = 'service_master_id';
        get_global_dependence_dorpdown_by_request_id(request_id, post_url, response_class);
    });
    /////////////// global post function for dependency dropdown ///////////////
    function get_global_dependence_dorpdown_by_request_id(request_id, post_url, response_class) {
        var token = $('meta[name="csrf-token"]').attr('content');
        $.ajax({
            url: post_url,
            method: 'get',
            data: { _token: token, request_id: request_id },
            success: function(return_response) {
                // console.log(return_response);
                $('.' + response_class).html(return_response);
            }
        });
        return false;
    }
});







$("#rowAdder").click(function () {
    newRowAdd =
        '<div id="row"> <div class="input-group m-3">' +
        '<div class="input-group-prepend">' +
        '<button class="btn btn-danger" id="DeleteRow" type="button">' +
        '<i class="bi bi-trash"></i> Delete</button> </div>' +
        '<input type="text" class="form-control caseId" name="caseId[]"  id="caseId" required> </div> </div>';

    $('#newinput').append(newRowAdd);
});
$("body").on("click", "#DeleteRow", function () {
    $(this).parents("#row").remove();
})













