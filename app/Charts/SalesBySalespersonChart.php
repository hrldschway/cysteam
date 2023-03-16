<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartState;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesBySalespersonChart extends BaseChart
{
    public ?string $name = 'sales_by_salesperson_chart';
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
                    ->selectRaw('users.id, users.name, SUM(carts.gross_profit) as gross_profit')
                    ->leftJoin('salespersons', 'salespersons.id', '=', 'carts.salesperson_id')
                    ->leftJoin('users', 'users.id', '=', 'salespersons.user_id')
                    ->whereDate('carts.receipt_date', '>=', $startDate)
                    ->whereDate('carts.receipt_date', '<=', $endDate)
                    ->where('carts.state', CartState::COMPLETED)
                    ->groupBy('users.id', 'users.name')
                    ->get();

        $labels = [];
        $data = [];

        foreach($carts as $cart) {
            if ($cart->name) {
                $labels[] = $cart->name;
            } else {
                $labels[] = 'None';
            }

            $data[] = $cart->gross_profit;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Salesperson Total Sales ', $data);
    }
}