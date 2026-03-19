<?php

namespace App\Models\OPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\Member;


class OPD_Consultation extends Model
{
    protected $table = "opd_consultations";
    use HasFactory;
    public $order_mode = 'OPD';
    public $parameters = '';
    public $qr_code_name = '';
    public $currentTimeStamp = '';
    public $current_from_date = '';
    public $current_to_date = '';
    function __construct()
    {
        $this->currentTimeStamp = time();
        $this->qr_code_name = time().mt_rand(00,99);
        $this->parameters = array('id'=>'','timestamp'=>'');
        $this->current_from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $this->current_to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        // $this->uuid = Str::uuid()->toString();

    }

    function getOpdPatientWithOtherDetails()
    {
        $query = DB::table('opd_consultations as oc')
                    // ipd rows
                    ->select('oc.id','oc.member_code','oc.op_id','oc.timestamp','oc.company_id','oc.department_id','oc.created_at',
                    // patient rows
                    'p.title','p.first_name','p.middle_name','p.last_name',
                    // company row
                    'hsd.name as department_name',
                    'tm.credit_compay'
                    )
                    ->leftJoin('patients as p','oc.member_code','=','p.patient_code')
                    // ->leftJoin('members as m','oc.doctor_id','=','m.member_code')
                    // ->leftJoin('member_details as md','m.id','=','md.member_id')
                    ->leftjoin('hospital_sub_departments as hsd','oc.department_id','=','hsd.id')
                    ->leftjoin('tpa_masters as tm','oc.company_id','=','tm.id')
                    ->where(['oc.consultation_type'=>Auth()->User()->user_type])
                    ->whereIn('oc.status',[0,1])
                    ->whereBetween('oc.created_at',[$this->current_from_date,$this->current_to_date])
                    ->get();
        return $query;
    }
    // Define the inverse of the one-to-many relationship
    public function doctor()
    {
        return $this->belongsTo(Member::class, 'doctor_id', 'member_code');
    }

}
