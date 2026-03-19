<?php

namespace App\Imports;

use App\Models\Admin\SOC_service;
use Maatwebsite\Excel\Concerns\ToModel;

class SocServiceChargeImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {  
        return new SOC_service([
            'company_id'=>$row[1],
            'billing_head_id'=>$row[3],
            'service_head_id'=>$row[5],
            'service_master_id'=>$row[7],
            'ward_id'=>$row[9],
            'soc_charge'=>$row[11],
            'code'=>$row[12],
            'status'=>1,
            'timestamp'=>time(),
            'created_at'=>date('Y-m-d H:i:s'),
            'updated_at'=>date('Y-m-d H:i:s'),
        ]);
    }
}
