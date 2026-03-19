$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
$(document).ready(function() {
    // $('#editor').wysiwyg();
    $('#lab_report_type_memo').hide();
    $(document).on('change','#lab_report_type_id', function(){
        var lar_rep_type = $(this).val();
        if(lar_rep_type==2)
        {
            $('#lab_report_type_memo').show();
        }
        else
        {
            $('#lab_report_type_memo').hide();
        }
    })
    ///////////////////////////////////////////////
    ////////// query for sample collection ////////
    ///////////////////////////////////////////////
    $('.sample_status').on('change', function() {
        $status = $(this).val();
        $req_id = $(this).attr('data-req_id');
        $receipt_no = $(this).attr('data-receipt_no');
        $order_id = $(this).attr('data-order_id');
        if ($status == 'cancel') {
            $('#sample_collection_model').modal('show');
            $('#sample_collecion_req_id').val($req_id);
            $('#sample_collecion_order_id').val($order_id);
            $('#sample_collecion_receipt_no').val($receipt_no);
        }
    });
    ///////////////////////////////////////////////
    ////////// query for lab test ////////
    ///////////////////////////////////////////////
    ////////// get service by service head id
    $('.service_head_id').change(function() {
        $service_head_id = $(this).val();
        get_service_by_service_head_id($service_head_id);
    });

    function get_service_by_service_head_id($service_head_id) {
        $.ajax({
            url: '/laboratory/get_service_by_service_head_id',
            type: "get",
            data: {
                service_head_id: $service_head_id,
            },
            cache: false,
            success: function(return_response) {
                $('.service_master_id').html(return_response);
            }
        });
    }
    //////////  query for insert lab details
    $('#add_test_details').click(function(e) {
        e.preventDefault();
        var test_code = $('#test_code').val();
        var normal_value = $('#normal_value').val();
        var normal_value_detail = $('#normal_value_detail').val();
        var gender_id = $('#gender_id').val();
        var panic_value_lower = $('#panic_value_lower').val();
        var panic_value_higher = $('#panic_value_higher').val();
        var age_from_number = $('#age_from_number').val();
        var age_from_month_year_days = $('#age_from_month_year_days').val();
        var age_to_number = $('#age_to_number').val();
        var age_to_month_year_days = $('#age_to_month_year_days').val();
        var token = $('#token').val();
        $.ajax({
            type: 'POST',
            url: "/store-lab-test-details",
            data: { _token: token, test_code: test_code, normal_value: normal_value, normal_value: normal_value, normal_value_detail: normal_value_detail, gender_id: gender_id, panic_value_lower: panic_value_lower, panic_value_higher: panic_value_higher, age_from_number: age_from_number, age_from_month_year_days: age_from_month_year_days, age_to_number: age_to_number, age_to_month_year_days: age_to_month_year_days },
            success: function(return_response) {
                console.log(return_response);
                var decode_return_response = jQuery.parseJSON(return_response);
                if (decode_return_response.status == 200) {
                    $('#normal_value').val('');
                    $('#normal_value_detail').val('');
                    $('#gender_id').val('');
                    $('#panic_value_lower').val('');
                    $('#panic_value_higher').val('');
                    $('#age_from_number').val('');
                    $('#age_from_month_year_days').val('');
                    $('#age_to_number').val('');
                    $('#age_to_month_year_days').val('');
                    alert('Data Added Successfully.');
                    show_test_item();
                }
            }
        });
    });
    //////////  query for show lab demo details
    function show_test_item() {
        const testCode = $('#test_code').val();
        $.ajax({
            type: 'get',
            url: "/show_demo_test_details",
            data: {  testCode: testCode },
            success: function(lab_demo_details) {
                var decode_lab_demo_details = jQuery.parseJSON(lab_demo_details);
                $('#show_lab_demo_detail').html(decode_lab_demo_details.test_details);
                $('#show_lab_demo_remarks').html(decode_lab_demo_details.test_remarks);
                $('#show_lab_demo_services').html(decode_lab_demo_details.test_services);
                $('.show_lab_demo_detail').load(' .show_lab_demo_detail');
            }
        });
    }
    show_test_item();
    ////////// query for remove from lab demo item
    $(document).on("click", ".test_detail_id", function() {
        // $('.test_detail_id').click(function() {
            
        $id = $(this).attr('data-id');
        remove_demo_test_item($id);
    })

    function remove_demo_test_item($id) {
        var token = $('#token').val();
        $.ajax({
            type: 'POST',
            url: "/remove-lab-test-item",
            data: { _token: token, id: $id },
            success: function(return_response) {
                console.log(return_response);
                alert('Item remove Successfully.');
                show_test_item();
            }
        });
    }
    //////////  query for insert lab details
    $('#add_test_remark').click(function(e) {
        e.preventDefault();
        var test_code = $('#test_code').val();
        var test_remarks = $('#test_remarks').val();
        var token = $('#token').val();
        if(test_remarks=='')
        {
            get_warning_alert_msg('Remarks Field are required')
        }
        else
        {
            $.ajax({
                type: 'POST',
                url: "/store-lab-test-remark",
                data: { _token: token, test_code: test_code, test_remarks: test_remarks },
                success: function(return_response) {
                    var decode_return_response = jQuery.parseJSON(return_response);
                    if (decode_return_response.status == 200) {
                        $('#test_remarks').val('');
                        get_success_alert_msg('Data Added Successfully.');
                        show_test_item();
                    }
                }
            });
        }
        
    });
    $(document).on("click", ".test_remark_id", function() {
        $id = $(this).attr('data-id');
        remove_demo_test_remark($id);
    })

    function remove_demo_test_remark($id) {
        var token = $('#token').val();
        $.ajax({
            type: 'POST',
            url: "/remove-lab-test-remark",
            data: { _token: token, id: $id },
            success: function(return_response) {
                alert('Item remove Successfully.');
                show_test_item();
            }
        });
    }
    //////////  query for insert lab test service
    $('#add_test_services').click(function(e) {
        e.preventDefault();
        var test_code = $('#test_code').val();
        var service_head_id = $('#service_head_id').val();
        var service_master_id = $('#service_master_id').val();
        var token = $('#token').val();
        if(service_head_id=='' || service_master_id=='')
        {
            get_warning_alert_msg('Please Select Service Head & Service Master');
        }
        else
        {
            $.ajax({
                type: 'POST',
                url: "/store-lab-test-services",
                data: { _token: token, test_code: test_code, service_head_id: service_head_id, service_master_id: service_master_id },
                success: function(return_response) {
                    var decode_return_response = jQuery.parseJSON(return_response);
                    if (decode_return_response.status == 200) {
                        $('#service_head_id').val('');
                        $('#service_master_id').val('');
                        get_success_alert_msg(decode_return_response.msg);
                        show_test_item();
                    }
                    else
                    {
                        get_warning_alert_msg(decode_return_response.msg);
                        $('#service_head_id').val('');
                        $('#service_master_id').val('');
                        show_test_item();
                    }
                }
            });
        }
    });
    $(document).on("click", ".test_service_id", function() {
        $id = $(this).attr('data-id');
        remove_demo_test_services($id);
    })

    function remove_demo_test_services($id) {
        var token = $('#token').val();
        $.ajax({
            type: 'POST',
            url: "/remove-demo-test-services",
            data: { _token: token, id: $id },
            success: function(return_response) {
                alert('Item remove Successfully.');
                show_test_item();
            }
        });
    }
    ///////////////////////////////////////////////
    ////////// query for lab formula ////////
    ///////////////////////////////////////////////
    $('#test_name').change(function() {
        $test_name = $(this).val();
        $formula_name = $('#formula_name').val();
        $('#formula_name').val($formula_name + ' ' + $test_name);
        $(this).val('');
    })
    $('#operator_sign').change(function() {
        $operator_sign = $(this).val();
        $formula_name = $('#formula_name').val();
        $('#formula_name').val($formula_name + ' ' + $operator_sign);
        $(this).val('');
    })
    $('#formula_value').change(function() {
            $formula_value = $(this).val();
            $formula_name = $('#formula_name').val();
            $('#formula_name').val($formula_name + ' ' + $formula_value);
            $(this).val('');
        })
        ///////////////////////////////////////////////
        ////////// query for lab reports ////////
        ///////////////////////////////////////////////
    $('.check_date').change(function() {
        var get_current_date = $(this).val();
        var get_lab_type = $('.lab_type').val();
        var get_service_type = $('.service_type').val();
        var get_service_head_id = $('.service_department').val();
        var get_service_status = $('.service_status').val();
        get_verified_sample_collections_by_service_head(get_current_date, get_lab_type, get_service_type, get_service_head_id, get_service_status);
    });
    $('.service_type').change(function() {
        var get_current_date = $('.check_date').val();
        var get_lab_type = $('.lab_type').val();
        var get_service_type = $(this).val();
        var get_service_head_id = $('.service_department').val();
        var get_service_status = $('.service_status').val();
        get_verified_sample_collections_by_service_head(get_current_date, get_lab_type, get_service_type, get_service_head_id, get_service_status);
    });
    
    $('.service_department').change(function() {
        var get_current_date = $('.check_date').val();
        var get_lab_type = $('.lab_type').val();
        var get_service_type = $('.service_type').val();
        var get_service_head_id = $(this).val();
        var get_service_status = $('.service_status').val();
        get_verified_sample_collections_by_service_head(get_current_date, get_lab_type, get_service_type, get_service_head_id, get_service_status);
    });
    $('.service_status').change(function() {
        var get_current_date = $('.check_date').val();
        var get_lab_type = $('.lab_type').val();
        var get_service_type = $('.service_type').val();
        var get_service_head_id = $('.service_department').val();
        var get_service_status = $(this).val();
        get_verified_sample_collections_by_service_head(get_current_date, get_lab_type, get_service_type, get_service_head_id, get_service_status);
    });

    function get_verified_sample_collections_by_service_head(get_current_date, get_lab_type, get_service_type, get_service_head_id, get_service_status) {
        if (get_service_head_id == '') {
            alert('Please select Department.');
        } else {
            $.ajax({
                url: '/laboratory/get_verified_sample_collections_by_service_head',
                type: "get",
                data: {
                    get_current_date: get_current_date,
                    get_lab_type: get_lab_type,
                    get_service_type: get_service_type,
                    get_service_head_id: get_service_head_id,
                    get_service_status: get_service_status
                },
                cache: false,
                success: function(return_response) {
                    // console.log(return_response);
                    $('.lab_response_data').html(return_response);
                }
            });
        }
    }
    $('.test_id').change(function() {
        if (this.checked) {
            $current_row = $(this).attr('data-current_row');
            $("#test_result_" + $current_row).prop('required', true);
            // $("#test_comment_" + $current_row).prop('required', true);
        }
    })
    $(document).on('click','.lab_test_model',function(){
        var testID = $(this).attr('data-test_id');
        var testCode = $(this).attr('data-test_code');
        var service_master_code = $(this).attr('data-service_master_code');
        var testMemo = $(this).attr('data-test_memo');
        CKEDITOR.instances.editor.setData(testMemo);
        $('.testMemo').val(testMemo); 
        $('#testID').val(testID);
        $('#service_master_code').val(service_master_code);
        $('#testCode').val(testCode);
    })
    $('#update_lab_memo_by_code_id').on('submit', function(event) {
        event.preventDefault();
        var data = $(this).serialize();
        $.ajax({
            url: '/laboratory/update_lab_memo_by_code_id',
            method: 'post',
            data: $(this).serialize(),
            success: function(return_response) {
                console.log(return_response);
                // get_success_alert_msg(return_response);
                // $('#template_model').modal('hide');
            }
        });
        return false;
    });
    $('.lab_print_btn').click(function() {
        let request_id = $(this).attr('data-request_id');
        let timestamp = $(this).attr('data-timestamp');
        
        let new_req_id = request_id.replaceAll('/','_');
        let request_data = {
            new_req_id: new_req_id,
        };
        var checkedData = [];
        $('input.checkbox_rows:checkbox:checked').each(function () {
            // checkedData.push($(this).val());
            checkedData.push($(this).attr('data-newTestCode'));
        });
        checkedData = checkedData.toString();
        checkedData = checkedData.replaceAll('/','');
        checkedData = checkedData.replaceAll(',','_');
        // let page_url = new_req_id + '/lab-report-invoice/'+timestamp+'/'+checkedData;

        let page_url = new_req_id + '/lab-invoice/'+timestamp+'/'+checkedData;
        global_print_function_for_lab_open_in_new_widow(request_data, page_url);
    })
    $('.labReportInvoice').click(function() {
        var checkedData = [];
        $('input.checkbox_rows:checkbox:checked').each(function () {
            checkedData.push($(this).val());
        });
        checkedData = checkedData.toString();
        checkedData = checkedData.replaceAll('/','-');
        checkedData = checkedData.replaceAll(',','_');
        let request_id = $(this).attr('data-request_id');
        let timestamp = $(this).attr('data-timestamp');
        let lab_reportId = $(this).attr('data-lab_reportId');
        
        let new_req_id = request_id.replaceAll('/','_');
        let request_data = {
            new_req_id: new_req_id,
        };
        let page_url = new_req_id + '/lab-report-invoice/'+timestamp+'/'+checkedData;
        
        global_print_function_for_lab_open_in_new_widow(request_data, page_url);
    })
    
    ///////////////////////////////////////////////
    /////// query for report repoarting ////////
    ///////////////////////////////////////////////
    $(document).on('click','.cancel_lab_repoarting', function(){
        $('#cancel_lab_repoarting').modal('show');

})
    ///////////////////////////////////////////////
    /////// query for report authorization ////////
    ///////////////////////////////////////////////
    $(document).on('click','.cancel_authorized_test', function(){
            $('#cancel_authorized_test').modal('show');
    
    })
        ////////////////////////////////////////////////////////////////
        /////////////    global function for lab   //////////////
        ///////////////////////////////////////////////////////////////

    $(document).on('keyup','.lab_input_value', function(){
        let rowval = $(this).val();
        let rowID = $(this).attr('data-rowID');
        let miniRange = $('#mini_range_'+rowID).val();
        let maxRange = $('#max_range_'+rowID).val();
        if(rowval<miniRange || rowval>maxRange)
        {
            $(this).css({"color":"red","font-weight": "bold"});
        }
        else
        {
            $(this).css({"color":"black", "font-weight": "normal"});
        }        
    })
    function global_print_function_for_lab_open_in_new_widow(request_data, page_url) {
        window.open(page_url, 'mywindow', 'location=0,status=0,scrollbars=0,width=1000,height=600');
    }
})