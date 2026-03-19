<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Incentive\Incentive_incentive_master;
use App\Models\IPD\IPD_Consultation;
class MasterAccountController extends Controller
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
        if($data['request_type']=='admitted')
        {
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
            $totalWriteOfAmount = $patientBill['write_of_amount'];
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
                $patient_total_charge_for_incentive = ((($totalPatientPaid + $totalTds + $totalWriteOfAmount) - $totalRefund) + $totalOutStanding) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
            
                $doctor_current_fee = $consult->current_salary;
                $doctor_incentive_percent = $consult->incentive_percent;
                $total_incentive_amount = (($patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;
            }
            $patient_total_charge_for_incentive;
            $hospi_ph_implt = $totalHospitalChargeAfterDiscount + ($totalPharmacyCharge);



            $settle_settle_patient_hospital_charge_for_incentive = 0;
            $settle_patient_pharmacy_charge_for_incentive = 0;
            $settle_patient_implant_charge_for_incentive = 0;
            $settle_patient_total_charge_for_incentive = 0;
            if($settlementStatus==1)
            {
                
                foreach($check_incentives as $check_incentive)
                {
                    ######### check incentive free or paid  ##########
                    ##### if paid then add other charges as per selection
                    $incentive_for = $check_incentive->incentive_for;
                    if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==1)
                    {
                        $settle_incentive_status='Paid';
                    }
                    ##### if free then incentive charge is 1000/-
                    if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==0)
                    {
                        
                        $settle_incentive_status='Free';
                    }
                    ##### get hospital incentive status
                    if($check_incentive->incentive_for=='hospital' && $check_incentive->permission_status==1)
                    {
                        $settle_hospital_incentive="Paid";
                        $settle_patient_hospital_charge_for_incentive = $patientBill['totalHospitalChargeAfterDiscount'];
                    }
                    ##### get hospital incentive status
                    if($check_incentive->incentive_for=='pharmacy' && $check_incentive->permission_status==1)
                    {
                        $settle_pharmacy_incentive="Paid";
                        $settle_patient_pharmacy_charge_for_incentive = $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                    }
                    ##### get hospital incentive status
                    if($check_incentive->incentive_for=='implant' && $check_incentive->permission_status==1)
                    {
                        $implant_incentive="Paid";
                        $settle_patient_implant_charge_for_incentive = $patientBill['total_pharmacy_implant_charge'];
                    }
                    if($check_incentive->incentive_for=='incentive_amt' && $check_incentive->permission_status!=0)
                    {
                        $settle_free_patient_total_charge_for_incentive = $check_incentive->permission_status;
                    }
                }
                
                $settle_patient_total_charge_for_incentive = 0;
                if($settle_incentive_status=="Free")
                {
                    $settle_free_patient_total_charge_for_incentive = $settle_free_patient_total_charge_for_incentive;
                }
                else
                {
                    $settle_free_patient_total_charge_for_incentive = 0;
                }
                if($settle_incentive_status=="Paid")
                {
                    // $settle_patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['write_of_amount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($settle_patient_hospital_charge_for_incentive + $settle_patient_pharmacy_charge_for_incentive + $settle_patient_implant_charge_for_incentive);

                    $settle_patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($settle_patient_hospital_charge_for_incentive + $settle_patient_pharmacy_charge_for_incentive + $settle_patient_implant_charge_for_incentive);
                
                    $doctor_current_fee = $consult['current_salary'];
                    $doctor_incentive_percent = $consult['incentive_percent'];

                    $total_incentive_amount = (($settle_patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;
                }



                $settle_hospi_ph_implt = $patientBill['totalHospitalChargeAfterDiscount'] + ($patientBill['totalPharmacyCharge']);

                $settle_total_hosptal_charge_after_discount += $patientBill['totalHospitalServiceCharge'];
                $settle_total_pharmacy_charge_after_discount += $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                $settle_total_implant_charge_after_discount += $patientBill['total_pharmacy_implant_charge'];
                $settle_total_hospi_ph_implt += $hospi_ph_implt;
                $settle_total_paid_amount += $patientBill['totalPaidAmount'];
                $settle_total_tds_amount += $patientBill['totalTdsAmount'];
                $settle_total_refund_amount += $patientBill['totalRefundAmount'];
                $settle_total_due_amount += $patientBill['totalDueAmount'];
                $settle_total_patient_total_charge_for_incentive += $settle_patient_total_charge_for_incentive;
                $settle_total_free_patient_total_charge_for_incentive += $settle_free_patient_total_charge_for_incentive;
                $settle_total_patient_bill_amt += $patientBill['totalNetCharge'];
            }
        }
        ############################################################################################################################
        if($data['request_type']=='personal')
        {

            $checkPersonal = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$data['ipid_opid'],'doctor_id'=>$data['doctor_id']])->first();
            $personalPatientBill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($data['ipid_opid'],$data['uhid']);
            
            $personalIncentivePercent = get_member_detail_by_member_id(get_member_by_code($data['doctor_id'])->id)->personal_incentive_percent;
            
            $checkPersonalSettlement = DB::table('incentive_incentive_masters')->where(['company_id'=>$data['company_id'],'incentive_for'=>'checkSettlement','permission_status'=>'1'])->first();
            $personalSettleFlag = 0; $settlePersonalIncAmount = 0; $unsettlePersonalIncAmount = 0; 
            if($checkPersonalSettlement)
            {
                if($personalPatientBill['totalDueAmount']==0)
                {
                    
                    $settlePersonalIncAmount = ($personalPatientBill['totalNetCharge'] * $personalIncentivePercent)/100;
                    $personalSettleFlag = 1;
                }
            }                                        
            else
            {
                $personalSettleFlag = 0;
                $unsettlePersonalIncAmount = ($personalPatientBill['totalNetCharge'] * $personalIncentivePercent)/100;
            }
            
            $personalIncAmount = ($personalPatientBill['totalNetCharge'] * $personalIncentivePercent)/100;
            $totalPersonalIncAmount += $personalIncAmount;
            $totalSettlePersonalIncAmt += $settlePersonalIncAmount;
            $totalUnsettlePersonalIncAmt += $unsettlePersonalIncAmount;
        }
        if($data['request_type']=='interDepartment')
        {
            $checkInterDep = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$data['ipid_opid'],'doctor_id'=>$data['doctor_id']])->first();
            $interDeptPatientBill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($data['ipid_opid'],$data['uhid']);
            $interDeptIncentivePercent = get_member_detail_by_member_id(get_member_by_code($data['doctor_id'])->id)->personal_incentive_percent;
            
            $checkInterDeptSettlement = DB::table('incentive_incentive_masters')->where(['company_id'=>$data['company_id'],'incentive_for'=>'checkSettlement','permission_status'=>'1'])->first();
            $interDeptFlag = 0; $settleInterDeptIncAmount = 0; $unsettleInterDeptIncAmount = 0;
            if($checkInterDeptSettlement)
            {
                if($interDeptPatientBill['totalDueAmount']==0)
                {
                    $interDeptFlag = 1;
                    $settleInterDeptIncAmount = ($interDeptPatientBill['totalNetCharge'] * $interDeptIncentivePercent)/100;
                }
            }
            else
            {
                $interDeptFlag = 0;
                $unsettleInterDeptIncAmount = ($interDeptPatientBill['totalNetCharge'] * $interDeptIncentivePercent)/100;
            }
            
            $interDeptIncAmount = ($interDeptPatientBill['totalNetCharge'] * $interDeptIncentivePercent)/100;
            $totalInterDeptIncAmount += $interDeptIncAmount;
            $totalSettleInterDeptIncAmt += $settleInterDeptIncAmount;
            $totalUnsettleInterDeptIncAmt += $unsettleInterDeptIncAmount;
        }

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
            'totalWriteOfAmount' => $totalWriteOfAmount,
            'totalRefund' =>$totalRefund,
            'totalOutStanding' =>$totalOutStanding,
            'patient_total_charge_for_incentive' =>$patient_total_charge_for_incentive,
            'free_patient_total_charge_for_incentive' =>$free_patient_total_charge_for_incentive,
            'totalPatientBill' =>$totalPatientBill,
            'settlementStatus' => $settlementStatus,
            'checkSettlement'=>$checkSettlement,
            'settle_patient_total_charge_for_incentive'=> $settle_patient_total_charge_for_incentive,
            'settle_free_patient_total_charge_for_incentive' => $settle_free_patient_total_charge_for_incentive,
            'settlePersonalIncAmount'=>$settlePersonalIncAmount,
            'personalIncAmount'=>$personalIncAmount,
            'totalPersonalIncAmount' => $totalPersonalIncAmount,
            'totalSettlePersonalIncAmt' => $totalSettlePersonalIncAmt,
            'interDeptIncAmount'=>$interDeptIncAmount,
            'settleInterDeptIncAmount' => $settleInterDeptIncAmount,
            'incentive_status'=>$incentive_status,
            'settle_incentive_status' => $settle_incentive_status,
        ];
        return (array_merge($data, $ipdData));
        
    }
    
}
