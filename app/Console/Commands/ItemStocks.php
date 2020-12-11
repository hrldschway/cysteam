<?php

namespace App\Console\Commands;

use App\Models\Inventory;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class ItemStocks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'item:stocks';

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
        $inventories = Inventory::whereHas('medicine')->get();
        foreach ($inventories as $inventory) {
            if($inventory->quantity <= $inventory->medicine->reorder_point) {
                // $users = User::all();
        
                // foreach ($users as $user) {
                //     Mail::raw("{$inventory->quantity} stocks left on {$inventory->medicine->name}", function ($message) use ($user) {
                //         $message->from(config('mail.mailers.smtp.host'));
                //         $message->to($user->email)->subject('Item expiration');
                //     });
                // }
            }
        }

        $this->info('Stocks notification');
    }
}
