<?php

namespace App\Console\Commands;

use App\Models\Lot;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class InventoryExpiration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:expiration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove expired product from inventory';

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
        $lots = Lot::whereHas('inventories')->get();

        foreach ($lots as $lot) {
            if (Carbon::parse($lot->expiration_date) >= Carbon::today()) {
                if (Carbon::parse($lot->expiration_date)->subDays(15)->diffInDays(Carbon::today()) <= 15) {
                    dump($lot->expiration_date);
                }
            }
        }
    }
}
