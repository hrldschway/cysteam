<?php

declare(strict_types = 1);

namespace App\Charts;

use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Enums\ModeOfPayment;
use Illuminate\Support\Facades\DB;

class ModeOfPaymentChart extends BaseChart
{
    public ?string $name = 'mode_of_payment_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $suppliers = DB::table('suppliers')
                        ->select('mode_of_payment', DB::raw('count(*) as total'))
                        ->groupBy('mode_of_payment')
                        ->get();
        $labels = [];
        $data = [];
        foreach($suppliers as $supplier){
            $labels[] = $supplier->mode_of_payment;
            $data[] = $supplier->total;
        }
       

        return Chartisan::build()
            ->labels($labels)
            ->dataset('Number of Supplier', $data);
    }
}