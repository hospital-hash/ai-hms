<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Store\StoreStockAnalysis;
use DB;

class StoreCronJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'storeCronJob:daily';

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
        $store_items = DB::table('store_item_masters')
                    // ->select('store_item_masters.*','store_item_masters.id as str_item_id')
                    ->leftJoin('store_grn_batches','store_item_masters.id','=','store_grn_batches.item_id')->get();
        $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        $qry = StoreStockAnalysis::whereBetween('created_at',[$from_date,$to_date])->first();
        if($qry==false)
        {
            foreach($store_items as $store_item)
            {
                if($store_item->total_quantity=='')
                {
                    $quantity = 0;
                }
                else
                {
                    $quantity = $store_item->total_quantity;
                }
                $db = new StoreStockAnalysis;
                $db->item_id = get_store_item_master_by_code($store_item->code)->id;
                $db->item_code = $store_item->code;
                $db->item_name = $store_item->item_type_name;
                $db->opening_balance = $quantity;
                $db->today_item_stock = $quantity;
                $db->time_stamps = time();
                $db->save();
            }
        }
    }
}
