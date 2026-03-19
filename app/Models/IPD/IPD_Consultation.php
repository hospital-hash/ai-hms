<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\IPD\{
    Sub_ward, 
    IpdTpaPacakageCart,
    IpdProvisionalDiagnosis
};
use App\Models\{
    Member,
    Patient,
    Bed_master,
    Gender,
    Doctor_unit
};
use App\Models\MRD\{
    NursingCareIpdPharmacy
};
use App\Models\Pharmacy\{
    Ph_intra_store_issue_to_patient_cart
};
use App\Models\Admin\{
    TPA_Master,
};
use App\Models\HR_Payroll\Hospital_sub_department;
use Auth;

class IPD_Consultation extends Model
{
    protected $table = "ipd_consultations";
    use HasFactory;

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'member_code', 'patient_code');
    }
    ##########   all function for mediclaim     ##########
    // tpa tracker has many relationship
    function mediclaim_tpa_tracker()
    {
        return $this->hasMany('App\Models\Mediclaim\MediclaimTpaTracker','ipid','ip_id');
    }
    function getIpdPatientWithOtherDetails()
    {
        $query = DB::table('ipd_consultations as ic')
                 // ipd rows
                 ->select('ic.id','ic.member_code','ic.ip_id','ic.member_code','ic.update_timestamp','ic.company_name','ic.department_name','ic.bed_name','ic.created_at','ic.patient_type','ic.package_status',
                 // patient rows
                 'p.title','p.first_name','p.middle_name','p.last_name',
                 // sub wards rows
                 'sw.name'
                 )
                 ->leftJoin('patients as p','ic.member_code','=','p.patient_code')
                 ->leftjoin('sub_wards as sw','ic.sub_ward_id','=','sw.id')
                 ->where(['ic.consultation_type'=>Auth()->User()->user_type,'ic.status'=>1])
                 ->orderBy('ic.id','DESC')
                 ->get();
        return $query;
    }
    public function subWard()
    {
        return $this->belongsTo(Sub_ward::class, 'sub_ward_id', 'id');
    }

 
     public function bed()
    {
        return $this->belongsTo(Bed_master::class, 'bed_id', 'id');
        // bed_id is the foreign key in ipd_consultations
        // id is the primary key in bed_masters
    }
    public function tpaPackageCarts()
    {
        return $this->hasMany(IpdTpaPacakageCart::class, 'ipid', 'ip_id');
    }
    // Define the relationship to the Member (Doctor)
    public function admittedDoctor()
    {
        return $this->belongsTo(Member::class, 'doctor_id', 'member_code');
    }
    public function referralDoctor()
    {
        return $this->belongsTo(Member::class, 'referred_by_id', 'member_code');
    }
    public function nursingCareIpdPharmacies()
    {
        return $this->hasMany(NursingCareIpdPharmacy::class, 'ipd_consultation_id');
    }
    public function scopeForNursingUser($query, $filters = [])
    {
        $userId = $filters['user_id'] ?? Auth::id();

        return $query->select('ipd_consultations.id','ipd_consultations.appointment_number', 'ipd_consultations.ip_id','ipd_consultations.member_code','patient_full_name','ipd_consultations.sub_ward_id','doctor_id','department_name','bed_id')
            ->leftJoin('nursing_care_sub_ward_rights as ncswr', 'ncswr.sub_ward_id', '=', 'ipd_consultations.sub_ward_id')
            ->where('ncswr.user_id', $userId);
            
            // if (!empty($filters['ip_id'])) {
            //     $query->where('ipd_consultations.status', $filters['status']);
            // }
    }
    public function Ph_intra_store_issue_to_patient_cart()
    {
        return $this->hasMany(Ph_intra_store_issue_to_patient_cart::class, 'ip_id', 'ip_id');
    }
    static function getipdConsultRowByid($id)
    {
        return self::where(['id'=>$id])->select('id','member_code','ip_id','company_id')->first();
    }

    public function company()
    {
        return $this->belongsTo(TPA_Master::class, 'company_id', 'id');
    }
    public function gender()
    {
        return $this->belongsTo(Gender::class, 'gender', 'id');
    }
    public function hospitalSubDepartment()
    {
        return $this->belongsTo(Hospital_sub_department::class, 'department_id', 'id');
    }
    public function provisionalDiagnosis()
    {
        return $this->belongsTo(IpdProvisionalDiagnosis::class,'provisional_diagnosis','id');
    }
    public function doctorUnit()
    {
        return $this->belongsTo(Doctor_unit::class,'doctor_unit_id','id');
    }

   

    
}
