<?php

declare(strict_types = 1);

namespace App\Charts;

use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderChart extends BaseChart
{
    public ?string $name = 'purchase_order_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $purchaseOrders = DB::table('purchase_orders')
                        ->select('state', DB::raw('count(*) as total'))
                        ->groupBy('state')
                        ->get();
        $labels = [];
        $data = [];
        foreach($purchaseOrders as $purchaseOrder){
            $labels[] = $purchaseOrder->state;
            $data[] = $purchaseOrder->total;
        }
       
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Total of Purchase Order', $data);
    }
}