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
            $this->info('Searching for carts with unsynced rewards...');
            $carts = Cart::selectRaw('carts.*')
                ->join('customers', 'customers.id', 'carts.customer_id')
                ->where('carts.points', '>', 0)
                ->where('carts.reward_synced', false)
                ->where('carts.state', CartState::COMPLETED)
                ->whereNotNull('customers.contact_number')
                ->orderByDesc('carts.id')
                ->limit(50)
                ->get();

            $progressBar = $this->output->createProgressBar($carts->count());
            foreach ($carts as $cart) {
                $postData = [
                    'name' => $cart->customer->name,
                    'mobile_number' => $cart->customer->contact_number,
                    'address' => 'Bagong Sikat, PPC',
                    'business_code' => env('BUSINESS_CODE'),
                    'business_group' => env('BUSINESS_GROUP'),
                    'source_id' => $cart->id,
                    'source_type' => get_class($cart),
                    'user_id' => $cart->user_id,
                    'points' => $cart->points,
                    'redeem_points' => $cart->redeemed_reward_points
                ];
                $response = Http::post(env('REWARD_POINTS_ENDPOINT') . '/api/rewards', $postData);
                if ($response->successful()) {
                    $cart->update(['reward_synced' => 1]);
                    $this->newLine();
                    $this->info('Cart with ID ' . $cart->id . ' has been synced.');
                } else {
                    $this->newLine();
                    $this->error('Failed to sync cart with ID: ' . $cart->id);
                }
                $progressBar->advance();
            }
            $progressBar->finish();
            $this->newLine();
            $this->info('All carts have been synced to rewards server.');
        } catch (\Throwable $th) {
            throw ($th);
            $this->error('An error occurred: ' . $th->getMessage());
        }
    }
}
