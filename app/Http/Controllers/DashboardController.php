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
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Refund;
use App\Models\User;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    private function redirectToLandingPage()
    {
        // if(auth()->user()->isAdmin() && auth()->user()->isPurchaser()) {
        //     return view('landingPage.adminPurchaser');
        // } elseif(auth()->user()->isCashier() && auth()->user()->isPurchaser()) {
        //     return view('landingPage.cashierPurchaser');
        // } elseif(auth()->user()->isAdmin() && auth()->user()->isCashier()) {
        //     return view('landingPage.adminCashier');
        // } elseif(auth()->user()->isPurchaser()) {
        //     return view('landingPage.purchaser');
        // } elseif(auth()->user()->isAdmin()) {
        //     return view('landingPage.admin');
        // } elseif(auth()->user()->isCashier()) {
        //     return view('landingPage.cashier');
        // } elseif(auth()->user()->isAccountant()) {
        //     return view('landingPage.accountant');
        // }

        if(auth()->user()->hasAllRoles(['Admin', 'Purchaser'])) {
            return view('landingPage.adminPurchaser');
        } elseif(auth()->user()->hasAllRoles(['Cashier', 'Purchaser'])) {
            return view('landingPage.cashierPurchaser');
        } elseif(auth()->user()->hasAllRoles(['Admin', 'Cashier'])) {
            return view('landingPage.adminCashier');
        } elseif(auth()->user()->hasRole('Purchaser')) {
            return view('landingPage.purchaser');
        } elseif(auth()->user()->hasRole('Admin')) {
            return view('landingPage.admin');
        } elseif(auth()->user()->hasRole('Cashier')) {
            return view('landingPage.cashier');
        } elseif(auth()->user()->hasRole('Accountant')) {
            return view('landingPage.accountant');
        }
    }

    public function index(Request $request)
    {
        $this->redirectToLandingPage();

        $receipts = Receipt::where('is_first_receipt', true);
        $items = Item::withCount('cartItems');
        $users = User::withCount('sales');
        $expenses = Expense::query();
        $refunds = Refund::query();

        if(isValidDate($request->start) && isValidDate($request->end)) {
            $receipts->whereDate('created_at', '>=', $request->start)
                ->whereDate('created_at', '<=', $request->end);
            $items->whereHas('cartItems', function($query) use($request) {
                    $query->whereDate('created_at', '>=', $request->start)
                        ->whereDate('created_at', '<=', $request->end);
                });
            $users->whereHas('sales', function($query) use ($request) {
                    $query->whereDate('created_at', '>=', $request->start)
                        ->whereDate('created_at', '<=', $request->end);
                })->withSum(['sales:gross_profit' => function($query) use($request) {
                    $query->whereDate('created_at', '>=', $request->start)
                        ->whereDate('created_at', '<=', $request->end);
                }]);
            $expenses->whereDate('expense_at', '>=', $request->start)
                ->whereDate('created_at', '<=', $request->end);
            $refunds->whereDate('created_at', '>=' , request()->start)
                ->whereDate('created_at', '<=' , request()->end);
        } else {
            $receipts->whereDate('created_at', Carbon::now());
            $items->whereHas('cartItems', function($query) {
                $query->whereDate('created_at', Carbon::now());
            });
            $users->whereHas('sales', function($query) {
                $query->whereDate('created_at', Carbon::now());
            });
            $expenses->whereDate('expense_at', Carbon::now());
            $refunds->whereDate('created_at', Carbon::now());
        }

        $receipts = $receipts->where('is_first_receipt', true)->get();
        $topSellingItems = $items->orderByDesc('cart_items_count')->take(5)->get();
        $expenses = $expenses->sum('amount');
        $refunds = $refunds->sum('amount');
        $lots = Lot::where('expiration_date', '>=', Carbon::now())
            ->whereHas('inventories')->orderBy('expiration_date')
            ->take(5)->get();

        $grossAmount = $receipts->sum('gross_amount');
        $totalSales = $receipts->sum('total_sales');
        $costOfSales = $receipts->sum('cost_of_sales');
        $grossProfit = $totalSales - $costOfSales;
        $vatableSales = $receipts->sum('vatable_sales');
        $discount = $receipts->sum('discount') + $receipts->sum('total_item_discount');
        $netSales = $vatableSales - $discount ?? 0;
        $vatAmount = $receipts->sum('vat_amount');
        $cash = $receipts->where('payment_type', CartPaymentType::CASH);
        $credit = $receipts->where('payment_type', CartPaymentType::CREDIT);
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
        $cartItems = CartItem::whereHas('cart')->filterByDate($request->filter)->get();

        $totalItemSold = ReceiptItem::select('receipt_items.*')
            ->join('receipts', 'receipts.id', '=', 'receipt_items.receipt_id')
            ->where('receipts.is_first_receipt', true)
            ->whereDate('receipt_items.created_at', Carbon::today())
            ->get()->sum('total_quantity');

        if(($request->start && $request->end) && (!isValidDate($request->start) || !isValidDate($request->end))) {
            request()->session()->flash('error', 'Invalid filter date range supplied. Select a valid date.');
        }

        return view('dashboard.dashboard', compact('topSellingItems', 'grossAmount', 'totalSales', 'costOfSales', 
            'grossProfit', 'expenses', 'vatableSales', 'discount', 'netSales', 'vatAmount', 'cash', 'credit', 
            'lots', 'cartItems', 'newCustomers', 'purchaseRequests', 'purchaseOrders', 'expiredProducts', 'availableProducts', 
            'receivables', 'productsReturned', 'refunds', 'payables', 'totalItemSold'));
    }
}
