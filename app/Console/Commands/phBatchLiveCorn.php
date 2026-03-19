<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pharmacy\{
    Ph_grn_batches,
    Ph_batch_live_stock
};

class phBatchLiveCorn extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'phBatchLiveCorn:corn';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $results = Ph_grn_batches::get();
        $data = [];
        $today =  date('Y-m-d', time());
        $from_date = date("Y-m-d 00:00:00", strtotime($today));
        $to_date = date("Y-m-d 23:59:59", strtotime($today));
        $qry = Ph_batch_live_stock::whereBetween('created_at',[$from_date,$to_date])->first();
        if($qry==false)
        {
            foreach($results as $result)
            {
                $data[] = [
                    'ph_item_id' =>$result->item_id,
                    'item_name' =>$result->item_name,
                    'ph_grn_batch_id' =>$result->id,
                    'batch_no' =>$result->batch_no,
                    'unit' =>$result->unit,
                    'category' =>$result->category,
                    'mrp' =>$result->mrp,
                    'sale_rs' =>$result->sale_rs,
                    'sys_qty' =>$result->sys_qty,
                    'loose_qty' =>$result->loose_qty,
                    'expiry_date' =>$result->expiry_date,
                    'ptr' =>$result->ptr,
                    'status' =>$result->status,
                    'timestamp' =>time(),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
            }
            Ph_batch_live_stock::insert($data);
            return response()->json([
                'success' => true,
                'message' => 'Data Inserted Successfully.',
            ], 200);
        }
        else
        {
            return response()->json([
                'success' => false,
                'message' => 'Data Already Inserted.',
            ], 409);
        }
    }
}
