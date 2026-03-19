<?php

namespace App\Exports\Mediclaim;

use App\Models\MediclaimSurgicalPackage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use DB;
class MediclaimSurgicalPackageExport implements FromCollection, WithHeadings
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
        return DB::table('mediclaim_surgical_packages')
               ->select('id','code','tpa_id','tpa_name','billing_head_master_id','billing_head_master_name','package_id','package_name','ward_master_id','ward_name','package_price','service_status','pharmacy_status','status')
               ->where(['tpa_id'=>$this->post_data['tpa_master_id'],'ward_master_id'=>$this->post_data['ward_master_id']])
               ->get();
    }
    public function headings(): array
    {
        //Put Here Header Name That you want in your excel sheet 
        return [
            'Row ID',
            'Code',
            'Company ID',
            'Company Name',
            'Billing Head ID',
            'Billing Head Name',
            'Package ID',
            'Package Name',
            'Ward ID',
            'Ward Name',
            'Package Charge',
            'Service Status',
            'Pharmacy Status',
            'Status',
        ];
    }
}
