<?php

namespace App\Http\Controllers\Complain;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Models\Complain\{
    Complain_type_master,
    Complain_ticket,
    Complain_ticket_response,
    Complain_user_complain_write
};

class MaintenanceMasterController extends Controller
{
    static function getUsersAsPerComplainTypeMasterById($id)
    {
        return Complain_user_complain_write::select('id','user_id','complain_type_master_id')->where(['complain_type_master_id'=>$id])->get()->toArray();
    }
}
