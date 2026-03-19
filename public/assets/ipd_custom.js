$(document).ready(function() {
    //////////  search for opd table rows    //////////
    $('.search_ipd_uhid').keyup(function() {
        $search_ipd_uhid = $(this).val();
        $search_ipd_ipid = $('.search_ipd_ipid').val();
        $search_ipd_patient = $('.search_ipd_patient').val();
        $search_ipd_company = $('.search_ipd_company').val();
        $search_ipd_department = $('.search_ipd_department').val();
        $search_ipd_bedno = $('.search_ipd_bedno').val();
        $search_ipd_created_at = $('.search_ipd_created_at').val();
        get_result_for_ipd_table_search($search_ipd_uhid, $search_ipd_ipid, $search_ipd_patient, $search_ipd_company, $search_ipd_department, $search_ipd_bedno, $search_ipd_created_at);
    });
    $('.search_ipd_ipid').keyup(function() {
        $search_ipd_uhid = $('.search_ipd_uhid').val();
        $search_ipd_ipid = $(this).val();
        $search_ipd_patient = $('.search_ipd_patient').val();
        $search_ipd_company = $('.search_ipd_company').val();
        $search_ipd_department = $('.search_ipd_department').val();
        $search_ipd_bedno = $('.search_ipd_bedno').val();
        $search_ipd_created_at = $('.search_ipd_created_at').val();
        get_result_for_ipd_table_search($search_ipd_uhid, $search_ipd_ipid, $search_ipd_patient, $search_ipd_company, $search_ipd_department, $search_ipd_bedno, $search_ipd_created_at);
    });
    $('.search_ipd_patient').keyup(function() {
        $search_ipd_uhid = $('.search_ipd_uhid').val();
        $search_ipd_ipid = $('.search_ipd_ipid').val();
        $search_ipd_patient = $(this).val();
        $search_ipd_company = $('.search_ipd_company').val();
        $search_ipd_department = $('.search_ipd_department').val();
        $search_ipd_bedno = $('.search_ipd_bedno').val();
        $search_ipd_created_at = $('.search_ipd_created_at').val();
        get_result_for_ipd_table_search($search_ipd_uhid, $search_ipd_ipid, $search_ipd_patient, $search_ipd_company, $search_ipd_department, $search_ipd_bedno, $search_ipd_created_at);
    });
    $('.search_ipd_company').keyup(function() {
        $search_ipd_uhid = $('.search_ipd_uhid').val();
        $search_ipd_ipid = $('.search_ipd_ipid').val();
        $search_ipd_patient = $('.search_ipd_patient').val();
        $search_ipd_company = $(this).val();
        $search_ipd_department = $('.search_ipd_department').val();
        $search_ipd_bedno = $('.search_ipd_bedno').val();
        $search_ipd_created_at = $('.search_ipd_created_at').val();
        get_result_for_ipd_table_search($search_ipd_uhid, $search_ipd_ipid, $search_ipd_patient, $search_ipd_company, $search_ipd_department, $search_ipd_bedno, $search_ipd_created_at);
    });
    $('.search_ipd_department').keyup(function() {
        $search_ipd_uhid = $('.search_ipd_uhid').val();
        $search_ipd_ipid = $('.search_ipd_ipid').val();
        $search_ipd_patient = $('.search_ipd_patient').val();
        $search_ipd_company = $('.search_ipd_company').val();
        $search_ipd_department = $(this).val();
        $search_ipd_bedno = $('.search_ipd_bedno').val();
        $search_ipd_created_at = $('.search_ipd_created_at').val();
        get_result_for_ipd_table_search($search_ipd_uhid, $search_ipd_ipid, $search_ipd_patient, $search_ipd_company, $search_ipd_department, $search_ipd_bedno, $search_ipd_created_at);
    });
    $('.search_ipd_bedno').keyup(function() {
        $search_ipd_uhid = $('.search_ipd_uhid').val();
        $search_ipd_ipid = $('.search_ipd_ipid').val();
        $search_ipd_patient = $('.search_ipd_patient').val();
        $search_ipd_company = $('.search_ipd_company').val();
        $search_ipd_department = $('.search_ipd_department').val();
        $search_ipd_bedno = $(this).val();
        $search_ipd_created_at = $('.search_ipd_created_at').val();
        get_result_for_ipd_table_search($search_ipd_uhid, $search_ipd_ipid, $search_ipd_patient, $search_ipd_company, $search_ipd_department, $search_ipd_bedno, $search_ipd_created_at);
    });
    $('.search_ipd_created_at').keyup(function() {
        $search_ipd_uhid = $('.search_ipd_uhid').val();
        $search_ipd_ipid = $('.search_ipd_ipid').val();
        $search_ipd_patient = $('.search_ipd_patient').val();
        $search_ipd_company = $('.search_ipd_company').val();
        $search_ipd_department = $('.search_ipd_department').val();
        $search_ipd_bedno = $('.search_ipd_bedno').val();
        $search_ipd_created_at = $(this).val();
        get_result_for_ipd_table_search($search_ipd_uhid, $search_ipd_ipid, $search_ipd_patient, $search_ipd_company, $search_ipd_department, $search_ipd_bedno, $search_ipd_created_at);
    });

    function get_result_for_ipd_table_search($search_ipd_uhid, $search_ipd_ipid, $search_ipd_patient, $search_ipd_company, $search_ipd_department, $search_ipd_bedno, $search_ipd_created_at) {
        $.ajax({
            url: "/ipd/get_result_for_ipd_table_search",
            type: "get",
            data: {
                search_ipd_uhid: $search_ipd_uhid,
                search_ipd_ipid: $search_ipd_ipid,
                search_ipd_patient: $search_ipd_patient,
                search_ipd_company: $search_ipd_company,
                search_ipd_department: $search_ipd_department,
                search_ipd_bedno: $search_ipd_bedno,
                search_ipd_created_at: $search_ipd_created_at
            },
            success: function(return_response) {
                $('.ipd_table_response_data').html(return_response);
            }
        });
    }
    // start script for ipd manual service //
    $(document).on("input", "#charge, #quantity", function () {
        let charge = parseFloat($("#charge").val()) || 0;
        let qty = parseFloat($("#quantity").val()) || 1;
        $("#net_charge").val(charge * qty);
    });

    loadServices();

     // On form submit
    $("#store_ipd_manual_service").on("submit", function (e) {
        e.preventDefault(); // stop normal form submission

        // Custom validation for live selects
        if (!$("#billing_head_id").val()) {
            get_warning_alert_msg("Please select Billing Head!");
            return;
        }
        if (!$("#service_head_id").val()) {
            get_warning_alert_msg("Please select Service Head!");
            return;
        }
        if (!$("#service_name").val().trim()) {
            get_warning_alert_msg("Please enter Service Name!");
            return;
        }
        if (!$("#doctor_code").val()) {
            get_warning_alert_msg("Please select Doctor!");
            return;
        }
        if (!$("#charge").val()) {
            get_warning_alert_msg("Please enter Charge!");
            return;
        }
        if (!$("#quantity").val()) {
            get_warning_alert_msg("Please enter Quantity!");
            return;
        }

        let backDate = $("#date").length ? $("#date").val() : null;

        // Get form values
        let service = {
            billing_head_id: $("#billing_head_id").val(),
            billing_head_name: $("#billing_head_id option:selected").text(),
            service_head_id: $("#service_head_id").val(),
            service_head_name: $("#service_head_id option:selected").text(),
            service_code: $("#service_code").val(),
	        service_name: $("#service_name").val(),
            doctor_code: $("#doctor_code").val(),
            doctor_name: $("#doctor_code option:selected").text(),
            charge: $("#charge").val(),
            quantity: $("#quantity").val(),
            net_charge: $("#net_charge").val()
        };
        // Add back_date if applicable
        if (backDate) {
            service.back_date = backDate;
        }
        console.log(service);

        // Get current data from localStorage (or empty array)
        let services = JSON.parse(localStorage.getItem("ipd_services")) || [];

        // Add new service
        services.push(service);

        // Save back to localStorage
        localStorage.setItem("ipd_services", JSON.stringify(services));

        // Refresh UI
        loadServices();

        // Reset form
        get_success_alert_msg('Item Added Successfully!')
        this.reset();
        $("#billing_head_id").val("").trigger("change");
        $("#service_head_id").val("").trigger("change");
        $("#doctor_code").val("").trigger("change");
        $("#quantity").val(1);
        resetSearchableSelect("#billing_head_id");
        resetSearchableSelect("#service_head_id");
        resetSearchableSelect("#doctor_code");
    });

    function resetSearchableSelect(selector) {
        let $select = $(selector);
        $select.val(""); // clear hidden <select>

        // Find the plugin UI
        let $ui = $select.next(".searchable-select");

        // Get the placeholder text from the first option
        let placeholder = $select.find("option:first").text();

        // Reset visible text
        $ui.find(".searchable-select-holder").text(placeholder);

        // Reset selected class
        $ui.find(".searchable-select-item").removeClass("selected");
        $ui.find(".searchable-select-item[data-value='']").addClass("selected");
    }


    function loadServices() {
        let services = JSON.parse(localStorage.getItem("ipd_services")) || [];

        // Check if any service has a back_date
        let hasBackDate = services.some(s => s.back_date);

        let html = `<table class="table table-striped table-hover full-width">
            <thead>
                <tr class="theade_tr_style">
                    <th>Billing Head</th>
                    <th>Service Head</th>
                    <th>Service</th>
		            <th>Service Code</th>
                    <th>Doctor</th>
                    <th>Charge</th>
                    <th>Qty</th>
                    <th>Net Amt</th>`;
                    if (hasBackDate) {
                        html += `<th>Back Date</th>`;
                    }
                    `<th>Action</th>
                </tr>
            </thead>
            <tbody>`;

        services.forEach((s, index) => {
            html += `
                <tr>
                    <td>${s.billing_head_name}</td>
                    <td>${s.service_head_name}</td>
                    <td>${s.service_name}</td>
		            <td>${s.service_code}</td>
                    <td>${s.doctor_name}</td>
                    <td>${s.charge}</td>
                    <td>${s.quantity}</td>
                    <td>${s.net_charge}</td>`;
                    if (hasBackDate) {
                        html += `<td>${s.back_date ? s.back_date : '-'}</td>`;
                    }
                    `<td>
                        <button class="btn btn-danger m-r-20 delete-service" data-index="${index}">Delete</button>
                    </td>
                </tr>
            `;
        });

        html += `</tbody></table>`;
        $(".show_manual_services").html(html);

        // Attach delete event
        $(".delete-service").on("click", function () {
            let index = $(this).data("index");
            deleteService(index);
            get_success_alert_msg('Item Deleted Successfully!')
        });
    }

    
    function deleteService(index) {
        let services = JSON.parse(localStorage.getItem("ipd_services")) || [];
        services.splice(index, 1); // remove one item
        localStorage.setItem("ipd_services", JSON.stringify(services));
        loadServices(); // refresh table
    }
    $("#clear_all_services").on("click", function () {
        // let services = JSON.parse(localStorage.getItem("ipd_services")) || [];
        // if (services.length > 0) {
        //     localStorage.removeItem("ipd_services");
        //     get_success_alert_msg('Item Posted Successfully!')
        // } else {
        //     get_warning_alert_msg('No Item Found!')
        // }
        localStorage.removeItem("ipd_services");
        get_success_alert_msg('All Item Removed Successfully!')
        loadServices();
        
    });
    
    $("#submit_all").on("click", function () {
        let services = JSON.parse(localStorage.getItem("ipd_services")) || [];
        let ipid = $("#hidden_ipid").val();

        if (services.length === 0) {
            get_warning_alert_msg("No services to submit!");
            return;
        }

        let form = $("#save_services_form");
        let url = form.data("url");
        let token = form.data("token");

        $.ajax({
            url: url,
            type: "POST",
            data: {
                _token: token,
                ipid: ipid,
                services: services
            },
            success: function (response) {
                if (response.status) {
                    get_success_alert_msg(response.message);
                    localStorage.removeItem("ipd_services");
                    $(".show_manual_services").empty();
                    $("#save_services_form").hide();
                } else {
                    get_warning_alert_msg(response.message || "Something went wrong!");
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let messages = "";

                    $.each(errors, function (key, value) {
                        // value is an array of messages, take the first one
                        messages += value[0] + "<br>";
                    });

                    // Show error messages
                    get_warning_alert_msg(messages);

                } else {
                    get_warning_alert_msg("Server error, please try again!");
                }
            }
        });
    });




    



    // close script for ipd manula service //
    
    //////////  close search for table rows    //////////
    //###########################################//    
    //////////  script for ipd payment  ///////////
    //###########################################//    
    ////////// hide & show button for ipd payment & ipd refund
    $('.ipd_refund_form').hide();
    $('.ipd_payment').click(function() {
        $('.ipd_refund_form').hide();
        $('.ipd_payment_form').show();
    });
    $('.ipd_refund').click(function() {
        $('.ipd_refund_form').show();
        $('.ipd_payment_form').hide();
    });
    //###########################################//    
    //////////  script for ipd discharge bill  ///////////
    //###########################################//    
    ////////// hide & show button for ipd bill details & ipd discharge Bill
    $('.bill_details_form').hide();
    $('.btn_form_ipd_pharamcy_details').hide();
    $('.bill_details').click(function() {
        $('.patient_list').hide();
        $('.discharge_bill_form').hide();
        $('.bill_details_form').show();
        $('.btn_form_ipd_service_details').show();
        $('.btn_form_ipd_transaction_details').show();
        $('.btn_form_ipd_pharamcy_details').hide();
    });
    $('.discharge_bill').click(function() {
        $('.patient_list').hide();
        $('.discharge_bill_form').show();
        $('.bill_details_form').hide();
        $('.btn_form_ipd_service_details').show();
        $('.btn_form_ipd_transaction_details').show();
        $('.btn_form_ipd_pharamcy_details').hide();
    });
    $('.ipd_patient').click(function() {
        $('.patient_list').show();
        $('.bill_details_form').hide();
        $('.discharge_bill_form').hide();
    });
    $('.pharmacy_bill').click(function() {
        $('.patient_list').hide();
        $('.btn_form_ipd_service_details').hide();
        $('.btn_form_ipd_transaction_details').hide();
        $('.btn_form_ipd_pharamcy_details').show();
    });
    $('.print_ipd_discharge_bill').click(function() {
        let uhid = $('.uhid').val();
        let replace_uhid = uhid.replaceAll("/", "_");
        let ipid = $('.ipid').val();
        let replace_ipid = ipid.replaceAll("/", "_");
        let page_url = '/ipd/ipd-discharge-bill-print/' + replace_uhid + '/' + replace_ipid;
        global_print_function_for_ipd_open_in_new_widow(page_url);
    });
    $('.pharmacy_detail_bill_invoice').click(function() {
        let uhid = $('.uhid').val();
        let replace_uhid = uhid.replaceAll("/", "_");
        let ipid = $('.ipid').val();
        let replace_ipid = ipid.replaceAll("/", "_");
        let page_url = '/ipd/pharmacy_detail_bill_invoice/' + replace_uhid + '/' + replace_ipid;
        global_print_function_for_ipd_open_in_new_widow(page_url);
    });
    $('.dischage_bill_invoice').click(function() {
        let uhid = $('.uhid').val();
        let replace_uhid = uhid.replaceAll("/", "_");
        let ipid = $('.ipid').val();
        let replace_ipid = ipid.replaceAll("/", "_");
        let page_url = '/ipd/dischage_bill_invoice/' + replace_uhid + '/' + replace_ipid;
        global_print_function_for_ipd_open_in_new_widow(page_url);
    });
    $('.discharge_slip_invoice').click(function() {
        let uhid = $('.uhid').val();
        let replace_uhid = uhid.replaceAll("/", "_");
        let ipid = $('.ipid').val();
        let replace_ipid = ipid.replaceAll("/", "_");
        let page_url = '/ipd/discharge_slip_invoice/' + replace_uhid + '/' + replace_ipid;
        global_print_function_for_ipd_open_in_new_widow(page_url);
    });
    //###########################################//    
    //////////  script for ipd services  ///////////
    //###########################################// 
    //////////  script for ipd service package
    $(document).on('click','#add_package', function(){
        
        let ipd_company_id = $('.ipd_company_id').val();
        let ipd_cart_uhid = $('.ipd_cart_uhid').val();
        let ipd_cart_ipid = $('.ipd_cart_ipid').val();
        let ipd_patient_ward_master_id = $('.ipd_patient_ward_master_id').val();
        let package_id = $('.package_id').val();
        let applicable_date = $('#package_applicable_date').val();
        let end_date = $('#package_end_date').val();
        let discount = $('#package_discount').val();
        if(package_id=='')
        {
            alert('Please Select Package');
        }
        else
        {
            let post_url = '../add_package_in_session_cart';
            let response_class = 'package_session_cart';
            let post_data = {
                ipd_company_id : ipd_company_id,
                ipd_cart_uhid : ipd_cart_uhid,
                ipd_cart_ipid : ipd_cart_ipid,
                ipd_patient_ward_master_id : ipd_patient_ward_master_id,
                package_id : package_id,
                applicable_date: applicable_date,
                end_date : end_date,
                discount : discount
            };
            global_post_ipd_function_for_get_response(post_data, post_url, response_class);
        }
    })
    $('#surgical_package_btn').click(function(){
        $('.charge').hide();
        $('.package').hide();
        $('.surgical_package_form_details').show();
        const url = $(this).attr('data-sessionItemDeleteUrl');
        delete_all_session_cart_sergical_package(url);
    })
    function delete_all_session_cart_sergical_package(url)
    {
        $.ajax({
            url: url,
            method: 'get',
            success: function(response) {
                console.log(response);
                $('.surgical_package_session_cart').load(' .surgical_package_session_cart');
            }
        });
    }
    $(document).on('keyup','.surgical_package_name',function(){
        $('.show_packges').show();
        const packageName = $(this).val();
        const company_id = $('.ipd_company_id').val();
        const ipd_patient_ward_master_id = $('.ipd_patient_ward_master_id').val();
        const url = $(this).attr('data-url');
        const post_data = {
            packageName: packageName,company_id:company_id,ipd_patient_ward_master_id:ipd_patient_ward_master_id
        };
        get_surgical_package_by_name(post_data,url);
    });
    function get_surgical_package_by_name(post_data,url)
    {
        $.ajax({
            url: url,
            type: "get",
            data: post_data,
            cache: false,
            success: function(response) {
                console.log(response);
            }
        });
    }
    $(document).on('click','.surgical_package_id',function(){
        // const packagePrice = $(this).find(':selected').attr('data-packagePrice');
        // const packageName = $(this).find(':selected').attr('data-packageName');
        const packageId = $(this).attr('data-surgical_package_id');
        const packageName = $(this).attr('data-packageName');
        const packagePrice = $(this).attr('data-packagePrice');
        $('#surgical_package_price').val(packagePrice);
        $('.surgical_package_id').val(packageId);
        $('#surgical_package_name').val(packageName);
        $('.pacakge_name').val(packageName);
        $('.show_packges').hide();
    })
    $(document).on('submit','#add_surgical_package_in_session_cart', function(event){
        event.preventDefault();
        const url = $(this).attr('action');
        const method = $(this).attr('method');
        const sendData = $(this).serialize();
        $.ajax({
            url: url,
            method: method,
            data: sendData,
            success: function(response) {
                console.log(response);
                $('.surgical_package_session_cart').load(' .surgical_package_session_cart');
                $('#surgical_package_price').val('');
                $('#surgical_package_id').val('');
                $('.surgical_package_id').val('');
                $('.pacakge_name').val('');
                get_success_alert_msg(response);
            }
        });
    })
    $(document).on('click','.remove_surgical_package_cart_item', function(){
        const request_id = $(this).attr('data-cart_id')
        const post_url = $(this).attr('data-url')
        const response_class = 'surgical_package_session_cart';
        global_ipd_function_for_remove_item(request_id, post_url, response_class);
    })
    $(document).on('click','.remove_package',function(){
        let request_id = $(this).attr('data-cart_id');
        let post_url = 'remove_row_for_package_session_cart';
        let response_class = 'package_session_cart';
        global_ipd_function_for_remove_item(request_id, post_url, response_class);
    })
    //###########################################//    
    //////////  script for services delete  ///////////
    //###########################################//
    $(document).on('submit', '.cancel_ipd_cart_service_by_order_id', function(event) {
        event.preventDefault();
        
        // STEP 1: Capture the form and the specific row BEFORE the AJAX starts
        var $form = $(this);
        var $row = $form.closest('tr'); 

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to delete this item?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/ipd/cancel_ipd_cart_service_by_order_id',
                    method: 'get',
                    data: $form.serialize(),
                    success: function(return_response) {
                        // Handle both string and object responses
                        var res = (typeof return_response === 'string') ? JSON.parse(return_response) : return_response;
                        
                        if (res.status == 200) {
                            // STEP 2: Show Toastr success
                            toastr.success('Service Cancelled Successfully.');

                            // STEP 3: Remove the captured row from UI
                            $row.fadeOut(400, function() {
                                $(this).remove();
                                
                                // Check if table is empty to show "No Service" message
                                if ($('#cart_tbody tr').length === 0) {
                                    $('#cart_tbody').append('<tr><td colspan="8" class="text-center">No Service added yet !!!</td></tr>');
                                }
                            });
                        } else if (res.status == 201) {
                            toastr.error('Invalid Order ID.');
                        } else {
                            toastr.error('An error occurred.');
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Server error: ' + xhr.statusText);
                    }
                });
            }
        });
    });
    //###########################################//    
    //////////  script for ipd package  ///////////
    //###########################################// 

    $(document).on('click', '.delete-pkg-btn', function() {
        const $btn = $(this);
        const $row = $btn.closest('tr'); 
        const url = $btn.data('url');

        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.get(url, function(response) {
                    // In React: setItems(items.filter(...))
                    // In jQuery:
                    toastr.success('Deleted!');
                    $row.fadeOut(300, function() { $(this).remove(); });
                });
            }
        });
    });
    //###########################################//    
    //////////  script for ipd bed transfer  ///////////
    //###########################################// 
    //////   get ipd admission data
    $(document).on('keyup', '.ipid', function() {
        $('.ipd_list').show();
        var request_id = $(this).val();
        var data_url = $(this).attr('data-url');
        if(data_url=='' ||data_url==undefined)
        {
            var post_url = "../get_ipd_admission_result";
        }
        else
        {
            var post_url = data_url;
        }
        
        var json_return_response = global_ipd_function_for_get_josn_data_by_request_id(request_id, post_url);
        var soc_detail_response_decode = jQuery.parseJSON(json_return_response);
        $('.ipd_list').html(soc_detail_response_decode.output);
    });

    var json_array_return_response_data = '';
    /////////////// global post function for get json response ///////////////
    function global_ipd_function_for_get_josn_data_by_request_id(request_id, post_url) {
        // var token = $('meta[name="csrf-token"]').attr('content');
        $.ajax({
            url: post_url,
            method: 'get',
            data: { request_id: request_id },
            success: function(return_response) {
                json_array_return_response_data = return_response;

            }
        });
        return json_array_return_response_data;
    }
    /////   get ipd admission row
    $(document).on('click', '.get_ipd_admission_data_by_ipid', function() {
        var ipid = $(this).attr('data-ipid');
        $('.ipd_list').hide();
        get_ipd_admission_row_by_ipid(ipid);
    })

    function get_ipd_admission_row_by_ipid(ipid) {
        $.ajax({
            url: '../get_ipd_admission_row_by_ipid',
            method: 'get',
            data: { ipid },
            success: function(return_response) {
                var decode_response = jQuery.parseJSON(return_response);
                console.log(decode_response);
                $('.ipid').val(decode_response.output.ip_id);
                $('.uhid').val(decode_response.output.member_code);
                $('.admission_date').val(decode_response.output.created_at);
                $('.company_name').val(decode_response.output.company_name);
                $('.ipd_patient_name').val(decode_response.output.first_name);
                $('.local_address').val(decode_response.output.local_address);
                $('.gender_age').val(decode_response.output.age);
                $('.gender').val(decode_response.output.gender);
                $('.guardian_name').val(decode_response.output.attendant_name);
                $('.doctor_code').val(decode_response.output.doctor_id);
                $('.doctor_name').val(decode_response.doctor_name);
                $('.ipd_depratment').val(decode_response.output.department_name);
                $('.ward_name').val(decode_response.ward_name);
                $('.old_patient_class_ward').val(decode_response.output.sub_ward_id);
                $('.old_bed_name').val(decode_response.output.bed_name);
                $('.old_chargeable_tariff').val(decode_response.output.chargeable_tariff);
                $('.old_company').val(decode_response.output.company_name);
            }
        });
        return false;
    }
    /////////////////////////////////////////////////
    //////// script for ipd discharge bill //////////
    /////////////////////////////////////////////////
    /////   script for ipd discount
    $(document).on('click', '.ipd_discount', function(e) {
        $uhid = $('.uhid').val();
        $ipid = $('.ipid').val();
        get_ipd_service_cart_list($uhid, $ipid);
    })


    function get_ipd_service_cart_list($uhid, $ipid) {
        $.ajax({
            url: "/ipd/get_ipd_service_cart_list",
            type: "get",
            data: {
                ipid: $ipid,
                uhid: $uhid,
            },
            success: function(return_response) {
                var return_response_decode = jQuery.parseJSON(return_response);
                $('.ipd_service_list').html(return_response_decode.data);
            }
        });
    }
    $(document).on('click', '.hospital_discount_btn', function(e) {
        $(".hospital_discount_view").css("display", "block");
        $(".package_discount_view").css("display", "none");
        $(".pharmacy_discount_view").css("display", "none");
        
    });
    $(document).on('click', '.package_discount_btn', function(e) {
        $(".package_discount_view").css("display", "block");
        $(".pharmacy_discount_view").css("display", "none");
        $(".pharmacy_discount_view").css("display", "none");
    });
    $(document).on('click', '.pharmacy_discount_btn', function(e) {
        $(".pharmacy_discount_view").css("display", "block");
        $(".package_discount_view").css("display", "none");
        $(".hospital_discount_view").css("display", "none");
    });

    ////////// ##########  start caclulate ipd pharmacy discount ########## //////////
    $(document).on('keyup', '#pharmacy_discount_percent', function(e) {
        $percent = $(this).val();
        $fixed = $('#pharmacy_discount_fix').val();
        $discountable_amt = $('#total_pharmacy_amt').val();
        $discount_amt = $discountable_amt * $percent / 100;
        $('#pharmacy_discount_fix').val($discount_amt);
        $('#pharamcy_payable_amount').val(($discountable_amt - $discount_amt).toFixed(2));
        if(parseInt($discount_amt)>parseInt($discountable_amt))
        {
            $('#pharmacy_discount_fix').val('');
            $('#pharmacy_discount_percent').val('');
            $('#pharamcy_payable_amount').val($discountable_amt);
            get_warning_alert_msg('Discount Amount not More than balance Amount.');
        }
    });
    $(document).on('keyup', '#pharmacy_discount_fix', function(e) {
        $percent = $('#pharmacy_discount_percent').val();
        $fixed = $(this).val();
        $discountable_amt = $('#total_pharmacy_amt').val();
        $discount_percent = ($fixed / $discountable_amt) * 100;
        $('#pharmacy_discount_percent').val($discount_percent.toFixed(2));
        $('#pharamcy_payable_amount').val(($discountable_amt - $fixed).toFixed(2));
        if(parseInt($fixed)>parseInt($discountable_amt))
        {
            $('#pharmacy_discount_fix').val('');
            $('#pharmacy_discount_percent').val('');
            $('#pharamcy_payable_amount').val($discountable_amt);
            get_warning_alert_msg('Discount Amount not More than balance Amount.');
        }
    });
    ////////// ##########  close caclulate ipd pharmacy discount ########## //////////
    ////////// ##########  start caclulate ipd pharmacy discount ########## //////////
    // $(document).on('keyup','#ipd_package_discount_percent',function(){
    //     const percent = $(this).val();
    //     alert(percent);
    // })
    $(document).on('keyup', '#ipd_package_discount_percent', function(e) {
        const percent = $(this).val();
        const fixed = $('#ipd_package_discount_fix_amt').val();
        const discountable_amt = $('#total_ipd_package_amt').val();
        const discount_amt = discountable_amt * percent / 100;
        $('#ipd_package_discount_fix_amt').val(discount_amt);
        $('#ipd_package_payable_amount').val((discountable_amt - discount_amt).toFixed(2));
        if(parseInt(discount_amt)>parseInt(discountable_amt))
        {
            $('#ipd_package_discount_fix_amt').val('');
            $('#ipd_package_discount_percent').val('');
            $('#ipd_package_payable_amount').val(discountable_amt);
            get_warning_alert_msg('Discount Amount not More than balance Amount.');
        }
    });
    $(document).on('keyup', '#ipd_package_discount_fix_amt', function(e) {
        const percent = $('#ipd_package_discount_percent').val();
        const fixed = $(this).val();
        const discountable_amt = $('#total_ipd_package_amt').val();
        const discount_percent = (fixed / discountable_amt) * 100;
        $('#ipd_package_discount_percent').val(discount_percent.toFixed(2));
        $('#ipd_package_payable_amount').val((discountable_amt - fixed).toFixed(2));
        if(parseInt(fixed)>parseInt(discountable_amt))
        {
            $('#ipd_package_discount_fix_amt').val('');
            $('#ipd_package_discount_percent').val('');
            $('#ipd_package_payable_amount').val(discountable_amt);
            get_warning_alert_msg('Discount Amount not More than balance Amount.');
        }
    });
    ////////// ##########  close caclulate ipd pharmacy discount ########## //////////
})


$('.package_status').hide();
// document.getElementById('patient_type').addEventListener('change', () => {
//     const patient_type = event.target.value;
//     if(patient_type==1)
//     {
//         $('.package_status').show();
//         document.getElementById('package_status').required = true;
//     }
// });

$(document).on('click','#storeIpdDiagnosisDataIntoSession', function(){
    const diagnosticId = $('#final_diagnosis_id').val();
    const post_url = $(this).attr('data-url');
    let post_data = {
        diagnosticId : diagnosticId,
    };
    const response_class = 'sessionCartItem';    
    if(diagnosticId=='' || diagnosticId==null)
    {
        get_warning_alert_msg('Please Enter Final Diagnostic Name');
    }
    else
    {
        $('#final_diagnosis_id').val('');
        global_post_ipd_function_for_get_response(post_data, post_url, response_class)
    }
})
$(document).on('click', '.remove_diagnostic_cart',function(){
    const post_url = $(this).attr('data-url');
    const request_id = $(this).attr('data-cart_id');
    const response_class = 'sessionCartItem';  
    global_ipd_function_for_remove_item(request_id, post_url, response_class)
})
///////////  script for modify ipd discharge patient
$('.re-open').hide();
$('.change-discharge-date').hide();
$('.adjust-bill').hide();
$(document).on('change', '#modify_status', function(){
    let modify_status = $(this).val();
    if(modify_status=='re-open')
    {
        $('.re-open').show();
        $('.change-discharge-date').hide();
        $('.adjust-bill').hide();
    }
    if(modify_status=='change-discharge-date')
    {
        $('.re-open').hide();
        $('.adjust-bill').hide();
        $('.change-discharge-date').show();
    }
    if(modify_status=='adjust-bill')
    {
        $('.adjust-bill').show();
        $('.re-open').hide();
        $('.change-discharge-date').hide();
    }
})
/////////////////   script for ipd bill clearance payment  ////////////////
$(document).on('keyup','.ipd_bill_clearance_payment', function(){
    const ipd_balance_amount = $('#ipd_balace_amount').val();
    const ipd_write_of_amount = $('.ipd_write_of_amount').val();
    const ipd_bill_clearance_payment = $(this).val();
    const new_write_of_amount = ipd_balance_amount - ipd_bill_clearance_payment;
    if(parseInt(ipd_bill_clearance_payment) > parseInt(ipd_balance_amount))
    {
        // get_warning_alert_msg('Invalid Payable Amount');
        // $(this).val('');
        $('.advance_paid_amount').val(new_write_of_amount);
        $('.ipd_write_of_amount').val(0);
        $(".ipd_write_of_amount").attr("readonly", true); 

    }
    if(parseInt(ipd_bill_clearance_payment) < parseInt(ipd_balance_amount))
    {
        $('.advance_paid_amount').val(0);
        $('.ipd_write_of_amount').val(new_write_of_amount);
        $(".ipd_write_of_amount").attr("readonly", false); 
    }
})
$(document).on('keyup','.ipd_write_of_amount', function(){
    const ipd_balance_amount = $('#ipd_balace_amount').val();
    const ipd_pay_amount = $('#pay_amt').val();
    const ipd_write_of_amount = $(this).val();
    const ipd_bill_clearance_payment = $('.ipd_bill_clearance_payment').val();
    const new_paybale_amount = ipd_balance_amount - ipd_write_of_amount;
    if(parseInt(ipd_balance_amount) > parseInt(ipd_pay_amount))
    {
        if(parseInt(ipd_write_of_amount) > parseInt(ipd_balance_amount))
        {
            get_warning_alert_msg('Invalid Payable Amount');
            $(this).val('');
            $('.ipd_bill_clearance_payment').val('');
        }
        else
        {
            $('.ipd_bill_clearance_payment').val(new_paybale_amount);
        }
    }
})
$(document).on('keyup', '.ipd_tds_percent', function(){
    const tds_percent = $(this).val();
    const ipd_pay_amount = $('#pay_amt').val();
    const advance_paid_amount = $('.advance_paid_amount').val();
    const tds_amount = (ipd_pay_amount * tds_percent)/100;
    const net_payable_amt = ipd_pay_amount - tds_amount;
    const net_advance_pay_amt = advance_paid_amount - tds_amount;
    if(parseInt(tds_percent)>=100)
    {
        $(this).val('');
        $('#ipd_tds_in_amount').val('');
        $('.ipd_net_payable_amount').val(ipd_pay_amount);
        // $('.advance_paid_amount').val(net_advance_pay_amt);
    }
    else
    {
        $('#ipd_tds_in_amount').val(parseInt(tds_amount));
        $('.ipd_net_payable_amount').val(net_payable_amt);
    }
    
})
$(document).on('keyup','#ipd_tds_in_amount', function(){
    const ipd_tds_amount = $(this).val();
    const ipd_pay_amount = $('#pay_amt').val();
    const ipd_tds_percent = (ipd_tds_amount/ipd_pay_amount)*100;
    if(parseInt(ipd_tds_amount)>parseInt(ipd_pay_amount))
    {
        $(this).val('');
        $('#ipd_tds_percent').val('');
        $('.ipd_net_payable_amount').val(ipd_pay_amount);
        
    }
    else
    {
        $('#ipd_tds_percent').val(ipd_tds_percent);
        $('.ipd_net_payable_amount').val(ipd_pay_amount-ipd_tds_amount);
    }
})
 
$('.surgical_package_form_details').hide();
$(document).on("click", "#estimate_surgical_package_btn", function(){
    $('.ipdServiceData').hide();
    $('.surgical_package_form_details').show();
})

/////############## start script for manual services ##############/////
 $('.manual_service_plus_icon').click(function() {
    var childRow = $(this).closest('tr').next('.child-table-row');

    // Close any other open child rows
    $('.child-table-row').not(childRow).slideUp(300);
    $('.manual_service_plus_icon').not(this).removeClass('fa-minus').addClass('fa-plus');

    // Toggle current child row
    childRow.slideToggle(300);

    // Toggle the icon for current row
    $(this).toggleClass('fa-plus fa-minus');
});
// Delete manual service row with SweetAlert2 confirmation
$(document).on('click', '.delete-manual-service', function() {
    let button = $(this);
    let serviceId = button.data('id');
    let type = button.data('type');
    let url = `/ipd/transaction/delete-manual-service`; // unified route

    Swal.fire({
        title: 'Are you sure?',
        text: "This action will mark the service associated with this order number as inactive.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, proceed!',
        cancelButtonText: 'Cancel',
        allowOutsideClick: false,
    }).then((result) => {
        if (result.isConfirmed) {

            // Disable button and show loader
            button.prop('disabled', true);
            let originalText = button.html();
            button.html('<i class="fa fa-spinner fa-spin"></i> Processing');

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    id: serviceId,
                    type: type,
                    status: 0
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire(
                            'Updated!',
                            response.message || 'Service deleted successfully.',
                            'success'
                        );

                        // Handle row removal based on type
                        if (type === 'main') {
                            // Remove main row + its child table row
                            let mainRow = button.closest('tr');
                            let childRow = mainRow.next('.child-table-row');
                            mainRow.fadeOut(400, function() {
                                $(this).remove();
                            });
                            childRow.fadeOut(400, function() {
                                $(this).remove();
                            });
                        } else if (type === 'cart') {
                            // Remove only the cart item row inside the child table
                            let cartRow = button.closest('tr');
                            cartRow.fadeOut(400, function() {
                                $(this).remove();
                            });

                            // Optionally: if all cart rows are deleted, hide parent child table row
                            let childTable = cartRow.closest('tbody');
                            if (childTable.find('tr').length === 1) {
                                let childWrapper = cartRow.closest('.child-table-row');
                                childWrapper.fadeOut(400, function() {
                                    $(this).remove();
                                });
                            }
                        }

                    } else {
                        Swal.fire(
                            'Error!',
                            response.message || 'Failed to update service status.',
                            'error'
                        );
                        button.prop('disabled', false).html(originalText);
                    }
                },
                error: function(xhr) {
                    Swal.fire(
                        'Error!',
                        'Something went wrong!',
                        'error'
                    );
                    button.prop('disabled', false).html(originalText);
                }
            });
        }
    });
});
/////############## clsoe script for manual services ##############/////

/////////////////   global function goes here   ///////////////

function global_post_ipd_function_for_get_response(post_data, post_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'get',
        data: post_data,
        success: function(return_response) {
            console.log(return_response);
            // alert(return_response);
            get_success_alert_msg(return_response);
            $('.' + response_class).load(' .'+ response_class);  
        }
    });
}
function global_ipd_function_for_remove_item(request_id, post_url, response_class) {
    var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: post_url,
        method: 'get',
        data: { _token: token, request_id: request_id },
        success: function(return_response) {
            console.log(return_response);
            get_success_alert_msg('item remove successfully.');
            // alert('item remove successfully.');
            $('.' + response_class).load(' .' + response_class);
        }
    });
    return false;
}

function global_print_function_for_ipd_open_in_new_widow(page_url) {
    window.open(page_url, 'mywindow', 'location=0,status=0,scrollbars=0,width=1000,height=600');
}