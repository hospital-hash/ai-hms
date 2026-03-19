// $('.responseMessage').hide();
// $(document).on('keyup','#incentiveDoctor', function(){
    $(document).on('change','#incentiveMonth', function(){
        const month = $('#incentiveMonth').val();
        const year = $('#incentiveYear').val();
        const doctorName = $(this).val();
        // $('.responseMessage').show();
        if((month==undefined || month=='') || year==undefined || year=='')
        {
            return get_warning_alert_msg('Kindly Select Month and Year First');
        }
        doctors_by_month_year_from_ipd(month,year)
    })
    $(document).on('change','#incentiveYear', function(){
        const month = $('#incentiveMonth').val();
        const year = $('#incentiveYear').val();
        const doctorName = $(this).val();
        // $('.responseMessage').show();
        if((month==undefined || month=='') || year==undefined || year=='')
        {
            return get_warning_alert_msg('Kindly Select Month and Year First');
        }
        doctors_by_month_year_from_ipd(month,year)
    })
    function doctors_by_month_year_from_ipd(month,year)
    {
        $.ajax({
            // 
            url: '/incentive/transaction/doctors-by-month-year-from-ipd',
            type: "get",
            data: {
                month: month,
                year:year,
                // doctorName:doctorName,
            },
            cache: false,
            success: function(response) {
                console.log(response);
                $('.responseMessage').html(response)
            }
        });
    }
    
    
    
    // $(document).on('click','#incentive_search_doctor',function(){
    //     // $('.responseMessage').hide(); // Make sure this element exists in the DOM
        
    //     // Get data attributes
    //     const member_code = $(this).attr('data-member_code');
    //     const member_name = $(this).attr('data-member_name');
        
    //     $('#incentive_doctor_id').val(member_code);
    //     $('#incentiveDoctor').val(member_name);
    // })



$(document).on('keyup','#incentive_tds_percent',function(){
    let incentive_tds_percent = $(this).val();
    let total_commission_amount = $('#total_commission_amount').val();
    if(incentive_tds_percent>100)
    {
        get_warning_alert_msg('Invalid TDS Amount');
        $(this).val('');
        $('#net_incentive_amount').val(total_commission_amount);
    }
    else
    {
        const tds_amount = (total_commission_amount * incentive_tds_percent)/100;
        const net_commission_amount = total_commission_amount - tds_amount;
        $('#net_incentive_amount').val(net_commission_amount);
    }
})

$('.opdModule').hide(); 
$('.ipdModule').hide();
// document.getElementById('selectModule').addEventListener('change', () =>{
//     const moduleType = event.target.value;
//     if(moduleType=='opd')
//     {
//         $('.opdModule').show(); 
//         $('.ipdModule').hide();
//     }
//     if(moduleType=='ipd')
//     {
//         $('.opdModule').hide(); 
//         $('.ipdModule').show();
//     }
    
// })
    $(document).on('click','#get_account_orders_by_doctor_id',function(){
        $('.doctor_list').hide();
        const dataUrl = $(this).attr('data-url');
        const member_code = $(this).attr('data-member_code');
        const name = $(this).attr('data-name');
        $('.doctor_id').val(member_code);$('.get_doctor_by_doctor_name').val(name);
        get_account_orders_by_doctor_id(dataUrl, member_code)
    })
    function get_account_orders_by_doctor_id(dataUrl, member_code)
    {
        $.ajax({
            // 
            url: dataUrl,
            type: "get",
            data: {
                member_code: member_code
            },
            cache: false,
            success: function(response) {
                console.log(response);
                $('#order_number').html(response)
            }
        });
    }

// $('.package_status').hide();
// document.getElementById('patient_type').addEventListener('change', () => {
//     const patient_type = event.target.value;
//     if(patient_type==1)
//     {
//         $('.package_status').show();
//         document.getElementById('package_status').required = true;
//     }
// });