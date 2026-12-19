<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Model\Cash_requisition_master;
use App\Model\Cash_requisition_detail;
use Carbon\Carbon;
class Old_cash_requisition_delete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Old_cash_requisition:requ_delete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Old cash requisition delete which before 15 days';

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
     * @return mixed
     */
    public function handle()
    {
        $result = Cash_requisition_master::where( 'created_at', '<=', Carbon::now()->subDays(15))->delete();        
        if ($result) {
            $this->info('Data delete successfully');
        }
    }
}
