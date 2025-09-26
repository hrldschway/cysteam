<?php

namespace App\Http\Controllers;

use App\Enums\CartPaymentType;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Item;
use App\Enums\CartState;
use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseRequestState;
use App\Enums\UserRole;
use App\Exports\DashboardCartItemsExport;
use App\Models\CartItem;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Disbursement;
use App\Models\Expense;
use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Refund;
use App\Models\User;
use App\Models\Salesperson;
use App\Models\SubscriptionPayment;
use App\Traits\CartItemUpdateCostTrait;
use Illuminate\Support\Carbon;
use App\Services\Accounting\ProfitAndLossService;

class DashboardController extends Controller
{
    use CartItemUpdateCostTrait;

	protected $profitAndLossService;

    public function __construct(ProfitAndLossService $profitAndLossService)
	{
		$this->profitAndLossService = $profitAndLossService;
	}

    public function index(Request $request)
    {
        $salesperson = Salesperson::where('user_id', auth()->user()->id)->first();

        if (auth()->user()->hasAllRoles([UserRole::ADMIN, UserRole::PURCHASER])) {
            return view('landingPage.adminPurchaser');
        } elseif (auth()->user()->hasAllRoles([UserRole::CASHIER, UserRole::PURCHASER])) {
            return view('landingPage.cashierPurchaser');
        } elseif (auth()->user()->hasAllRoles([UserRole::ADMIN, UserRole::CASHIER])) {
            return view('landingPage.adminCashier');
        } elseif (auth()->user()->hasRole(UserRole::PURCHASER)) {
            return view('landingPage.purchaser');
        } elseif (auth()->user()->hasRole(UserRole::ADMIN)) {
            return view('landingPage.admin');
        } elseif (auth()->user()->hasRole(UserRole::CASHIER)) {
            return view('landingPage.cashier');
        } elseif (auth()->user()->hasRole(UserRole::ACCOUNTANT)) {
            return view('landingPage.accountant');
        } elseif (auth()->user()->hasRole(UserRole::SUPPLIER)) {
            return redirect()->route('supplierReports.index');
        } elseif (auth()->user()->hasRole(UserRole::AGENT) && $salesperson) {
            return redirect()->route('salespersons.dashboard', $salesperson->id);
        } elseif (config('modules.lending')) {
            return redirect()->route('lendingDashboards.portfolio');
        }


        $carts = Cart::query();
        $users = User::withCount('sales');
        $expenses = Expense::query();
        $refunds = Refund::query();

        $carts = filterByDateTime($carts, 'receipt_date');
        $users->whereHas('sales', function ($query) {
            $query = filterByDateTime($query, 'created_at');
        })->withSum(['sales:gross_profit' => function ($query) {
            $query = filterByDateTime($query, 'created_at');
        }]);
        $expenses = filterByDateTime($expenses, 'expense_at');
        $refunds = filterByDateTime($refunds, 'created_at');
        $carts->where('state', CartState::COMPLETED);

        $items = CartItem::with('item')
            ->select('item_id as item_id')
            ->selectRaw("sum(total_amount) as total_amount")
            ->whereHas('item', function ($query) use ($request) {
                $query->where('items.name', 'LIKE', '%' . $request->searchQuery . '%');
            })->groupBy('item_id');

        $items = filterByDateTime($items, 'receipt_date');

        $topSellingItems = $items->groupBy('item_id')->whereHas('cart', function ($query) {
            $query->where('state', CartState::COMPLETED);
        })->orderByDesc('total_amount')->take(5)->get();

        $expenses = $expenses->sum('amount');
        $refunds = $refunds->sum('amount');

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

        $disbursed = Disbursement::whereMonth('created_at', Carbon::now()->month)->get();
        $disbursed = $disbursed->sum('amount');

        $totalPurchaseThisMonth = PurchaseOrder::where('state', PurchaseOrderState::COMPLETED)
            ->whereMonth('due_date_at', Carbon::now()->month)
            ->whereYear('due_date_at', Carbon::now()->year)
            ->get(['payable_amount', 'due_date_at']);

        $totalPurchaseThisMonth = $totalPurchaseThisMonth->sum('payable_amount');

        $totalExpensesThisMonth = Expense::whereMonth('expense_at', Carbon::now()->month)
            ->whereYear('expense_at', Carbon::now()->year)
            ->where('expense_at', '!=', null)
            ->get();

        $totalExpensesThisMonth = $totalExpensesThisMonth->sum('amount');

        $sumOfExpensesAndPurchases = $totalPurchaseThisMonth + $totalExpensesThisMonth;

        $sales = Cart::whereMonth('receipt_date', Carbon::now()->month)
            ->whereYear('receipt_date', Carbon::now()->year)
            ->where('state', CartState::COMPLETED)->get();

        $countOfDays = Carbon::now()->day;

        $totalGrossAmount = $sales->sum('gross_amount');

        $totalDiscount = $sales->sum('discount') + $sales->sum('total_item_discount');

        $totalSalesThisMonth = $totalGrossAmount - $totalDiscount;

        $averageSales = ($totalGrossAmount - $totalDiscount) / $countOfDays;

        $averageExpenses = $sumOfExpensesAndPurchases / $countOfDays;

		$firstDayOfCurrentMonth = Carbon::now()->startOfMonth();
		$profitAndLostThisMonth = $this->profitAndLossService->getMonthlyReport($firstDayOfCurrentMonth);

		$firstDayOfLastMonth = Carbon::now()->startOfMonth()->subMonth();
		$profitAndLostLastMonth = $this->profitAndLossService->getMonthlyReport($firstDayOfLastMonth);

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
            'newCustomers',
            'purchaseRequests',
            'purchaseOrders',
            'availableProducts',
            'receivables',
            'refunds',
            'payables',
            'sumOfExpensesAndPurchases',
            'averageSales',
            'totalSalesThisMonth',
            'averageExpenses',
            'disbursed',
			'profitAndLostThisMonth',
			'profitAndLostLastMonth'
        ));
    }

    public function cartItems(Request $request)
    {
        return view('dashboard.view.cart_items');
    }

    public function exportCartItems(Request $request)
    {
        return new DashboardCartItemsExport($request);
    }

    public function restricted()
    {
        $subscriptionPaymentId = SubscriptionPayment::select('id')
            ->whereMonth('due_date', Carbon::parse(now())->format('m'))
            ->whereYear('due_date', Carbon::parse(now())->format('Y'))->pluck('id')->first();

        return view('dashboard.restriction', compact('subscriptionPaymentId'));
    }

    public function maintenance()
    {
        return view('dashboard.maintenance');
    }
}
