<?php

declare(strict_types = 1);

namespace App\Charts;

use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseRequestChart extends BaseChart
{
    public ?string $name = 'purchase_request_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $purchaseRequests = DB::table('purchase_requests')
                        ->select('state', DB::raw('count(*) as total'))
                        ->groupBy('state')
                        ->get();
        $labels = [];
        $data = [];
        foreach($purchaseRequests as $purchaseRequest){
            $labels[] = $purchaseRequest->state;
            $data[] = $purchaseRequest->total;
        }
       
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Total of Purchase Request', $data);
    }
}