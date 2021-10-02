<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartState;
use App\Models\Cart;
use App\Models\Customer;
use Carbon\Carbon;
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
        $start = now();
        $end = now();

        if (!$request->start && !$request->end) {
            $startDate = Carbon::parse($start)->format('Y-m-d');
            $endDate = Carbon::parse($end)->format('Y-m-d');
        }

        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $carts =  DB::table('carts')
                    ->selectRaw('municipalities.id, municipalities.name, SUM(carts.total_sales) as total_sales')
                    ->leftJoin('customers', 'customers.id', '=', 'carts.customer_id')
                    ->leftJoin('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
                    ->whereDate('carts.receipt_date', '>=', $startDate)
                    ->whereDate('carts.receipt_date', '<=', $endDate)
                    ->where('carts.state', '!=', CartState::DRAFT)
                    ->groupBy('municipalities.id', 'municipalities.name')
                    ->get();

        $labels = [];
        $data = [];

        foreach($carts as $cart) {
            if ($cart->name) {
                $labels[] = $cart->name;
            } else {
                $labels[] = 'None';
            }

            $data[] = $cart->total_sales;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Total Sales in ', $data);
    }
}