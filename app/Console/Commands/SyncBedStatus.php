<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SyncBedStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bed:sync-status {--date= : The date to sync (Y-m-d format)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync bed_masters data into ipd_bed_status';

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
        // Get the date parameter or use today's date
        $date = $this->option('date') ? Carbon::parse($this->option('date')) : Carbon::today();
        
        $this->info("Syncing bed status for date: {$date->toDateString()}");

        $beds = DB::table('bed_masters as bm')
            ->leftJoin('ipd_consultations as ic', function ($join) {
                $join->on('ic.bed_id', '=', 'bm.id')
                    ->where('ic.status', 1);
            })
            ->leftJoin('sub_wards as sw', 'sw.id', '=', 'bm.sub_ward_id')
            ->select(
                'bm.id as bed_id',
                'bm.bed_number',
                'bm.status as bed_status',
                'sw.ward_master_id as ward_master_id',
                'sw.id as sub_ward_id',
                'sw.name as sub_ward_name',
                'ic.id as ipd_id',
                'ic.department_id as department_id'
            )
            ->where('bm.status', '!=', 3)
            ->get();

        $inserted = 0;
        $skipped = 0;

        foreach ($beds as $bed) {
            // Check if bed already exists for this date
            $exists = DB::table('ipd_bed_statuses')
                ->where('bed_id', $bed->bed_id)
                ->whereDate('created_at', $date->toDateString())
                ->exists();

            if (!$exists) {
                DB::table('ipd_bed_statuses')->insert([
                    'ipid'          => $bed->ipd_id,
                    'department_id' => $bed->department_id,
                    'ward_id'       => $bed->ward_master_id,
                    'bed_id'        => $bed->bed_id,
                    'status'        => $bed->bed_status,
                    'updated_by_id' => null,
                    'created_at'    => $date,
                    'updated_at'    => $date,
                ]);
                $inserted++;
            } else {
                $skipped++;
            }
        }

        $this->info("Sync completed!");
        $this->info("Inserted: {$inserted} records");
        $this->info("Skipped: {$skipped} records (already exist)");

        return 0;
    }
}