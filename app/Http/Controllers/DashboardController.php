<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Enums\CostingMethod;
use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Models\CartItem;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->filter;
        
        switch($filter) {
            case "yesterday":
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('updated_at', Carbon::yesterday())->get();

                $items = CartItem::whereDate('created_at', Carbon::yesterday())->get();
                break;
            case "last7days":
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('updated_at', '>=', Carbon::now()->subDays(7))->get();

                $items = CartItem::whereDate('created_at', '>=', Carbon::now()->subDays(7))->get();
                break;
            case "thismonth":
                $cart = Cart::where('state', CartState::COMPLETED)
                    ->whereMonth('updated_at', Carbon::now()->month)
                    ->whereYear('updated_at', Carbon::now()->year)
                    ->get();
                
                $items = CartItem::whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->get();
                break;
            case "lastmonth":
                $cart = Cart::where('state', CartState::COMPLETED)
                    ->whereMonth('updated_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('updated_at', Carbon::now()->subMonth(1)->year)
                    ->get();

                $items = CartItem::whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)
                    ->get();
                break;
            case "range":
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('updated_at', '>=' , $request->start)->whereDate('updated_at', '<=' , $request->end)->get();

                $items = CartItem::whereDate('created_at', '>=' , $request->start)
                    ->whereDate('created_at', '<=' , $request->end)->get();
                break;
            default:
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('updated_at', Carbon::now())->get();

                $items = CartItem::whereDate('created_at', Carbon::now())->get();
                break;
        }
        $topSellingItems = $items->take(5);

        $grossSales = $cart->sum('gross_sales');
        $discount = $cart->sum('discount');
        $grossProfit = $cart->sum('gross_profit');
        $netSales = $grossSales - $discount;

        return view('dashboard.dashboard', compact('grossSales', 'discount', 'grossProfit', 'netSales', 'filter', 'topSellingItems'));
    }
}
