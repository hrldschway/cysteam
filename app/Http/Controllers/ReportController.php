<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Enums\CostingMethod;
use App\Enums\CartPaymentType;
use App\Enums\CartState;

class ReportController extends Controller
{
    public function salesSummary()
    {
        $startDate = "2020-11-10";
        $endDate = "2020-11-11";

        $cart = Cart::where('state', CartState::COMPLETED)->whereBetween('updated_at',[$startDate, $endDate])->get();

        $grossSales = $cart->sum('gross_sales');
        $discount = $cart->sum('discount');
        $grossProfit = $cart->sum('gross_profit');
        $netSales = $grossSales - $discount;

        return view('reports.sales_summary', compact('grossSales', 'discount', 'grossProfit', 'netSales'));
    }
}
