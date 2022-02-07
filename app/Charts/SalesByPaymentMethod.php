<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartState;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SalesByPaymentMethod extends BaseChart
{
    public ?string $name = 'sales_by_payment_method';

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

        $carts = DB::table('carts')
                        ->select('payment_type', DB::raw('SUM(carts.gross_profit) as total'))
                        ->whereDate('carts.receipt_date', '>=', $startDate)
                        ->whereDate('carts.receipt_date', '<=', $endDate)
                        ->where('carts.state', CartState::COMPLETED)
                        ->groupBy('payment_type')
                        ->get();
        $labels = [];
        $data = [];

        foreach($carts as $supplier){
            $labels[] = $supplier->payment_type;
            $data[] = $supplier->total;
        }
    
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Sales of', $data);
    }
}