<?php

declare(strict_types = 1);

namespace App\Charts;

use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrandChart extends BaseChart
{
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

        $brands = DB::table('brands')
                        ->selectRaw('brands.id, brands.name, SUM(receipt_items.total_amount) as total_sales')
                        ->join('items', 'items.brand_id', '=', 'brands.id')
                        ->join('receipt_items', 'receipt_items.item_id', '=', 'items.id')
                        ->join('receipts', function ($query) {
                            $query->on('receipts.id', '=', 'receipt_items.receipt_id')
                                ->where('is_first_receipt', true);
                        })
                        ->whereDate('receipt_items.receipt_date', '>=', $startDate)
                        ->whereDate('receipt_items.receipt_date', '<=', $endDate)
                        ->groupBy('brands.id', 'brands.name')->get();

        $labels = [];
        $data = [];

        foreach($brands as $brand) {
            $labels[] = $brand->name;
            $data[] = $brand->total_sales;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Brand Total Sales ', $data);
    }
}