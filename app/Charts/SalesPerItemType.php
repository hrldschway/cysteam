<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartState;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SalesPerItemType extends BaseChart
{
    public ?string $name = 'sales_by_item_type';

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

        $items = DB::table('items')
                        ->selectRaw('items.item_type, SUM(cart_items.gross_profit) as total_sales')
                        ->join('cart_items', 'cart_items.item_id', '=', 'items.id')
                        ->join('carts','carts.id', '=', 'cart_items.cart_id')
                        ->whereDate('cart_items.receipt_date', '>=', $startDate)
                        ->whereDate('cart_items.receipt_date', '<=', $endDate)
                        ->where('carts.state', CartState::COMPLETED)
                        ->groupBy('items.item_type')->get();

        $labels = [];
        $data = [];

        foreach($items as $item) {
            $labels[] = $item->item_type;
            $data[] = $item->total_sales;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Total Sales ', $data);
    }
}