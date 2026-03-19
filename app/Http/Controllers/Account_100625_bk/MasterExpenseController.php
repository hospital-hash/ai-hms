<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Incentive\Incentive_incentive_master;
use App\Models\IPD\IPD_Consultation;
class MasterExpenseController extends Controller
{
    protected $table_name;

    public function __construct()
    {
        $this->table_name;
    }
    protected function get_results($table_name,$order_by,$limit)
    {
        return DB::table($table_name)->orderBy($order_by)->whereIn('status',[0,1])->paginate($limit);
    }
    protected function get_result_row($table_name,$where_condition)
    {
        return DB::table($table_name)->where($where_condition)->first();
    }
    protected function update_result_row($table_name,$where_condition,$update_data)
    {
        return DB::table($table_name)->where($where_condition)->update($update_data);
    }
    function calculateIpdIncentiveCommission(array $data): array
    {
        $settlementStatus = 0;
        $patientBill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($data['ipid_opid'],$data['uhid']);
        $ipdConsult = IPD_Consultation::select('member_code','ip_id','patient_full_name','company_name','department_name')->first();
        $checkSettlement = Incentive_incentive_master::where(['company_id'=>$data['company_id'],'incentive_for'=>'checkSettlement','permission_status'=>1])->first();
        if($checkSettlement)
        {
            if($patientBill['totalDueAmount']==0)
            {
                $settlementStatus = 1;
            }
            else
            {
                $settlementStatus = 0;
            }
        }
        else
        {
            $settlementStatus = 1;
        }
        $hospitalBill = $patientBill['totalHospitalServiceCharge'];
        $hospitalDiscount = $patientBill['totalHospitalDiscount'];
        $totalHospitalChargeAfterDiscount = $patientBill['totalHospitalChargeAfterDiscount'];
        $totalPharmacyCharge = $patientBill['totalPharmacyCharge'];
        $pharmacyDiscount = $patientBill['totalPharmacyDiscountAmt'];
        $totalPharmacyChargeAfterDiscount = $patientBill['totalPharmacyChargeAfterDiscount'];
        $pharmacyBill = $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
        $implantBill = $patientBill['total_pharmacy_implant_charge'];
        $implantDiscount = $patientBill['total_pharmacy_implant_discount_amt'];
        $totalImplantChargeAfterDiscount = $patientBill['totalImplantChargeAfterDiscount'];
        $totalPatientBill = $patientBill['totalNetCharge'];
        $totalPatientPaid = $patientBill['totalPaidAmount'];
        $totalTds = $patientBill['totalTdsAmount'];
        $totalRefund = $patientBill['totalRefundAmount'];
        $totalOutStanding = $patientBill['totalDueAmount'];
        
        ##### variable for patient hospital & pharmacy charge
        $incentive_hospital_charge=0;$incentive_pharmacy_charge=0;$incentive_implant_charge=0;
        ##########  calculate incentive amount  #########
        ##### variable for calculate incentive amount 
        $incentive_status=''; $total_incentive_amount=0; $freeIncentiveAmount = 0;
        $hospital_incentive=0;$pharmacy_incentive=0;$implant_incentive=0;
        ##### get incentive results as per comapnay
        $check_incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$data['company_id']])->get();
        ####  loop for get incentive status
        $patient_hospital_charge_for_incentive = 0;
        $patient_pharmacy_charge_for_incentive = 0;
        $patient_implant_charge_for_incentive = 0;
        $patient_total_charge_for_incentive = 0;
        foreach($check_incentives as $check_incentive)
        {
            ######### check incentive free or paid  ##########
            ##### if paid then add other charges as per selection
            $incentive_for = $check_incentive->incentive_for;
            if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==1)
            {
                $incentive_status='Paid';
            }
            ##### if free then incentive charge is 1000/-
            if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==0)
            {
                
                $incentive_status='Free';
            }
            ##### get hospital incentive status
            if($check_incentive->incentive_for=='hospital' && $check_incentive->permission_status==1)
            {
                $hospital_incentive="Paid";
                $patient_hospital_charge_for_incentive = $totalHospitalChargeAfterDiscount;
            }
            ##### get hospital incentive status
            if($check_incentive->incentive_for=='pharmacy' && $check_incentive->permission_status==1)
            {
                $pharmacy_incentive="Paid";
                $patient_pharmacy_charge_for_incentive = $pharmacyBill;
            }
            ##### get hospital incentive status
            if($check_incentive->incentive_for=='implant' && $check_incentive->permission_status==1)
            {
                $implant_incentive="Paid";
                $patient_implant_charge_for_incentive = $implantBill;
            }
            if($check_incentive->incentive_for=='incentive_amt' && $check_incentive->permission_status!=0)
            {
                $free_patient_total_charge_for_incentive = $check_incentive->permission_status;
            }
        }
        
        $patient_total_charge_for_incentive = 0;
        if($incentive_status=="Free")
        {
            $free_patient_total_charge_for_incentive = $free_patient_total_charge_for_incentive;
        }
        else
        {
            $free_patient_total_charge_for_incentive = 0;
        }
        if($incentive_status=="Paid")
        {
            $patient_total_charge_for_incentive = ((($totalPatientPaid + $totalTds) - $totalRefund) + $totalOutStanding) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
        
            $doctor_current_fee = $consult->current_salary;
            $doctor_incentive_percent = $consult->incentive_percent;
            $total_incentive_amount = (($patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;
        }
        $patient_total_charge_for_incentive;
        $hospi_ph_implt = $totalHospitalChargeAfterDiscount + ($totalPharmacyCharge);
    
        $ipdData = [
            'patient_name' => $ipdConsult->patient_full_name,
            'company_name' => $ipdConsult->company_name,
            'department_name' => $ipdConsult->department_name,
            'hospitalCharge' =>$hospitalBill,
            'hospitalDiscount' =>$hospitalDiscount,
            'totalPharmacyCharge' =>$totalPharmacyCharge,
            'totalPharmacyDiscount' =>$pharmacyDiscount,
            'totalPharmacyChargeAfterDiscount' => $totalPharmacyChargeAfterDiscount,
            'implantBill' =>$implantBill,
            'implantDiscount' =>$implantDiscount,
            'implantChargeAfterDiscount' => $totalImplantChargeAfterDiscount,
            'hospi_ph_implt' =>$hospi_ph_implt,
            'totalPatientPaid'=>$totalPatientPaid,
            'totalTds' =>$totalTds,
            'totalRefund' =>$totalRefund,
            'totalOutStanding' =>$totalOutStanding,
            'patient_total_charge_for_incentive' =>$patient_total_charge_for_incentive,
            'free_patient_total_charge_for_incentive' =>$free_patient_total_charge_for_incentive,
            'totalPatientBill' =>$totalPatientBill,
            'settlementStatus' => $settlementStatus,
            'checkSettlement'=>$checkSettlement,
        ];
        return (array_merge($data, $ipdData));
        
    }
    
}
