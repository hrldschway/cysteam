<?php

namespace App\Traits\Customer;

use App\Enums\CartState;
use App\Models\Cart;
use App\Models\Customer;

trait Pointable
{
    public function calculateRewardPoints(Customer $customer)
    {
        $earnedPoints = (int) Cart::selectRaw("SUM('points') as points")
            ->where('customer_id', $customer->id)
            ->where('state', CartState::COMPLETED)
            ->pluck('points')
            ->first();

        $customer->points = $earnedPoints;
        $customer->save();
    }
}
