<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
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
    
}
