<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use DB;

class TestCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:cron';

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
        $data['test_code'] = mt_rand(000,999).time();
        $data['gender_id'] = 1;
        $data['gender_name'] = 'Male';
        $data['normal_value_range'] = 1;
        $data['normal_value_detail'] = 1;
        $data['panic_value_lower'] = 1;
        $data['panic_value_higher'] = 1;
        $data['age_from_number'] = 1;
        $data['age_from_month_year_days'] = 1;
        $data['age_to_number'] = 1;
        $data['age_to_month_year_days'] = 'Male';
        DB::table('demo_lab_test_details')->insert($data);
    }
}
