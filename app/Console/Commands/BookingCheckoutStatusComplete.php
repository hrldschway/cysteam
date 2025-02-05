<?php

namespace App\Console\Commands;

use App\Enums\CheckoutStateType;
use App\Models\Booking;
use Illuminate\Console\Command;

class BookingCheckoutStatusComplete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'checkout-status:completed';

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
        Booking::where('checkout_status', CheckoutStateType::DRAFT)
            ->update(['checkout_status' => CheckoutStateType::COMPLETED]);

        $this->info('All the bookings checkout statuses was successfully completed.');
    }
}
