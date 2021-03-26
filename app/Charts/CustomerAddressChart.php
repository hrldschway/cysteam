<?php

declare(strict_types = 1);

namespace App\Charts;

use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerAddressChart extends BaseChart
{
    public ?string $name = 'customer_address_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $customers = DB::table('customers')
                        ->select('municipality', DB::raw('count(*) as total'))
                        ->groupBy('municipality')
                        ->get();
        $labels = [];
        $data = [];

        foreach($customers as $customer) {
            if($customer->municipality) {
                $labels[] = $customer->municipality;
            } else {
                $labels[] = 'None';
            }

            $data[] = $customer->total;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Number of Customer in', $data);
    }
}