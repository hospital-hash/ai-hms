$(document).ready(function() {
    ///////////////////////////////////////////////
    // var checker = document.getElementById('scanStatus');
    // var sendbtn = document.getElementById('submitBtn');
    // checker.onchange = function() {
    // sendbtn.disabled = !!this.checked;
    // };
    ////////// query opd service cancellation ////////
    ///////////////////////////////////////////////
    $(document).on('keyup', '.search_opd_id', function(e) {
        $opid = $(this).val();
        $('.show_opid').show();
        get_opd_list_by_opid($opid);
    });

    function get_opd_list_by_opid($opid) {
        $.ajax({
            url: "/opd/get_opd_list_by_opid",
            type: "get",
            data: {
                opid: $opid,
            },
            success: function(return_response) {
                $('.show_opid').html(return_response);
            }
        });
    }
    //////////  script for get opd service by opid
    $(document).on('click', '.get_opd_services_by_opid', function() {
        $opid = $(this).attr('data-opid');
        $reason = $(this).attr('data-reason');
        $('.search_opd_id').val($opid);
        $('.show_opid').hide();
        get_opd_service_by_opid($opid, $reason);
    })

    function get_opd_service_by_opid($opid, $reason) {
        $.ajax({
            url: "/opd/get_opd_service_by_opid",
            type: "get",
            data: {
                opid: $opid,
                reason: $reason,
            },
            success: function(return_response) {
                console.log(return_response);
                var decode_return_response = jQuery.parseJSON(return_response);
                if (decode_return_response.status == 200) {
                    $('.show_opd_services').html(decode_return_response.output_data);
                    $('.show_opd_services').html(decode_return_response.response_data.table_output);
                    $('.search_member_code').val(decode_return_response.response_data.uhid);
                    $('.patient_name').val(decode_return_response.response_data.patient_name);
                    $('.gender_id').val(decode_return_response.response_data.gender_id);
                    $('.age').val(decode_return_response.response_data.age);
                    $('.department_id').val(decode_return_response.response_data.department_id);
                    $('.company_name').val(decode_return_response.response_data.company_name);
                }
                if (decode_return_response.status == 201) {
                    alert('No service added Yet.');
                }
            }
        });
    }
    //////////  script for get opd service cart by receipt no
    $(document).on('click', '.get_opd_service_cart_by_receipt_no', function() {
        $receipt_no = $(this).attr('data-receipt_no');
        $opid = $(this).attr('data-opid');
        $service_type = $(this).attr('data-service_type');
        get_opd_service_cart_by_receipt_no($receipt_no,$opid,$service_type);
    })

    function get_opd_service_cart_by_receipt_no($receipt_no,$opid,$service_type) {
        $.ajax({
            url: "/opd/get_opd_service_cart_by_receipt_no",
            type: "get",
            data: {
                receipt_no: $receipt_no,
                opid: $opid,
                service_type:$service_type
            },
            success: function(return_response) {
                var decode_return_response = jQuery.parseJSON(return_response);
                $('.show_opd_service_cart').html(decode_return_response.data);
                console.log(return_response);
            }
        });
    }
    $(document).on('click','.service_return_msg', function(){
        var return_msg = $(this).attr('data-return_msg');
        alert(return_msg);
        get_warning_alert_msg(return_msg);
    })
    //////////  script for check service cart
    $(document).on('click', '.service_cart_id', function() {
        $service_charge = $(this).attr('data-service_charge');
        $service_discount = $(this).attr('data-service_discount');
        $total_amount = $('.total_amount').val();
        $total_discount_amt = $('.total_discount_amt').val();
        if ($(this).is(':checked')) {
            $total_amount = (+$total_amount) + (+$service_charge);
            $total_discount_amt = (+$total_discount_amt) + (+$service_discount);
        }
        if ($(this).is(":not(:checked)")) {
            $total_amount -= $service_charge;
            $total_discount_amt -= $service_discount;
        }
        $('.total_amount').val($total_amount);
    });
    /////////// get check opd service discount row
    $(document).on('click', '.opdServiceDiscountRow', function(){
        if ($(this).is(':checked')) {
            const discountRow = $(this).attr('data-currentOpdServiceRow');
            const discountPercent = $('#discountPercent_'+discountRow).removeAttr('readonly',false);
            const discountAmount = $('#discountAmount_'+discountRow).removeAttr('readonly',false);
        }
        else
        {
            const discountRow = $(this).attr('data-currentOpdServiceRow');
            const discountPercent = $('#discountPercent_'+discountRow).attr('readonly','readonly');
            const discountAmount = $('#discountAmount_'+discountRow).attr('readonly','readonly');
        }
    })
    //////////  calculate opd service discount
    $(document).on('keyup', '.opdDiscountPercent', function(){
        const rowId = $(this).attr('data-currentOpdServiceRow');
        const discountPercent = $(this).val();
        const totalSeviceCharge = $('#totalSeviceCharge_'+rowId).val();
        const totalPaidAmount = $('#totalPaidAmount_'+rowId).val();
        
        const discountAmt = (totalSeviceCharge*discountPercent)/100;
        const totalPaidWithDiscount = parseInt(discountAmt) + parseInt(totalPaidAmount);
        $('#discountAmount_'+rowId).val(discountAmt);
        if(totalPaidWithDiscount > totalSeviceCharge)
        {
            get_warning_alert_msg('Invalid Discount Amount');
            $('#discountAmount_'+rowId).val('');
            $(this).val('');
        }
    })
    $(document).on('keyup', '.opdDiscountAmount', function(){
        const rowId = $(this).attr('data-currentOpdServiceRow');
        const discountAmt = $(this).val();
        const totalSeviceCharge = $('#totalSeviceCharge_'+rowId).val();
        const totalPaidAmount = $('#totalPaidAmount_'+rowId).val();
        
        const discountPercent = (discountAmt/totalSeviceCharge)*100;
        const totalPaidWithDiscount = parseInt(discountAmt) + parseInt(totalPaidAmount);
        $('#discountPercent_'+rowId).val(discountPercent);
        if(totalPaidWithDiscount > totalSeviceCharge)
        {
            get_warning_alert_msg('Invalid Discount Amount');
            $('#discountPercent_'+rowId).val('');
            $(this).val('');
        }
    })
    //////////  function for opd packages //////////
    // get package detail by select package define id
    $(document).on('change','#define_package_id', function(){
        const define_package_id = $(this).val();
        $.ajax({
            url: "/opd/get_package_detail_by_define_package_id",
            type: "get",
            data: {
                define_package_id: define_package_id,
            },
            success: function(return_response) {
                var decode_return_response = jQuery.parseJSON(return_response);
                console.log(decode_return_response);
                if(decode_return_response.status==200)
                {
                    get_success_alert_msg(decode_return_response.msg);
                    $('#package_hospital_charge').val(decode_return_response.hospital_charge);
                    $('#package_pharmacy_charge').val(decode_return_response.pharmacy_charge);
                    $('#package_implant_charge').val(decode_return_response.implants_charge);
                    $('#package_total_charge').val(decode_return_response.total_charge);
                    $('#package_group_id').val(decode_return_response.group_code);
                    $(".package_service_list").html(decode_return_response.PackageServiceOutput);
                }
                else
                {
                    get_warning_alert_msg(decode_return_response.msg);
                    $('#package_group_id').val(decode_return_response.group_code);
                    $('#package_hospital_charge').val('')
                    $('#package_pharmacy_charge').val('')
                    $('#package_implant_charge').val('')
                    $('#package_total_charge').val('')
                    $(".package_service_list").html('')
                    $('#package_discount_amount').val('');
                    $('#package_discount_percent').val('');
                }
            }
        });
    })
    //  calculate package discount percentage
    $(document).on('keyup','#package_discount_percent', function(){
        const discount_percent = $(this).val();
        const package_charge = $('#package_total_charge').val();
        const discount_amt = (package_charge*discount_percent)/100;
        const balance_amount = package_charge - discount_amt; 
        if(discount_amt<=package_charge)
        {
            $('#package_discount_amount').val(discount_amt);
            $('#package_net_amount').val(balance_amount);
        }
        else
        {
            get_warning_alert_msg('Invalid Discount Amount');
            $('#package_discount_amount').val('');
            $(this).val('');
        }
    })
    // calculate package discount in amount
    $(document).on('keyup','#package_discount_amount', function(){
        const discount_amt = $(this).val();
        const package_charge = $('#package_total_charge').val();
        const discount_percent = (discount_amt/package_charge)*100;
        // console.log(discount_amt+' - '+package_charge);
        const balance_amount = package_charge - discount_amt; 
        if(discount_amt<=package_charge)
        {
            $('#package_discount_percent').val(discount_percent);
            $('#package_net_amount').val(balance_amount);
        }
        else
        {
            get_warning_alert_msg('Invalid Discount Amount');
            $('#package_discount_percent').val('');
            $(this).val('');
        }
    })
    $(document).on('click', '.opd_bill_refund', function(){
        $('.send_refund_request').hide();
        $('.make_refund_payment').hide();
        const uhid = $('.uhid').val();
        const opid = $('.opid').val();
        const data_url = $(this).attr('data-url');
        get_opd_cancelled_bills(uhid, opid, data_url);
    });
    function get_opd_cancelled_bills(uhid, opid, data_url)
    {
        $.ajax({
            url: data_url,
            type: "get",
            data: {
                uhid: uhid,opid:opid
            },
            success: function(return_response) {
                console.log(return_response);
            }
        });
    }

})