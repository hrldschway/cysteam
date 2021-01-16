<?php

namespace App\Console\Commands;

use App\Models\Medicine;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStock;

class LowStocksMonitoring extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stocks:low-stocks-monitoring';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a notification for items low on stocks';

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
        if (!empty(env('EMAIL_NOTIFIABLES'))) {
            $medicines = Medicine::all();

            $emails = explode("|", env('EMAIL_NOTIFIABLES'));
            foreach ($emails as $email) {
                    Mail::to($email)->send(new LowStock($medicines));
            }
        }
        
        $this->info('Low Stocks Monitoring');
    }
}
