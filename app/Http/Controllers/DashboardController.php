<?php

namespace App\Http\Controllers;

use App\Enums\CartPaymentType;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Item;
use App\Enums\CartState;
use App\Enums\PurchaseRequestState;
use App\Models\CartItem;
use App\Models\Collection;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\ExpiredInventory;
use App\Models\Inventory;
use App\Models\Lot;
use App\Models\Payable;
use App\Models\Delivery;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Refund;
use App\Models\User;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if(auth()->user()->isAdmin() && auth()->user()->isPurchaser()) {
            return view('landingPage.adminPurchaser');
        } elseif(auth()->user()->isCashier() && auth()->user()->isPurchaser()) {
            return view('landingPage.cashierPurchaser');
        } elseif(auth()->user()->isAdmin() && auth()->user()->isCashier()) {
            return view('landingPage.adminCashier');
        } elseif(auth()->user()->isPurchaser()) {
            return view('landingPage.purchaser');
        } elseif(auth()->user()->isAdmin()) {
            return view('landingPage.admin');
        } elseif(auth()->user()->isCashier()) {
            return view('landingPage.cashier');
        } elseif(auth()->user()->isAccountant()) {
            return view('landingPage.accountant');
        }

        $filter = $request->filter;

        switch($filter) {
            case "today":
                $cart = Cart::where('state', CartState::COMPLETED)->whereDate('created_at', Carbon::now())->get();

                $items = Item::withCount('cartItems')->whereHas('cartItems', function($query) {
                    $query->whereDate('created_at', Carbon::now());
                })->orderByDesc('cart_items_count')->take(5)->get();

                $users = User::withCount('sales')->whereHas('sales', function($query) {
                    $query->whereDate('created_at', Carbon::now());
                })->orderByDesc('sales_count')->take(5)->get();

                $expenses = Expense::whereDate('created_at', Carbon::now())->sum('amount');

                $refunds = Refund::whereDate('created_at', Carbon::now())->sum('amount');
                break;
            case "range":
                $receipt = Receipt::where('state', CartState::COMPLETED)->whereDate('created_at', '>=' , $request->start)->whereDate('created_at', '<=' , $request->end)->get();

                $items = Item::withCount('cartItems')->whereHas('cartItems', function($query) use($request) {
                    $query->whereDate('created_at', '>=' , $request->start)
                    ->whereDate('created_at', '<=' , $request->end);
                })->orderByDesc('cart_items_count')->take(5)->get();

                $users = User::withCount('sales')->whereHas('sales', function($query) use ($request) {
                    $query->whereDate('created_at', '>=' , $request->start)
                        ->whereDate('created_at', '<=' , $request->end);
                })->orderByDesc('sales_count')->take(5)->get();

                $expenses = Expense::whereDate('created_at', '>=' , request()->start)
                    ->whereDate('created_at', '<=' , request()->end)->sum('amount');
                    
                $refunds = Refund::whereDate('created_at', '>=' , request()->start)
                    ->whereDate('created_at', '<=' , request()->end)->sum('amount');
                break;
            default:
                $receipt = Receipt::where('state', CartState::COMPLETED)->whereDate('created_at', Carbon::now())->get();

                $items = Item::withCount('cartItems')->whereHas('cartItems', function($query) {
                    $query->whereDate('created_at', Carbon::now());
                })->orderByDesc('cart_items_count')->take(5)->get();

                $users = User::withCount('sales')->whereHas('sales', function($query) {
                    $query->whereDate('created_at', Carbon::now());
                })->orderByDesc('sales_count')->take(5)->get();

                $expenses = Expense::whereDate('created_at', Carbon::now())->sum('amount');

                $refunds = Refund::whereDate('created_at', Carbon::now())->sum('amount');
                break;
        }

        $lots = Lot::where('expiration_date', '>=', Carbon::now())
                    ->whereHas('inventories')
                    ->orderBy('expiration_date')
                    ->take(5)->get();

        $topSalespersons = $users;
        $topSellingItems = $items;
        $grossAmount = $receipt->sum('gross_amount');
        $totalSales = $receipt->sum('total_sales');
        $costOfSales = $receipt->sum('cost_of_sales');
        $grossProfit = $totalSales - $costOfSales;
        $vatableSales = $receipt->sum('vatable_sales');
        $discount = $receipt->sum('discount') + $receipt->sum('total_item_discount');
        $netSales = $vatableSales - $discount ?? 0;
        $vatAmount = $receipt->sum('vat_amount');
        $cash = $receipt->where('payment_type', CartPaymentType::CASH);
        $credit = $receipt->where('payment_type', CartPaymentType::CREDIT);

        $collections = Collection::all();

        $payables = Payable::all();

        $receivables = $collections->sum('balance');

        $payables = $payables->sum('balance');
        
        $newCustomers = Customer::whereDate('created_at', Carbon::today())->count();
        $availableProducts = Item::whereHas('inventories', function ($query) {
                                        $query->where('quantity', '>', 0);
                                    })->count();
        $productsReturned = Refund::whereDate('created_at', Carbon::today())->count();

        $expiredProducts = ExpiredInventory::whereDate('expiration_date', Carbon::today())->count();

        $purchaseRequests = PurchaseRequest::where('state', PurchaseRequestState::REVIEW)->count();
        $purchaseOrders = PurchaseOrder::whereDate('created_at', Carbon::today())->count();
        $deliveries = Delivery::whereDate('delivered_at', Carbon::today())->where('is_delivered', 0)->count();                       

        $cartItems = CartItem::whereHas('cart')->filterByDate($filter)->get();

        return view('dashboard.dashboard', compact('topSellingItems', 'grossAmount', 'totalSales', 'costOfSales', 
            'grossProfit', 'expenses', 'vatableSales', 'discount', 'netSales', 'vatAmount', 'filter', 'cash', 'credit', 
            'lots', 'cartItems', 'newCustomers', 'purchaseRequests', 'purchaseOrders', 'expiredProducts', 'availableProducts', 
            'receivables', 'productsReturned', 'refunds', 'deliveries', 'topSalespersons', 'payables'));
    }
}
