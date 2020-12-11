<?php

namespace App\Console\Commands;

use App\Models\Inventory;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class ItemExpiration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'item:expiration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Send a notification for an item that is nearing it's expiration date";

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
        $inventory = Inventory::find(1);
        
        foreach ($inventory->lots as $lot) {
            $now = Carbon::now();
            $end = Carbon::parse($lot->expiration_date);
            $length = $end->diffInDays($now);
        }

        // $users = User::all();
        
        // foreach ($users as $user) {
        //     Mail::raw("{$inventory->medicine->name} will expire in {$length} days.", function ($message) use ($user) {
        //         $message->from(config('mail.mailers.smtp.host'));
        //         $message->to($user->email)->subject('Item expiration');
        //     });
        // }

        $this->info('Expiration notification');
    }
}
