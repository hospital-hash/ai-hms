<?php

namespace App\Exports;

use App\Models\Admin\SOC_service;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

use DB;
class SocServiceCharge implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function __construct($post_data)
    {
        $this->post_data = $post_data;
    }
    public function collection()
    {
        // dd($this->post_data);
        return DB::table('soc_services')
               ->select('soc_services.id as soc_service_id','soc_services.company_id as soc_company_id','tpa_masters.credit_compay as company_name',
               'soc_services.billing_head_id as soc_billing_head_id','billing_head_masters.name as billing_head_name',
               'soc_services.service_head_id as soc_service_head_id','service_heads.name as service_head_name',
               'soc_services.service_master_id as soc_service_master_id','service_masters.service_name as service_name',
               'soc_services.ward_id as soc_ward_id','ward_masters.name as ward_name',
               'soc_services.soc_charge as soc_charge','soc_services.code as soc_code')
               ->join('tpa_masters','soc_services.company_id','=','tpa_masters.id')
               ->join('billing_head_masters','soc_services.billing_head_id','=','billing_head_masters.id')
               ->join('service_heads','soc_services.service_head_id','=','service_heads.id')
               ->join('service_masters','soc_services.service_master_id','=','service_masters.id')
               ->join('ward_masters','soc_services.ward_id','=','ward_masters.id')
               ->where(['company_id'=>$this->post_data['company_id'],'ward_id'=>$this->post_data['ward_master_id']])
               ->get();
    }
    public function headings(): array
    {
        //Put Here Header Name That you want in your excel sheet 
        return [
            'Row ID',
            'Company ID',
            'Company Name',
            'Billing Head ID',
            'Billing Head Name',
            'Service Head ID',
            'Service Head Name',
            'Service Master ID',
            'Service Master Name',
            'Ward ID',
            'Ward Name',
            'Soc Charge',
            'Soc Code'
        ];
    }
}
