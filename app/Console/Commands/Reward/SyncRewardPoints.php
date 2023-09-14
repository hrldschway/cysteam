<?php

namespace App\Console\Commands\Reward;

use App\Enums\CartState;
use App\Models\Cart;
use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SyncRewardPoints extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reward:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync the points from cart to rewards system.';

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
        try {
            $carts = Cart::where('points', '>', 0)
                ->whereHas('customer', function ($query) {
                    $query->whereNotNull('contact_number');
                })->where('reward_synced', 0)->where('state', CartState::COMPLETED)
                ->where('points', '>', 0)->limit(50)->orderByDesc('id')->get();
    
            if ($carts->count()) {
                foreach ($carts as $cart) {
                    
                    $postData = [
                        'name' => $cart->customer->name,
                        'mobile_number' => $cart->customer->contact_number,
                        'address' => $cart->customer->address,
                        'business_code' => env('BUSINESS_CODE'),
                        'business_group' => env('BUSINESS_GROUP'),
                        'source_id' => $cart->id,
                        'source_type' => get_class($cart),
                        'user_id' => $cart->user_id,
                        'points' => $cart->points,
                        'redeem_points' => $cart->redeemed_reward_points
                    ];

                    $response = Http::post(env('REWARD_POINTS_ENDPOINT'), $postData);
    
                    if ($response->successful()) {
                        $cart->update(['reward_synced' => 1]);
                        $this->info('Cart with ID ' . $cart->id . ' has been synced.');
                    } else {
                        $this->error('Failed to sync cart with ID: ' . $cart->id);
                    }
                }
            } else {
                $this->info('All records has been synced.');
            }
        } catch (\Throwable $th) { 
            $this->error('An error occurred: ' . $th->getMessage());
        }
    }
}
