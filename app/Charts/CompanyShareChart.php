<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartState;
use App\Models\Cart;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;

class CompanyShareChart extends BaseChart
{
    public ?string $name = 'company_share_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $data1 = [];
        $data2 = [];

        $sales = Cart::whereMonth('receipt_date', Carbon::now()->month)
            ->whereYear('receipt_date', Carbon::now()->year)
            ->where('state', CartState::COMPLETED)->get();
        
        $totalGrossAmount = $sales->sum('gross_amount');

        $totalDiscount = $sales->sum('discount') + $sales->sum('total_item_discount');

        $totalSalesThisMonth = $totalGrossAmount - $totalDiscount;

        $data1 = round(($totalSalesThisMonth * env('FRANCHISOR')), 2);
        $data2 = round(($totalSalesThisMonth * env('FRANCHISEE')), 2);

        return Chartisan::build()
            ->labels(['Franchisor', 'Franchisee'])
            ->dataset('Shares', [$data1, $data2]);
    }
}