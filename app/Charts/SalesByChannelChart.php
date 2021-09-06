<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartState;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesByChannelChart extends BaseChart
{
    public ?string $name = 'sales_by_channel_chart';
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

        $channels = DB::table('customer_categories')
                        ->selectRaw('customer_categories.id, customer_categories.category, SUM(carts.gross_profit) as total_sales')
                        ->join('customers', 'customers.customer_category_id', '=', 'customer_categories.id')
                        ->join('carts', 'carts.customer_id', '=', 'customers.id')
                        ->whereDate('carts.receipt_date', '>=', $startDate)
                        ->whereDate('carts.receipt_date', '<=', $endDate)
                        ->where('carts.state', '!=', CartState::DRAFT)
                        ->groupBy('customer_categories.id', 'customer_categories.category')
                        ->get();

        $labels = [];
        $data = [];

        foreach($channels as $channel) {
            $labels[] = $channel->category;
            $data[] = $channel->total_sales;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Channel Total Sales ', $data);
    }
}