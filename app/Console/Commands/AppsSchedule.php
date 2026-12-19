<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Model\Log_info;
use Carbon\Carbon;
class AppsSchedule extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:appschedule';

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
     * @return mixed
     */
    public function handle()
    {
        // $message = Log_info::latest()->take(5)->delete();
        // echo "delete";
        // echo "return";
    }
}
