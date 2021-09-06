<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartState;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesByAreaChart extends BaseChart
{
    public ?string $name = 'sales_by_area_chart';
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

        $areas = DB::table('municipalities')
                        ->selectRaw('municipalities.id, municipalities.name, SUM(carts.gross_profit) as total_sales')
                        ->join('customers', 'customers.municipality_id', '=', 'municipalities.id')
                        ->join('carts', 'carts.customer_id', '=', 'customers.id')
                        ->whereDate('carts.receipt_date', '>=', $startDate)
                        ->whereDate('carts.receipt_date', '<=', $endDate)
                        ->where('carts.state', '!=', CartState::DRAFT)
                        ->groupBy('municipalities.id', 'municipalities.name')
                        ->get();

        $labels = [];
        $data = [];

        foreach($areas as $area) {
            $labels[] = $area->name;
            $data[] = $area->total_sales;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Area Total Sales ', $data);
    }
}