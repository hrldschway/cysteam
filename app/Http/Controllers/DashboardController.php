<?php

namespace App\Http\Controllers;

use App\Enums\CartPaymentType;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Medicine;
use App\Enums\CartState;
use App\Models\CartItem;
use App\Models\Inventory;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->filter;

        switch($filter) {
            case "yesterday":
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('updated_at', Carbon::yesterday())->get();

                $items = Medicine::withCount('cartItems')->whereHas('cartItems', function($query) {
                    $query->whereDate('created_at', Carbon::yesterday());
                })->orderByDesc('cart_items_count')->take(5)->get();
                break;
            case "last7days":
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('updated_at', '>=', Carbon::now()->subDays(7))->get();

                $items = Medicine::withCount('cartItems')->whereHas('cartItems', function($query) {
                            $query->whereDate('created_at', '>=', Carbon::now()->subDays(7));
                })->orderByDesc('cart_items_count')->take(5)->get();
                break;
            case "thismonth":
                $cart = Cart::where('state', CartState::COMPLETED)
                    ->whereMonth('updated_at', Carbon::now()->month)
                    ->whereYear('updated_at', Carbon::now()->year)
                    ->get();

                $items = Medicine::withCount('cartItems')->whereHas('cartItems', function($query) {
                    $query->whereMonth('created_at', Carbon::now()->month)
                            ->whereYear('created_at', Carbon::now()->year);
                })->orderByDesc('cart_items_count')->take(5)->get();
                break;
            case "lastmonth":
                $cart = Cart::where('state', CartState::COMPLETED)
                    ->whereMonth('updated_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('updated_at', Carbon::now()->subMonth(1)->year)
                    ->get();

                $items = Medicine::withCount('cartItems')->whereHas('cartItems', function($query) {
                    $query->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                        ->whereYear('created_at', Carbon::now()->subMonth(1)->year);
                })->orderByDesc('cart_items_count')->take(5)->get();
                break;
            case "range":
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('updated_at', '>=' , $request->start)->whereDate('updated_at', '<=' , $request->end)->get();

                $items = Medicine::withCount('cartItems')->whereHas('cartItems', function($query) use($request) {
                    $query->whereDate('created_at', '>=' , $request->start)
                    ->whereDate('created_at', '<=' , $request->end);
                })->orderByDesc('cart_items_count')->take(5)->get();
                break;
            default:
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('updated_at', Carbon::now())->get();

                $items = Medicine::withCount('cartItems')->whereHas('cartItems', function($query) {
                    $query->whereDate('created_at', Carbon::now());
                })->orderByDesc('cart_items_count')->take(5)->get();
                break;
        }

        $inventories = Inventory::with('lots:id,expiration_date')->whereHas('lots', function($query) {
            $query->whereMonth('expiration_date', '<=', Carbon::now()->subMonth(1)->month)
             ->whereYear('expiration_date', '<=', Carbon::now()->subMonth(1)->year);
        })->take(5)->get();

        $topSellingItems = $items;
        $grossSales = $cart->sum('gross_sales');
        $discount = $cart->sum('discount');
        $grossProfit = $cart->sum('gross_profit');
        $netSales = $grossSales - $discount;

        $cash = $cart->where('payment_type', CartPaymentType::CASH);
        $credit = $cart->where('payment_type', CartPaymentType::CREDIT);
        $trucking = $cart->where('payment_type', CartPaymentType::TRUCKING);

        return view('dashboard.dashboard', compact('grossSales', 'discount', 'grossProfit', 'netSales', 'filter', 'topSellingItems', 'cash', 'credit', 'trucking', 'inventories'));
    }
}
