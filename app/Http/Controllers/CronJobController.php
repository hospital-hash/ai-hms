<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pharmacy\{
    Ph_grn_batches,
    Ph_batch_live_stock,
    Ph_intra_store_batch_stock,
    Ph_intra_store_batch_live_stock,
};
use App\Models\Store\{
    Store_backdate_grn_batch,
    StoreGrnBatch,
    Store_backdate_grn_department_batch,
    StoreGrnDepartmentBatch
};
use DB;

class CronJobController extends Controller
{
    static function generatePhbatchLiveStock()
    {
        $results = Ph_grn_batches::get();
        $data = [];
        $today =  date('Y-m-d', time());
        $from_date = date("Y-m-d 00:00:00", strtotime($today));
        $to_date = date("Y-m-d 23:59:59", strtotime($today));

        $qry = Ph_batch_live_stock::whereBetween('created_at',[$from_date,$to_date])->first();

        if ($qry == false) {
            // Begin the transaction
            DB::beginTransaction();

            try {
                foreach ($results as $result) {
                    $data[] = [
                        'ph_item_id' => $result->item_id,
                        'item_name' => $result->item_name,
                        'ph_grn_batch_id' => $result->id,
                        'batch_no' => $result->batch_no,
                        'unit' => $result->unit,
                        'category' => $result->category,
                        'mrp' => $result->mrp,
                        'sale_rs' => $result->sale_rs,
                        'sys_qty' => $result->sys_qty,
                        'loose_qty' => $result->loose_qty,
                        'expiry_date' => $result->expiry_date,
                        'ptr' => $result->ptr,
                        'status' => $result->status,
                        'timestamp' => time(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                $chunkData = array_chunk($data, 2000);
                foreach ($chunkData as $chunk) {
                    Ph_batch_live_stock::insert($chunk);
                }

                // Commit the transaction
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Data Inserted Successfully.',
                ], 200);

            } catch (\Exception $e) {
                // Rollback the transaction if anything goes wrong
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to insert data: ' . $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Data Already Inserted.',
            ], 409);
        }
    }
    static function generatePhIntraStorebatchLiveStock()
    {
        $results = Ph_intra_store_batch_stock::with([
            'getGrnBatchRow' => function ($query) {
                $query->select(['id', 'batch_no']);
            }
            ])->where('loose_qty','!=',0)->get();
        $data = [];
        $today =  date('Y-m-d', time());
        $from_date = date("Y-m-d 00:00:00", strtotime($today));
        $to_date = date("Y-m-d 23:59:59", strtotime($today));
        $qry = Ph_intra_store_batch_live_stock::whereBetween('created_at',[$from_date,$to_date])->first();

        if ($qry == false) {
            // Begin the transaction
            DB::beginTransaction();

            try {
                foreach ($results as $result) {
                    if($result->intra_store_id==true)
                    {
                        $data[] = [
                            
                                'ph_intra_store_id' => $result->intra_store_id,
                                'intra_store_name' => $result->intra_store_name,
                                'ph_item_id' => $result->item_id,
                                'item_name' => $result->item_name,
                                'ph_grn_batch_id' => (@$result->getGrnBatchRow->id) ? @$result->getGrnBatchRow->id : 1,
                                'batch_no' => $result->batch_no,
                                'unit' => $result->unit,
                                'category' => $result->category,
                                'mrp' => $result->mrp,
                                'sale_rs' => $result->sale_rs,
                                'sys_qty' => $result->sys_qty,
                                'loose_qty' => $result->loose_qty,
                                'expiry_date' => $result->expiry_date,
                                'ptr' => $result->ptr,
                                'status' => $result->status,
                                'timestamp' => time(),
                                'created_at' => now(),
                                'updated_at' => now(),
                        
                        ];
                    }
                }
                $chunkData = array_chunk($data, 3000);
                foreach ($chunkData as $chunk) {
                    Ph_intra_store_batch_live_stock::insert($chunk);
                }

                // Commit the transaction
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Data Inserted Successfully.',
                ], 200);

            } catch (\Exception $e) {
                // Rollback the transaction if anything goes wrong
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to insert data: ' . $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Data Already Inserted.',
            ], 409);
        }
    }
    static function generateStoreBatchBackDateStock()
    {
        $results = StoreGrnBatch::get();
        $data = [];
        $today =  date('Y-m-d', time());
        $from_date = date("Y-m-d 00:00:00", strtotime($today));
        $to_date = date("Y-m-d 23:59:59", strtotime($today));

        $qry = Store_backdate_grn_batch::whereBetween('created_at',[$from_date,$to_date])->first();
        if ($qry == false) {
            // Begin the transaction
            DB::beginTransaction();

            try {
                foreach ($results as $result) {
                    $data[] = [
                        'store_item_master_id' => $result->item_id,
                        'store_item_master_code' => $result->item_code,
                        'store_item_master_name' => $result->item_name,
                        'store_store_unit_master_id' => ($result->item_unit_id) ? $result->item_unit_id : 5,
                        'store_store_unit_master_name' => $result->item_unit_name,
                        'batch_no' => $result->batch_no,
                        'sr_no' => $result->sr_no,
                        'model_no' => $result->model_no,
                        'exp_date' => $result->exp_date,
                        'store_company_master_code' => $result->company_id,
                        'store_company_master_name' => $result->company_name,
                        'total_quantity' => $result->total_quantity,
                        'ptr_amt' => $result->ptr_amt,
                        'mrp_amt' => $result->mrp_amt,
                        'store_tax_master_id' => 3,
                        'tax_amt' => $result->tax_amt,
                        'status' => $result->status,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                $chunkData = array_chunk($data, 2000);
                foreach ($chunkData as $chunk) {
                    Store_backdate_grn_batch::insert($chunk);
                }

                // Commit the transaction
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Data Inserted Successfully.',
                ], 200);

            } catch (\Exception $e) {
                // Rollback the transaction if anything goes wrong
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to insert data: ' . $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Data Already Inserted.',
            ], 409);
        }
    }
    static function generateStoreDepartmentBatchBackDateStock()
    {
        $results = StoreGrnDepartmentBatch::where('total_quantity','!=',0)->get();
        $data = [];
        $today =  date('Y-m-d', time());
        $from_date = date("Y-m-d 00:00:00", strtotime($today));
        $to_date = date("Y-m-d 23:59:59", strtotime($today));

        $qry = Store_backdate_grn_department_batch::whereBetween('created_at',[$from_date,$to_date])->first();
        if ($qry == false) {
            // Begin the transaction
            DB::beginTransaction();

            try {
                foreach ($results as $result) {
                    $data[] = [
                        'item_master_id' => $result->item_id,
                        'item_code' => $result->item_code,
                        'item_name' => $result->item_name,
                        'ph_intra_store_id' => ($result->department_id) ? $result->department_id : 5,
                        'department_name' => $result->department_name,
                        'unit_master_id' => ($result->item_unit_id) ? $result->item_unit_id : 5,
                        'item_unit_name' => $result->item_unit_name,
                        'batch_no' => $result->batch_no,
                        'model_no' => $result->model_no,
                        'exp_date' => $result->exp_date ?? now(),
                        'company_code' => $result->company_id ?? 2,
                        'company_name' => $result->company_name,
                        'total_quantity' => $result->total_quantity,
                        'ptr_amt' => $result->ptr_amt,
                        'mrp_amt' => $result->mrp_amt,
                        'tax_master_id' => ($result->tax_id >= 1 && $result->tax_id <= 8) ? $result->tax_id : null,
                        'tax_amt' => $result->tax_amt,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                $chunkData = array_chunk($data, 2000);
                foreach ($chunkData as $chunk) {
                    Store_backdate_grn_department_batch::insert($chunk);
                }

                // Commit the transaction
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Data Inserted Successfully.',
                ], 200);

            } catch (\Exception $e) {
                // Rollback the transaction if anything goes wrong
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to insert data: ' . $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Data Already Inserted.',
            ], 409);
        }
    }
}
