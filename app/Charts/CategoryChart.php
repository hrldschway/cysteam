<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartState;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryChart extends BaseChart
{
    public ?string $name = 'category_chart';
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

        $categories = DB::table('categories')
                        ->selectRaw('categories.id, categories.name, SUM(cart_items.total_amount) as total_sales')
                        ->join('items', 'items.category_id', '=', 'categories.id')
                        ->join('cart_items', 'cart_items.item_id', '=', 'items.id')
                        ->join('carts','carts.id', '=', 'cart_items.cart_id')
                        ->whereDate('cart_items.receipt_date', '>=', $startDate)
                        ->whereDate('cart_items.receipt_date', '<=', $endDate)
                        ->where('carts.state', CartState::COMPLETED)
                        ->groupBy('categories.id', 'categories.name')->get();

        $labels = [];
        $data = [];

        foreach($categories as $category) {
            $labels[] = $category->name;
            $data[] = $category->total_sales;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Category Total Sales ', $data);
    }
}