<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartItemState;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesByPrincipalChart extends BaseChart
{
    public ?string $name = 'sales_by_principal_chart';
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

        $suppliers = DB::table('suppliers')
                        ->selectRaw('suppliers.id, suppliers.name, SUM(cart_items.gross_profit) as total_sales')
                        ->join('supplier_items', 'supplier_items.supplier_id', '=', 'suppliers.id')
                        ->join('cart_items', 'cart_items.item_id', '=', 'supplier_items.item_id')
                        ->where('suppliers.is_principal', true)
                        ->whereDate('cart_items.receipt_date', '>=', $startDate)
                        ->whereDate('cart_items.receipt_date', '<=', $endDate)
                        ->where('cart_items.state', CartItemState::COMPLETED)
                        ->groupBy('suppliers.id', 'suppliers.name')->get();

        $labels = [];
        $data = [];

        foreach($suppliers as $supplier) {
            $labels[] = $supplier->name;
            $data[] = $supplier->total_sales;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Supplier Total Sales ', $data);
    }
}