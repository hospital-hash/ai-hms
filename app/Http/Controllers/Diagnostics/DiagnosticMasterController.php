<?php

namespace App\Http\Controllers\Diagnostics;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Diagnostic\{
    Diagnostic_radiology_reception,
    Diagnostic_radiology_reception_cart,
    Diagnostic_radiology_rights_master,
    Diagnostic_template_master,
};

class DiagnosticMasterController extends Controller
{
    static function get_diagnostic_rediology_reception_row($receipt_no,$request_no='')
    {
        return Diagnostic_radiology_reception::where(['receipt_no'=>$receipt_no,'request_id'=>$request_no])->first();
    }
}
