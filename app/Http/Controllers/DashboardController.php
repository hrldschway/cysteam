<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Enums\CartPaymentType;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Item;
use App\Enums\CartState;
use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseRequestState;
use App\Models\CartItem;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\ExpiredInventory;
use App\Models\Inventory;
use App\Models\Lot;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Refund;
use App\Models\User;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Traits\CartItemUpdateCostTrait;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    use CartItemUpdateCostTrait;

    private function redirectToLandingPage()
    {
        if (auth()->user()->isAdmin() && auth()->user()->isPurchaser()) {
            return view('landingPage.adminPurchaser');
        } elseif (auth()->user()->isCashier() && auth()->user()->isPurchaser()) {
            return view('landingPage.cashierPurchaser');
        } elseif (auth()->user()->isAdmin() && auth()->user()->isCashier()) {
            return view('landingPage.adminCashier');
        } elseif (auth()->user()->isPurchaser()) {
            return view('landingPage.purchaser');
        } elseif (auth()->user()->isAdmin()) {
            return view('landingPage.admin');
        } elseif (auth()->user()->isCashier()) {
            return view('landingPage.cashier');
        } elseif (auth()->user()->isAccountant()) {
            return view('landingPage.accountant');
        }
    }

    public function index(Request $request)
    {
        $this->redirectToLandingPage();

        $carts = Cart::query();
        $users = User::withCount('sales');
        $expenses = Expense::query();
        $refunds = Refund::query();

        if (isValidDate($request->start) && isValidDate($request->end)) {
            $carts->whereDate('receipt_date', '>=', $request->start)
                ->whereDate('receipt_date', '<=', $request->end);
            $users->whereHas('sales', function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->start)
                        ->whereDate('created_at', '<=', $request->end);
            })->withSum(['sales:gross_profit' => function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->start)
                        ->whereDate('created_at', '<=', $request->end);
            }]);
            $expenses->whereDate('expense_at', '>=', $request->start)
                ->whereDate('expense_at', '<=', $request->end);
            $refunds->whereDate('created_at', '>=', request()->start)
                ->whereDate('created_at', '<=', request()->end);
        } else {
            $carts->whereDate('receipt_date', Carbon::now());
            $users->whereHas('sales', function ($query) {
                $query->whereDate('created_at', Carbon::now());
            });
            $expenses->whereDate('expense_at', Carbon::now());
            $refunds->whereDate('created_at', Carbon::now());
        }

        $items = CartItem::with('item')
            ->select('item_id as item_id')
            ->selectRaw("sum(total_amount) as total_amount")
            ->whereHas('item', function ($query) use ($request) {
                $query->where('items.name', 'LIKE', '%' . $request->searchQuery . '%');
            })->groupBy('item_id');

        $items = filterByDate($items, 'receipt_date');

        $topSellingItems = $items->groupBy('item_id')
            ->orderByDesc('total_amount')->take(5)->get();

        $expenses = $expenses->sum('amount');
        $refunds = $refunds->sum('amount');
        $lots = Lot::where('expiration_date', '>=', Carbon::now())
            ->whereHas('inventories')->orderBy('expiration_date')
            ->take(5)->get();

        $grossAmount = $carts->sum('gross_amount');
        $totalSales = $carts->sum('total_sales');
        $costOfSales = $carts->sum('cost_of_sales');
        $grossProfit = $totalSales - $costOfSales;
        $vatableSales = $carts->sum('vatable_sales');
        $discount = $carts->sum('discount') + $carts->sum('total_item_discount');
        $netSales = $vatableSales - $discount ?? 0;
        $vatAmount = $carts->sum('vat_amount');
        $cash = $carts->where('payment_type', CartPaymentType::CASH);
        $credit = $carts->where('payment_type', CartPaymentType::CREDIT);
        $collections = CollectionTransaction::whereDate('due_date_at', Carbon::today());
        $payables = PayableTransaction::whereDate('due_date_at', Carbon::today());
        $receivables = $collections->sum('balance');
        $payables = $payables->sum('balance');
        $newCustomers = Customer::whereDate('created_at', Carbon::today())->count();
        $availableProducts = Item::whereHas('inventories', function ($query) {
            $query->where('quantity', '>', 0);
        })->count();
        $purchaseRequests = PurchaseRequest::where('state', PurchaseRequestState::REVIEW)->count();
        $purchaseOrders = PurchaseOrder::whereDate('created_at', Carbon::today())->count();

        $totalPurchaseThisMonth = PurchaseOrder::where('state', PurchaseOrderState::COMPLETED)
            ->whereMonth('due_date_at', Carbon::now()->month)
            ->whereYear('due_date_at', Carbon::now()->year)
            ->get(['total_amount', 'due_date_at']);

        $totalPurchaseThisMonth = $totalPurchaseThisMonth->sum('total_amount');

        $totalExpensesThisMonth = Expense::whereMonth('expense_at', Carbon::now()->month)
            ->whereYear('expense_at', Carbon::now()->year)
            ->where('expense_at', '!=', null)
            ->get();

        $totalExpensesThisMonth = $totalExpensesThisMonth->sum('amount');

        $sumOfExpensesAndPurchases = $totalPurchaseThisMonth + $totalExpensesThisMonth;

        $sales = Cart::whereMonth('receipt_date', Carbon::now()->month)
            ->whereYear('receipt_date', Carbon::now()->year)
            ->get();

        $countOfDays = Cart::select(DB::raw('DATE(receipt_date) as date'), DB::raw('count(*) as carts'))
        ->whereMonth('receipt_date', Carbon::now()->month)
        ->whereYear('receipt_date', Carbon::now()->year)
        ->groupBy('date')
        ->orderBy('receipt_date')
        ->get()->count();

        $totalGrossAmount = $sales->sum('gross_amount');

        $totalDiscount = $sales->sum('discount') + $sales->sum('total_item_discount');

        $averageSales = ($totalGrossAmount - $totalDiscount) / $countOfDays;

        if (($request->start && $request->end) && (!isValidDate($request->start) || !isValidDate($request->end))) {
            request()->session()->flash('error', 'Invalid filter date range supplied. Select a valid date.');
        }

        return view('dashboard.dashboard', compact(
            'topSellingItems',
            'grossAmount',
            'totalSales',
            'costOfSales',
            'grossProfit',
            'expenses',
            'vatableSales',
            'discount',
            'netSales',
            'vatAmount',
            'cash',
            'credit',
            'lots',
            'newCustomers',
            'purchaseRequests',
            'purchaseOrders',
            'availableProducts',
            'receivables',
            'refunds',
            'payables',
            'sumOfExpensesAndPurchases',
            'averageSales',
        ));
    }

    public function cartItems(Request $request)
    {
        $filter = $request->filter;
        $search = $request->search;

        $cartItems = CartItem::when($search, function ($query) use ($search) {
            $query->whereHas('cart', function ($query) use ($search) {
                $query->where('reference_number', 'LIKE', '%' . $search . '%')
                    ->orWhereHas('salesman', function ($query) use ($search) {
                        $query->where('name', 'LIKE', '%' . $search . '%');
                    });
            })->orWhereHas('item', function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            });
        })->filterByDate($filter)
            ->orderByDesc('id')
            ->paginate();

        $cartItems->appends([
            'filter' => $filter,
            'start' => $request->start,
            'end' => $request->end,
            'search' => $search,
        ]);

        return view('dashboard.view.cart_items', compact('cartItems'));
    }

    public function cartItemCost(CartItem $cartItem)
    {
        return view('cart_item.update_item_cost', compact('cartItem'));
    }

    public function cartItemCostStore(Request $request, CartItem $cartItem)
    {
        $this->updateItemCost($request, $cartItem);

        $statusMessage = 'The cost of '
            . $cartItem->item->name . ($cartItem->item->brand
                    ? ' (' . object_get($cartItem->item->brand, 'name', null) . ')'
                    : null)
            . ' of cart ' . $cartItem->cart->reference_number . ' was updated!';
        
        session()->flash('status', $statusMessage);

        return redirect()->route('dashboard.cartItems');
    }
}
