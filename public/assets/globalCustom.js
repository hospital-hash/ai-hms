$(document).on('keyup','.get_ipid_patient_on_key_up', function(){
    const url = $(this).attr('data-url');
    const company_condition = $(this).attr('data-company_condition');
    const ipid = $(this).val();
    const data = {
        'ipid':ipid,
        'company_condition':company_condition,
    }
    get_ipid_patient_on_key_up(url,data);
    
});

function get_ipid_patient_on_key_up(url,data)
{
    $.ajax({
        url: url,
        method: 'get',
        data: data,
        success: function(return_response) {
            var encode_response = jQuery.parseJSON(return_response);
            console.log(encode_response);
            if(encode_response.status==200)
            {
                const gender = encode_response.data.gender_name;
                const age = encode_response.data.age;
                const ward_name = encode_response.data.sub_ward_name;
                const bed_name = encode_response.data.bed_name;
                const total_paid_amount = encode_response.ipd_bill_transactions.totalPaidAmount;
                const total_refund_amount = encode_response.ipd_bill_transactions.totalRefundAmount;
                const totalHospitalServiceCharge = encode_response.ipd_bill_transactions.totalHospitalServiceCharge;
                const totalPharmacyCharge = encode_response.ipd_bill_transactions.totalPharmacyCharge;
                const totalHospitalDiscount = encode_response.ipd_bill_transactions.totalHospitalDiscount;
                const totalPharmacyDiscountAmt = encode_response.ipd_bill_transactions.totalPharmacyDiscountAmt;
                const total_paid_amount_after_refund_amount = total_paid_amount - total_refund_amount;
                const total_ipd_patient_charge = totalHospitalServiceCharge + totalPharmacyCharge;
                const total_ipd_patient_discount = totalHospitalDiscount + totalPharmacyDiscountAmt;

                $('.return_response_msg').html(encode_response.msg);
                $('.ipd_uhid').val(encode_response.data.member_code);
                $('.ipd_patient_name').val(encode_response.data.patient_full_name);
                $('.gender_age').val(gender+ '/ '+ age);
                $('.company_name').val(encode_response.data.company_name);
                $('.admission_date').val(encode_response.data.admission_date);
                $('.discharge_date').val(encode_response.data.discharge_date);
                $('.ward_bed').val(ward_name+ '/ '+ bed_name);
                $('.department_name').val(encode_response.data.department_name);
                $('.total_paid_amount').val(total_paid_amount);
                $('.total_refund_amount').val(total_refund_amount);
                $('.totalHospitalServiceCharge').val(totalHospitalServiceCharge);
                $('.totalPharmacyCharge').val(totalPharmacyCharge);
                $('.totalHospitalDiscount').val(totalHospitalDiscount);
                $('.totalPharmacyDiscountAmt').val(totalPharmacyDiscountAmt);
                $('.total_ipd_patient_charge').val(total_ipd_patient_charge);
                $('.total_ipd_patient_discount').val(total_ipd_patient_discount);
                $('.total_paid_amount_after_refund_amount').val(total_paid_amount_after_refund_amount);
		$('.abha_id').val(encode_response.data.abha_id);
            }
            else
            {
                $('.return_response_msg').html(encode_response.msg);
                $('.ipd_uhid').val('');
                $('.ipd_patient_name').val('');
                $('.gender_age').val('');
                $('.company_name').val('');
                $('.admission_date').val('');
                $('.ward_bed').val('');
                $('.department_name').val('');
                $('.total_paid_amount').val('');
                $('.total_refund_amount').val('');
                $('.totalHospitalServiceCharge').val('');
                $('.totalPharmacyCharge').val('');
                $('.totalHospitalDiscount').val('');
                $('.totalPharmacyDiscountAmt').val('');
                $('.total_ipd_patient_charge').val('');
                $('.total_ipd_patient_discount').val('');
                $('.total_paid_amount_after_refund_amount').val('');
            }
        }
    });
    return false;
}

$(document).on('change','.pro_id', function(){
    const pro_id = $(this).val();
    const row = $(this).attr('data-row_id');
    const url = $(this).attr('data-url');
    const data = {
        'pro_id':pro_id,
        'row': row,
    }
    get_referral_doctor_by_proid(url,data,row);
})
function get_referral_doctor_by_proid(url,data,row)
{
    $.ajax({
        url: url,
        method: 'get',
        data: data,
        success: function(return_response) {
            var encode_response = jQuery.parseJSON(return_response);
            $('.referral_master_id_'+row).html(encode_response)
            console.log(encode_response);
            
        }
    });
    return false;
} 

$(document).on('change','.referral_master_id', function(){
    var rowid = $(this).find(':selected').attr('data-rowId');
    var mobile = $(this).find(':selected').attr('data-mobile');
    $('#doctor_mobile_'+rowid).html(mobile);
})




