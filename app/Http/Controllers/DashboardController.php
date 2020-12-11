<?php

namespace App\Http\Controllers;

use App\Enums\CartPaymentType;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Medicine;
use App\Enums\CartState;
use App\Models\CartItem;
use App\Models\Expense;
use App\Models\Inventory;
use App\Models\Lot;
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

                $expenses = Expense::whereDate('date_expense', Carbon::yesterday())->sum('amount');
                break;
            case "last7days":
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('updated_at', '>=', Carbon::now()->subDays(7))->get();

                $items = Medicine::withCount('cartItems')->whereHas('cartItems', function($query) {
                            $query->whereDate('created_at', '>=', Carbon::now()->subDays(7));
                })->orderByDesc('cart_items_count')->take(5)->get();

                $expenses = Expense::whereDate('date_expense', '>=', Carbon::now()->subDays(7))->sum('amount');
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

                $expenses = Expense::whereMonth('date_expense', Carbon::now()->month)
                ->whereYear('date_expense', Carbon::now()->year)->sum('amount');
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

                $expenses = Expense::whereMonth('date_expense', Carbon::now()->subMonth(1)->month)
                ->whereYear('date_expense', Carbon::now()->subMonth(1)->year)->sum('amount');
                break;
            case "range":
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('updated_at', '>=' , $request->start)->whereDate('updated_at', '<=' , $request->end)->get();

                $items = Medicine::withCount('cartItems')->whereHas('cartItems', function($query) use($request) {
                    $query->whereDate('created_at', '>=' , $request->start)
                    ->whereDate('created_at', '<=' , $request->end);
                })->orderByDesc('cart_items_count')->take(5)->get();

                $expenses = Expense::whereDate('date_expense', '>=' , request()->start)
                    ->whereDate('date_expense', '<=' , request()->end)->sum('amount');
                break;
            default:
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('updated_at', Carbon::now())->get();

                $items = Medicine::withCount('cartItems')->whereHas('cartItems', function($query) {
                    $query->whereDate('created_at', Carbon::now());
                })->orderByDesc('cart_items_count')->take(5)->get();

                $expenses = Expense::whereDate('date_expense', Carbon::now())->sum('amount');
                break;
        }

        $lots = Lot::where('expiration_date', '>=', Carbon::now())
                    ->whereHas('inventories')
                    ->orderBy('expiration_date')
                    ->take(5)->get();

        $topSellingItems = $items;
        $totalSales = $cart->sum('total_sales');
        $costOfSales = $cart->sum('cost_of_sales');
        $grossProfit = $cart->sum('gross_profit');
        $vatableSales = $cart->sum('vatable_sales');
        $discount = $cart->sum('discount');
        $netSales = $vatableSales - $discount ?? 0;
        $vatAmount = $cart->sum('vat_amount');
        $cash = $cart->where('payment_type', CartPaymentType::CASH);
        $credit = $cart->where('payment_type', CartPaymentType::CREDIT);
        $trucking = $cart->where('payment_type', CartPaymentType::TRUCKING);

        return view('dashboard.dashboard', compact('topSellingItems', 'totalSales', 'costOfSales', 'grossProfit', 'expenses', 'vatableSales', 'discount', 'netSales', 'vatAmount', 'filter', 'cash', 'credit', 'trucking', 'lots'));
    }
}
