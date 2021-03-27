<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Models\Cart;
use App\Models\Customer;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesByMunicipality extends BaseChart
{
    public ?string $name = 'sales_by_municipality';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $carts = Cart::all();
        // $carts = DB::table('carts')
        //                 ->select('customer_id', DB::raw('count(*) as total'))
        //                 ->groupBy('customer_id')
        //                 ->get();
        $labels = [];
        $data = [];

        foreach($carts as $cart) {
            if($cart->customer) {
                if(!in_array($cart->customer->municipality, $labels)) {
                    $labels[] = $cart->customer->municipality;
                    $data[] = 1;
                }
                $data[]++;
            } else {
                $labels[] = 'None';
            }
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Number of Customer in', $data);
    }
}