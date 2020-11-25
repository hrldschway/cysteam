<?php

namespace App\Traits;

use Illuminate\Http\Request;

trait ComputeSaleTrait {

    public function compute(Request $request, $cartItems) {
        $vatableSales = 0;
        $vatAmount = 0;
        $totalAmount = 0;
        $costOfSales = 0;
        $grossProfit = 0;
        $netAmount = 0;

        foreach($cartItems as $cartItem) {

        }
    }

}
