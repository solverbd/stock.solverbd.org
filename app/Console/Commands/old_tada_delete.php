<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Model\Tada_master;
use App\Model\Tada_detail;
use Carbon\Carbon;
class old_tada_delete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'old_tada:delete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Old tada delete which before 15 days created';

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

        $result = Tada_master::where( 'created_at', '<=', Carbon::now()->subDays(15))->delete();
        if ($result) {
            $this->info('Data delete successfully');
        }
    }
}
