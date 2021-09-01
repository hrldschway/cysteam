<?php

declare(strict_types = 1);

namespace App\Charts;

use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TermsChart extends BaseChart
{
    public ?string $name = 'term_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $suppliers = DB::table('suppliers')
                        ->select('terms', DB::raw('count(*) as total'))
                        ->groupBy('terms')
                        ->get();
        $labels = [];
        $data = [];
        foreach($suppliers as $supplier){
            $labels[] = $supplier->terms;
            $data[] = $supplier->total;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Number of Supplier', $data);
    }
}
