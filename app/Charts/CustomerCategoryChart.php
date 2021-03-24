<?php

declare(strict_types = 1);

namespace App\Charts;

use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerCategoryChart extends BaseChart
{
    public ?string $name = 'customer_category_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $customers = DB::table('customers')
                        ->select('customer_category_id', DB::raw('count(*) as total'))
                        ->groupBy('customer_category_id')
                        ->get();
        $labels = [];
        $data = [];
        foreach($customers as $customer){
            $labels[] = $customer->customer_category_id;
            $data[] = $customer->total;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Number of Customer Category', $data);
    }
}