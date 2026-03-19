<?php

namespace App\Imports\Mediclaim;

use App\Models\Mediclaim\MediclaimSurgicalPackage;
use Maatwebsite\Excel\Concerns\ToModel;

class MediclaimSurgicalPackageImport implements ToModel
{
    private $data; 

        public function __construct(array $data = [])
        {
            $this->data = $data; 
        }
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new MediclaimSurgicalPackage([
            'code' => $row[1],
            'tpa_id' => $row[2],
            'tpa_name' => get_company_by_id($row[2])->credit_compay,
            'billing_head_master_id' => $row[4],
            'billing_head_master_name' => $row[5],
            'package_id' => $row[6],
            'package_name' => get_surgical_package_masters_row_by_id($row[6])->name,
            'ward_master_id' => $row[8],
            'ward_name' => get_ward_master_by_id($row[8])->name,
            'package_price' => $row[10],
            'package_img' => '',
            'package_for' => 'IPD',
            'service_status' => $row[11],
            'pharmacy_status' => $row[12],
            'status' => $row[13],
            'created_by_id' => Auth()->User()->id,
            'center_code' => Auth()->User()->center_code,
            'created_by_name' => Auth()->User()->name,
            'time_stamp' => time(),            
        ]);
    }
}
