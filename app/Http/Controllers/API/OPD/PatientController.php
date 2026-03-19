<?php

namespace App\Http\Controllers\API\OPD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\{
    Patient,
};
use App\Models\OPD\{
    OPD_Consultation
};

class PatientController extends Controller
{
    function patient_list()
    {
        $data = Patient::select('patient_code as uhid','first_name','middle_name','last_name','dob','age','mobile','local_address','created_at')->get()->toArray();
        return response()->json(['data'=>$data]);
    }
    function opd_consultation()
    {
        $data = OPD_Consultation::select('receipt_no','member_code as uhid','op_id','first_name','middle_name','last_name','consultation_fee','payable_amt','fee_discount','paid_amount','pending_amount','payment_mode','created_at')->get()->toArray();
        return response()->json(['data'=>$data]);
    }
}
