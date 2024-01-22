<?php

namespace App\Http\Controllers;

use App\Enums\CartItemState;
use App\Enums\CartState;
use App\Enums\CartPaymentType;
use App\Enums\ReceiptDetailType;
use App\Exports\BadOrderItemsExport;
use App\Exports\CustomerReportDetailsExport;
use App\Exports\CustomersReportExport;
use App\Exports\DiscountsExport;
use App\Exports\ExpensesExport;
use App\Exports\ExportCustomerPaymentDeduction;
use App\Exports\ExportCustomerPaymentDeductions;
use App\Exports\InvoiceExport;
use App\Exports\PaymentDeductionExport;
use App\Exports\ReceiptExport;
use App\Exports\RefundExport;
use App\Exports\SalesByCustomerCategoryExport;
use App\Exports\SalesByItemExport;
use App\Exports\SalesByPrincipalExport;
use App\Exports\SalesBySalespersonExport;
use App\Exports\SalesPerItemExport;
use App\Exports\TaxesExport;
use App\Exports\TruckingSalesDetailsReportExport;
use App\Models\BadOrder;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\CompanyDetail;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\ExpenseDistribution;
use App\Models\Item;
use App\Models\User;
use App\Models\Label;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Salesperson;
use App\Models\Supplier;
use App\Models\Team;
use App\Models\Trucking;
use App\Traits\SupplierReportTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class ReportController extends Controller
{
    use SupplierReportTrait;

    /**
     * Get the reciept of specified cart.
     *
     * @param  App\Models\Cart $cart
     * @return void
     */
    public function receiptDetail(Request $request, Cart $cart)
    {
        $perPageChargeReceipt = object_get($request, 'perPageChargeReceipt', 19);

        return view('reports.details.receipt_detail', compact('cart', 'perPageChargeReceipt'));
    }

    public function splitReceipt(Cart $cart)
    {
        $receipt = $cart->receipts()->orderByDesc('id')->latest()->first();

        $receiptItems = $receipt->receiptItems;

        $splitReceiptPerPage = CompanyDetail::where('type', ReceiptDetailType::SPLIT_RECEIPT_PER_PAGE)->first();

        $pdf = PDF::loadView('pdf.split-receipt', compact('receipt', 'receiptItems', 'splitReceiptPerPage'))->setPaper('letter');

        return $pdf->stream($receipt->reference_number . 'split-receipt.pdf');
    }

    /**
     * Get the new reciept of specified cart.
     *
     * @param  App\Models\Cart $cart
     * @return void
     */
    public function newReceiptDetail()
    {
        return view('reports.details.new_receipt_detail');
    }

    /**
     * Get the receivables of carts.
     *
     * @param Illuminate\Http\Request $request
     * @param string $paymentType
     * @return void
     */
    public function receivables(Request $request, $paymentType = 'all')
    {
        $filter = $request->filter;

        $paymentType = ucwords(str_replace('-', ' ', $paymentType));

        $paymentTypes = CartPaymentType::getValues();

        if (!in_array($paymentType, array_merge(['All'], $paymentTypes))) {
            return abort(404);
        }

        $totalCarts = Cart::filterByPaymentType($paymentType)->whereIsPaid(false)->filterByDate($filter)->get();

        $totalCustomersCount = $totalCarts->unique('customer_id')->count();

        $totalTransactionsCount = $totalCarts->count();

        $totalPayable = $totalCarts->sum('total_sales');

        $carts = Cart::filterByPaymentType($paymentType)
            ->whereIsPaid(false)
            ->where(function ($query) use ($request) {
                $query->where('reference_number', $request->searchQuery)
                    ->orWhereHas('customer', function ($query) use ($request) {
                        $query->where('company', 'LIKE', '%' . $request->searchQuery . '%');
                    });
            })->filterByDate($filter)->orderByDesc('created_at')->paginate(15);

        $carts->appends(['filter' => $request->filter, 'searchQuery' => $request->searchQuery]);

        return view('reports.receivables', compact('totalCustomersCount', 'totalTransactionsCount', 'totalPayable', 'carts', 'paymentType', 'filter'));
    }

    /**
     * Get the receivable of specified cart.
     *
     * @param  App\Models\Cart $cart
     * @return void
     */
    public function receivableDetail(Cart $cart)
    {
        return view('reports.details.receivable_detail', compact('cart'));
    }

    /**
     * Get sales of cart items by item.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function salesByItem(Request $request)
    {
        if (!$request->has('start') && !$request->has('filter')) {
            $now = Carbon::now();
            $startOfMonth = $now->startOfMonth()->format('Y-m-d');
            $endOfMonth = $now->endOfMonth()->format('Y-m-d');
            return redirect()->route('reports.salesByItem', [
                'start' => $startOfMonth,
                'end' => $endOfMonth,
            ]);
        }

        return view('reports.sales_by_item');
    }

    public function salesByItemDetails(Request $request, Item $item)
    {
        $totalCartItems = CartItem::selectRaw("
                sum(quantity) as quantity,
                sum(cost_of_sales) as cost_of_sales, 
                sum(gross_profit) as gross_profit")
            ->where('item_id', $item->id);

        $totalCartItems = filterByDate($totalCartItems, 'receipt_date')->first();

        $cartItems = CartItem::with('item', 'cart', 'cart.customer')
            ->select('cart_items.*')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('customers', 'customers.id', '=', 'carts.customer_id')
            ->where('cart_items.item_id', $item->id)
            ->when($request->searchQuery, function ($query) use ($request) {
                $query->where('quantity', $request->searchQuery)
                    ->orWhere('carts.reference_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhere('customers.company', 'LIKE', '%' . $request->searchQuery . '%');
            });

        $cartItems = filterByDate($cartItems, 'cart_items.receipt_date')
            ->orderByDesc('cart_items.quantity')->paginate();

        $cartItems->appends([
            'filter' => $request->filter, 'start' => $request->start,
            'end' => $request->end, 'searchQuery' => $request->searchQuery
        ]);

        return view('reports.details.sales_by_item_details', compact('totalCartItems', 'cartItems', 'item'));
    }

    /**
     * Get the sales of employee.
     *
     * @param  \Illuminate\Http\Request $request
     * @return void
     */
    public function salesByEmployee(Request $request)
    {
        $filter = $request->filter;

        $totalUsers = User::whereHas('carts', function ($query) use ($filter) {
            $query->filterByDate($filter);
        })->get();

        $totalEmployeesCount = $totalUsers->count();

        $totalSales = $totalUsers->sum('total_sales');

        $totalVatableSales = $totalUsers->sum('vatable_sales');

        $totalVatAmount = $totalUsers->sum('vat_amount');

        $totalGrossProfit = $totalUsers->sum('gross_profit');

        $totalCostOfSales = $totalUsers->sum('cost_of_sales');

        $users = User::where('name', 'LIKE', '%' . $request->searchQuery . '%')
            ->whereHas('carts', function ($query) use ($filter) {
                $query->filterByDate($filter);
            })->paginate(15);

        $users->appends([
            'filter' => $request->filter,
            'start' => $request->start,
            'end' => $request->end,
            'searchQuery' => $request->searchQuery
        ]);

        return view('reports.sales_by_employee', compact('totalEmployeesCount', 'totalSales', 'totalVatableSales', 'totalVatAmount', 'totalGrossProfit', 'totalCostOfSales', 'users', 'filter'));
    }

    /**
     * Show the collect form collecting receivable.
     *
     * @param   \App\Models\Cart $cart
     * @return void
     */
    public function collectReceivableForm(Cart $cart)
    {
        return view('reports.collect_receivable', compact('cart'));
    }

    /**
     * Update the cart for collecting receivable.
     *
     * @param  \App\Models\Cart $cart
     * @return void
     */
    public function collectReceivableStore(Request $request, Cart $cart)
    {
        $input = $request->all();

        $rules = [
            'cash' => ['bail', 'required', 'numeric'],
            'discount' => ['bail', 'nullable', 'numeric'],
            'change' => ['bail', 'required', 'gte:0']
        ];

        $messages = ['change.gte' => "Please enter sufficient cash!"];

        $validatedData = Validator::make($input, $rules, $messages)->validate();

        $cart->cash = $validatedData['cash'];

        $cart->change = $validatedData['change'];

        $cart->discount = $validatedData['discount'] ?? 0;

        $cart->state = CartState::COMPLETED();

        $cart->is_paid = true;

        $cart->save();

        return redirect()->route('reports.receiptDetail', compact('cart'))->withStatus('The receivable was collected.');
    }

    /**
     * Get sales of cart items by label.
     *
     * @param  \Illuminate\Http\Request $request
     * @return void
     */
    public function salesByLabel(Request $request)
    {
        $filter = $request->filter;

        $labels = Label::where('name', 'LIKE', '%' . $request->searchLabel . '%')
            ->whereHas('items.cartItems')
            ->filterByDate($filter)->paginate(15);

        return view('reports.sales_by_label', compact('labels', 'filter'));
    }

    /**
     * Get details of sales of cart items by label.
     *
     * @param  \Illuminate\Http\Request $request
     * @return void
     */
    public function salesByLabelDetails(Label $label, Request $request)
    {
        $filter = $request->filter;

        $items = $label->items()->whereHas('cartItems')
            ->where('name', 'LIKE', '%' . $request->searchItem . '%')
            ->paginate(15);

        return view('reports.details.sales_by_label_details', compact('filter', 'label', 'items'));
    }

    /**
     * Get customer discounts.
     *
     * @param  \Illuminate\Http\Request $request
     * @return void
     */
    public function discount(Request $request)
    {
        $filter = $request->filter;

        $cartItems = CartItem::whereHas('cart')->where('state', CartItemState::COMPLETED)->filterByDate($filter)->get();

        $totalDiscount = $cartItems->sum('discount');

        $carts = Cart::whereHas('cartItems', function ($query) {
            $query->where('discount', '>', 0);
        })->where(function ($query) use ($request) {
            $query->where('discount', $request->searchQuery)
                ->orWhere('reference_number', $request->searchQuery)
                ->orWhereHas('customer', function ($query) use ($request) {
                    $query->where('company', 'LIKE', '%' . $request->searchQuery . '%');
                })->orWhereHas('user', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->searchQuery . '%');
                });
        })->where('state', CartState::COMPLETED)->filterByDate($filter)->paginate(15);

        $totalCustomer = $carts->where('state', CartState::COMPLETED)->unique('customer_id')->count();

        $carts->appends([
            'filter' => $request->filter,
            'start' => $request->start,
            'end' => $request->end,
            'searchQuery' => $request->searchQuery
        ]);

        return $carts->isEmpty() ? view('reports.empty_blades.empty_items', compact('carts')) : view('reports.discounts', compact('totalCustomer', 'totalDiscount', 'carts', 'filter'));
    }

    public function taxes(Request $request)
    {
        $filter = $request->filter;

        $totalCarts = Cart::where('state', CartState::COMPLETED)->filterByDate($filter)->get();

        $totalCustomers = $totalCarts->unique('customer_id')->count();

        $totalTransactions = $totalCarts->count();

        $totalVatableSales = $totalCarts->sum('vatable_sales');

        $totalVatAmount = $totalCarts->sum('vat_amount');

        $carts = Cart::where('state', CartState::COMPLETED)
            ->where(function ($query) use ($request) {
                $query->where('reference_number', $request->searchQuery)
                    ->orWhere('vatable_sales', $request->searchQuery)
                    ->orWhere('vat_amount', $request->searchQuery)
                    ->orWhereHas('customer', function ($query) use ($request) {
                        $query->where('company', 'LIKE', '%' . $request->searchQuery . '%');
                    });
            })->filterByDate($filter)->orderByDesc('id')->paginate(15);

        $carts->appends([
            'filter' => $request->filter,
            'start' => $request->start,
            'end' => $request->end,
            'searchQuery' => $request->searchQuery
        ]);

        return $carts->isEmpty() ? view('reports.empty_blades.empty_items', compact('carts')) : view('reports.taxes', compact('totalCustomers', 'totalTransactions', 'totalVatableSales', 'totalVatAmount', 'carts', 'filter'));
    }

    public function expenses(Request $request)
    {
        $filter = $request->filter;

        $expenses = Expense::where('employee_id', 'LIKE', '%' . $request->searchQuery . '%')
            ->select('employee_id')->selectRaw('SUM(amount) as amount')
            ->filterByDate($filter)
            ->groupBy('employee_id')->paginate(10);

        $totalExpenses = $expenses->sum('amount');

        $expenseDistributions = ExpenseDistribution::select('account_title_id')
            ->selectRaw('SUM(amount) as amount')
            ->filterByDate($filter)
            ->groupBy('account_title_id')->get();

        $expenses->appends(['filter' => $request->filter, 'searchQuery' => $request->searchQuery]);

        return $expenses->isEmpty() ? view('reports.empty_blades.empty_expenses', compact('expenses')) : view('reports.expenses', compact('totalExpenses', 'filter', 'expenses', 'expenseDistributions'));
    }

    public function refunds(Request $request)
    {
        $filter = $request->filter;

        $refunds = Refund::when($request->id, function ($query) {
            $query->where('id', request()->id);
        })->filterByDate($filter)->orderByDesc('created_at')->paginate(15);

        $totalRefunds = $refunds->sum('amount');

        $numberOfRefunds = $refunds->count();

        $refunds->appends([
            'filter' => $request->filter,
            'start' => $request->start,
            'end' => $request->end,
            'searchQuery' => $request->searchQuery
        ]);

        return $refunds->isEmpty() ? view('reports.empty_blades.empty_refunds', compact('refunds')) : view('reports.refunds', compact('refunds', 'filter', 'totalRefunds', 'numberOfRefunds'));
    }

    public function refundShow(Refund $refund)
    {
        return view('reports.details.refund_detail', compact('refund'));
    }

    public function badOrders(Request $request)
    {
        // $filter = $request->filter;

        // $badOrders = BadOrder::when($request->searchQuery, function ($query) use ($request) {
        //     $query->where(function ($query) use ($request) {
        //         $query->whereHas('cartItem', function ($query) use ($request) {
        //             $query->where('quantity', $request->searchQuery)
        //                             ->orWhereHas('cart', function ($query) use ($request) {
        //                                 $query->where('reference_number', $request->searchQuery)
        //                                     ->orWhereHas('customer', function ($query) use ($request) {
        //                                         $query->where('personnel_name', 'LIKE', '%' . $request->searchQuery . '%')
        //                                             ->orWhere('company', 'LIKE', '%' . $request->searchQuery . '%');
        //                                     });
        //                             })->orWhereHas('item', function ($query) use ($request) {
        //                                 $query->where('name', 'LIKE', '%' . $request->searchQuery . '%');
        //                             });
        //         });
        //     })->orWhereHas('customer', function ($query) use ($request) {
        //         $query->searchCustomers($request->searchQuery);
        //     });
        // })->when($request->id, function ($query) {
        //     $query->where('id', request()->id);
        // })->filterByDate($filter)->orderByDesc('created_at')->paginate(15);

        // $totalBadOrders = $badOrders->sum('total_amount');

        // $numberOfBadOrders = $badOrders->count();

        // $badOrders->appends([
        //         'filter' => $request->filter,
        //         'start' => $request->start,
        //         'end' => $request->end,
        //         'searchQuery' => $request->searchQuery]);

        return view('reports.bad_order');
    }

    public function badOrderShow(BadOrder $badOrder)
    {
        return view('reports.details.bad_order_detail', compact('badOrder'));
    }

    public function print(Cart $cart)
    {
        $pdf = PDF::loadView('pdf.receipt-detail', compact('cart'));

        return $pdf->stream($cart->reference_number . '-receipt-detail.pdf');
    }

    public function badOrderItems()
    {
        return view('reports.bad_order_items');
    }

    public function salesBySalesperson(Request $request, User $user, Cart $cart)
    {
        $teams = Team::select('teams.id', 'teams.name')
            ->selectRaw("sum(carts.total_sales) as carts_total_sales
            ")->join('team_user', 'team_user.team_id', '=', 'teams.id')
            ->join('users', 'users.id', '=', 'team_user.user_id')
            ->join('carts', 'carts.salesman_id', '=', 'users.id')
            ->groupBy('teams.id', 'teams.name');

        $teams = filterByDate($teams, 'carts.receipt_date');

        $teams = $teams->groupBy('teams.id')->paginate();

        return view('reports.sales_by_salesperson');
    }

    public function salesBySalespersonDetails(Request $request, Salesperson $salesperson)
    {
        $filter = $request->filter;

        $totalCarts = Cart::where('state', CartState::COMPLETED)
            ->whereHas('salesperson', function ($query) use ($salesperson) {
                $query->where('salesperson_id', $salesperson->id);
            })->filterByDate($filter)->get();

        $totalTransactions = $totalCarts->count();

        $totalSales = $totalCarts->sum('total_sales');

        $totalCostOfSales = $totalCarts->sum('cost_of_sales');

        $totalGrossProfit = $totalCarts->sum('gross_profit');

        $totalVatableSales = $totalCarts->sum('vatable_sales');

        $totalVatAmount = $totalCarts->sum('vat_amount');

        $carts = Cart::where(function ($query) use ($request) {
            $query->where('reference_number', 'LIKE', '%' . $request->searchQuery . '%')
                ->orWhere('si_number', 'LIKE', '%' . $request->searchQuery . '%')
                ->orWhere('dr_number', 'LIKE', '%' . $request->searchQuery . '%')
                ->orWhereHas('customer', function ($query) use ($request) {
                    $query->where('company', 'LIKE', '%' . $request->searchQuery . '%');
                });
        })->whereHas('salesperson', function ($query) use ($salesperson) {
            $query->where('salesperson_id', $salesperson->id);
        })->where('state', CartState::COMPLETED)
            ->filterByDate($filter)->orderByDesc('id')->paginate(15);

        $carts->appends([
            'filter' => $request->filter,
            'start' => $request->start,
            'end' => $request->end,
            'searchQuery' => $request->searchQuery
        ]);

        return view('reports.details.sales_by_salesperson_detail', compact('filter', 'totalSales', 'totalCarts', 'totalGrossProfit', 'totalVatableSales', 'totalVatAmount', 'totalCostOfSales', 'totalTransactions', 'carts', 'salesperson'));
    }

    public function salesByPrincipal(Request $request)
    {
        $filter = $request->filter;
        $suppliers = Supplier::where('is_principal', 1)->get();

        foreach ($suppliers as $supplier) {
            $itemIds = $supplier->supplierItems->pluck('item_id');

            if ($filter == "range") {
                $cartItems = CartItem::whereIn('item_id', $itemIds)
                    ->where('state', CartItemState::COMPLETED)
                    ->whereDate('receipt_date', '>=', $request->start)
                    ->whereDate('receipt_date', '<=', $request->end)->get();
            } else {
                $cartItems = CartItem::whereIn('item_id', $itemIds)
                    ->where('state', CartItemState::COMPLETED)
                    ->whereDate('receipt_date', now())->get();
            }

            $totalSales = 0;

            foreach ($cartItems as $cartItem) {
                $totalSales += $cartItem->price_with_tax * $cartItem->quantity;
            }

            $totalCostOfSales = $cartItems->sum('cost_of_sales');
            $totalDiscount = $cartItems->sum('discount');
            $totalGrossProfit = $cartItems->sum('gross_profit');
            $totalVatableSales = round(($totalSales - $totalDiscount) / getBaseValueWithTax(), 2);
            $totalVatAmount = ($totalSales - $totalVatableSales) - $totalDiscount;

            $supplier['total_sales'] = $totalSales;
            $supplier['cost_of_sales'] = $totalCostOfSales;
            $supplier['discount'] = $totalDiscount;
            $supplier['gross_profit'] = $totalGrossProfit;
            $supplier['vatable_sales'] = $totalVatableSales;
            $supplier['vat_amount'] = $totalVatAmount;
        }

        $cartItems = CartItem::whereHas('item', function ($query) {
            $query->whereHas('supplierItems')->where('state', CartItemState::COMPLETED);
        })->filterByDate($filter)->get();

        $totalSales = 0;

        foreach ($cartItems as $cartItem) {
            $totalSales += $cartItem->price_with_tax * $cartItem->quantity;
        }

        $totalCostOfSales = $cartItems->sum('cost_of_sales');
        $totalDiscount = $cartItems->sum('discount');
        $totalGrossProfit = $cartItems->sum('gross_profit');
        $totalVatableSales = round(($totalSales - $totalDiscount) / getBaseValueWithTax(), 2);
        $totalVatAmount = ($totalSales - $totalVatableSales) - $totalDiscount;

        return view('reports.sales_by_supplier', compact(
            'suppliers',
            'filter',
            'totalSales',
            'totalVatableSales',
            'totalCostOfSales',
            'totalDiscount',
            'totalGrossProfit',
            'totalVatAmount'
        ));
    }

    public function salesByPrincipalShow(Request $request, Supplier $supplier)
    {
        $totalCartItems = $this->totalCartItems($request, $supplier->user->id);

        $cartItems = $this->cartItems($request, $supplier->user->id);

        $cartItems->appends([
            'filter' => $request->filter, 'start' => $request->start,
            'end' => $request->end, 'searchItem' => $request->searchItem
        ]);

        $customers = $this->customers($request, $supplier->user->id);

        $customers->appends([
            'filter' => $request->filter, 'start' => $request->start,
            'end' => $request->end
        ]);

        return view('reports.sales_by_supplier_show', compact('supplier', 'totalCartItems', 'cartItems', 'customers'));
    }

    public function salesByCustomerCategory()
    {
        return view('reports.sales_by.customer_category');
    }

    public function truckingSales(Request $request)
    {
        $truckings = Trucking::whereHas('carts')
            ->where(function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhere('id', 'LIKE', '%' . $request->searchQuery . '%');
            })->latest()->paginate();

        $truckings->appends(['searchQuery' => $request->searchQuery]);

        return $truckings->isEmpty() ? view('reports.empty_blades.empty_items', compact('truckings')) : view('reports.trucking_sales', compact('truckings'));
    }

    public function truckingSalesDetails(Request $request, Trucking $trucking)
    {
        $carts = Cart::where(function ($query) use ($request) {
            $query->where('reference_number', 'LIKE', '%' . $request->searchQuery . '%')
                ->orWhere('si_number', 'LIKE', '%' . $request->searchQuery . '%')
                ->orWhere('dr_number', 'LIKE', '%' . $request->searchQuery . '%')
                ->orWhereHas('customer', function ($query) use ($request) {
                    $query->where('company', 'LIKE', '%' . $request->searchQuery . '%');
                });
        })->whereHas('trucking', function ($query) use ($trucking) {
            $query->where('trucking_id', $trucking->id);
        })->latest()->paginate(15);

        $carts->appends(['searchQuery' => $request->searchQuery]);

        return view('reports.details.trucking_sales_details', compact('carts', 'trucking'));
    }

    public function customersReport()
    {
        return view('reports.customer_report');
    }

    /**
     * Customers Report Details.
     *
     * @param Request $request
     * @param Customer $customer
     * @return void
     */
    public function customerReportDetails(Request $request, Customer $customer)
    {
        $start = $request->all()['start'];
        $end = $request->all()['end'];
        $supplierId = $request->all()['supplier'];
        $salesPersonId = $request->all()['salesPerson'];

        return view('reports.details.customer_report_details', compact(
            'customer',
            'start',
            'end',
            'supplierId',
            'salesPersonId',
        ));
    }

    /**
     * Export to excel file the list of customers from the database.
     *
     * @return void
     */
    public function export(Request $request)
    {
        return new ReceiptExport($request);
    }

    public function exportExpenses(Request $request)
    {
        return new ExpensesExport($request);
    }

    public function exportSalesByItem(Request $request)
    {
        return new SalesByItemExport($request);
    }

    public function exportSalesByPrincipal(Request $request)
    {
        return new SalesByPrincipalExport($request);
    }

    public function exportSalesByCustomerCategory(Request $request)
    {
        return new SalesByCustomerCategoryExport($request);
    }

    public function exportDiscounts(Request $request)
    {
        return new DiscountsExport($request);
    }

    public function exportTaxes(Request $request)
    {
        return new TaxesExport($request);
    }

    public function exportSalesBySalesperson(Request $request)
    {
        return new SalesBySalespersonExport($request);
    }

    public function exportInvoice(Cart $cart)
    {
        return Excel::download(new InvoiceExport($cart), 'Invoice.xlsx');
    }

    public function exportCustomersReport(Request $request)
    {
        return new CustomersReportExport($request);
    }

    public function exportSalesPerItem(Request $request)
    {
        return new SalesPerItemExport($request);
    }

    public function exportBadOrderItems(Request $request)
    {
        return new BadOrderItemsExport($request);
    }

    public function exportCustomersReportDetails(Request $request, Customer $customer)
    {
        return new CustomerReportDetailsExport($request, $customer);
    }

    public function exportRefund(Request $request)
    {
        return new RefundExport($request);
    }

    public function exportTruckingSalesDetails(Request $request, Trucking $trucking)
    {
        return new TruckingSalesDetailsReportExport($request, $trucking);
    } 
    
    public function itemRanking(Request $request)
    {
        if (!$request->has('start') && !$request->has('filter')) {
            $now = Carbon::now();
            $startOfMonth = $now->startOfMonth()->format('Y-m-d');
            $endOfMonth = $now->endOfMonth()->format('Y-m-d');
            return redirect()->route('reports.itemRanking', [
                'start' => $startOfMonth,
                'end' => $endOfMonth,
            ]);
        }

        return view('reports.item_ranking');
    }

    public function supplierItemSales(Request $request)
    {
        if (!$request->has('start') && !$request->has('filter')) {
            $now = Carbon::now();
            $startOfMonth = $now->startOfMonth()->format('Y-m-d');
            $endOfMonth = $now->endOfMonth()->format('Y-m-d');
            return redirect()->route('reports.supplierItemSales', [
                'start' => $startOfMonth,
                'end' => $endOfMonth,
            ]);
        }

        return view('reports.supplier_item_sales');
    }

    public function payments(Request $request)
    {
        if (!$request->has('start') && !$request->has('filter')) {
            $now = Carbon::now();
            $startOfMonth = $now->startOfMonth()->format('Y-m-d');
            $endOfMonth = $now->endOfMonth()->format('Y-m-d');
            return redirect()->route('reports.payments', [
                'start' => $startOfMonth,
                'end' => $endOfMonth,
            ]);
        }

        return view('reports.payment.payment_reports');
    }

    public function paymentDetails(Payment $payment)
    {
        return view('reports.payment.payment_details', compact('payment'));
    }

    public function exportPaymentDeductions(Request $request)
    {
        return new PaymentDeductionExport($request);
    }

    public function exportCustomerPaymentDeductions(Request $request)
    {
        return new ExportCustomerPaymentDeductions($request);
    }
}
