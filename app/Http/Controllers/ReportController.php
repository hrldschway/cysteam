<?php

namespace App\Http\Controllers;

use App\Enums\CartState;
use App\Enums\CartPaymentType;
use App\Exports\DiscountsExport;
use App\Exports\ExpensesExport;
use App\Exports\InvoiceExport;
use App\Exports\ReceiptExport;
use App\Exports\SalesByCustomerCategoryExport;
use App\Exports\SalesByItemExport;
use App\Exports\SalesByPrincipalExport;
use App\Exports\SalesBySalespersonExport;
use App\Exports\TaxesExport;
use App\Models\BadOrder;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Expense;
use App\Models\Item;
use App\Models\User;
use App\Models\Label;
use App\Models\Refund;
use App\Models\Supplier;
use App\Models\Trucking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class ReportController extends Controller
{
    /**
     * Get the reciepts of carts.
     *
     * @param  \Illuminate\Http\Request $request
     * @return void
     */
    public function receipt(Request $request)
    {
        $filter = $request->filter;
       
        if ($request->receipt_type  == "si") {
            $carts = Cart::whereState(CartState::COMPLETED)->where(function ($query) use ($request) {
                $query->where('reference_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhere('si_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->searchQuery . "%");
                    })
                    ->orWhereHas('customer', function ($query) use ($request) {
                        $query->where('company', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('extension_name', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('personnel_name', 'LIKE', '%' . $request->searchQuery . "%");
                    });
            })->whereNotNull('si_number')
            ->filterByDate($filter)->orderByDesc('id')->paginate();
        }else if ($request->receipt_type  == "dr"){
            $carts = Cart::whereState(CartState::COMPLETED)->where(function ($query) use ($request) {
                $query->where('reference_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhere('dr_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->searchQuery . "%");
                    })
                    ->orWhereHas('customer', function ($query) use ($request) {
                        $query->where('company', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('extension_name', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('personnel_name', 'LIKE', '%' . $request->searchQuery . "%");
                    });
            })->whereNotNull('dr_number')
            ->filterByDate($filter)->orderByDesc('id')->paginate();
        }else{
            $carts = Cart::whereState(CartState::COMPLETED)->where(function ($query) use ($request) {
                $query->where('reference_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhere('si_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhere('dr_number', 'LIKE', '%' . $request->searchQuery . '%')
                    ->orWhereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->searchQuery . "%");
                    })
                    ->orWhereHas('customer', function ($query) use ($request) {
                        $query->where('company', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('extension_name', 'LIKE', '%' . $request->searchQuery . "%")
                            ->orWhere('personnel_name', 'LIKE', '%' . $request->searchQuery . "%");
                    });
            })->filterByDate($filter)->orderByDesc('id')->paginate();
        }

        $totalCarts = $carts;
        $totalCartsCount = $totalCarts->count();
        $totalCustomersCount = $totalCarts->unique('customer_id')->count();
        $totalEmployeesCount = $totalCarts->unique('user_id')->count();
        $totalSales = $totalCarts->sum('total_sales');

        $carts->appends([
            'filter' => $request->filter, 
            'start' => $request->start,
            'end' => $request->end,
            'searchQuery' => $request->searchQuery]);

        return view('reports.receipts', compact('totalCartsCount', 'totalCustomersCount', 'totalEmployeesCount', 'totalSales', 'carts', 'filter'));
    }

    /**
     * Get the reciept of specified cart.
     *
     * @param  App\Models\Cart $cart
     * @return void
     */
    public function receiptDetail(Cart $cart)
    {
        return view('reports.details.receipt_detail', compact('cart'));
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
            ->where(function($query) use($request) {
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
        $filter = $request->filter;

        $totalCartItems = CartItem::whereHas('item')->filterByDate($filter)->get();

        $totalItemCount = $totalCartItems->unique('item_id')->count();

        $totalQuantityCount = $totalCartItems->sum('quantity');

        $totalCostOfSaleCount = $totalCartItems->sum('cost_of_sales');

        $totalGrossProfit = $totalCartItems->sum('gross_profit');

        $items = CartItem::select('item_id')->selectRaw('sum(quantity) as quantity, sum(cost_of_sales) as cost_of_sales, sum(gross_profit) as gross_profit, sum(discount) as itemDiscount')
        ->where(function ($query) use ($request) {
            $query->whereHas('item', function ($query) use($request) {
                $query->where('name', 'LIKE', '%' . $request->searchQuery . '%');
            });
        })->groupBy('item_id')->orderByDesc('quantity')->filterByDate($filter)->paginate();

        $items->appends(['filter' => $request->filter,
                         'start' => $request->start,
                         'end' => $request->end, 
                         'searchQuery' => $request->searchQuery]);

        return view('reports.sales_by_item', compact('totalItemCount', 'totalQuantityCount', 'totalCostOfSaleCount', 'totalGrossProfit', 'items', 'filter'));
    }

    public function salesByItemDetails(Request $request, Item $item)
    {
        $filter = $request->filter;

        $totalCartItems = CartItem::whereHas('item', function ($query) use ($item) {
            $query->where('id', $item->id);
        })->filterByDate($filter)->get();

        $totalQuantityCount = $totalCartItems->sum('quantity');

        $totalCostOfSaleCount = $totalCartItems->sum('cost_of_sales');

        $totalGrossProfit = $totalCartItems->sum('gross_profit');

        $items = CartItem::whereHas('item', function ($query) use ($item) {
                    $query->where('id', $item->id);
                })->where(function ($query) use ($request) {
                    $query->where('quantity', $request->searchQuery)
                        ->orWhereHas('cart', function ($query) use ($request) {
                            $query->where('reference_number', 'LIKE', '%' . $request->searchQuery . '%');
                        });
                })->filterByDate($filter)->orderByDesc('quantity')->paginate(15);

        $items->appends(['filter' => $request->filter,
                         'start' => $request->start,
                         'end' => $request->end, 
                         'searchQuery' => $request->searchQuery]);

        return view('reports.details.sales_by_item_details', compact('totalQuantityCount', 'totalCostOfSaleCount', 'totalGrossProfit', 'items', 'filter'));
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

        $users->appends(['filter' => $request->filter, 
                        'start' => $request->start,
                        'end' => $request->end, 
                        'searchQuery' => $request->searchQuery]);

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

        $cartItems = CartItem::whereHas('cart')->filterByDate($filter)->get();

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
                })->filterByDate($filter)->paginate(15);

        $totalCustomer = $carts->unique('customer_id')->count();

        $carts->appends(['filter' => $request->filter,
                         'start' => $request->start,
                         'end' => $request->end,                
                         'searchQuery' => $request->searchQuery]);

        return view('reports.discounts', compact('totalCustomer', 'totalDiscount', 'carts', 'filter'));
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

        $carts->appends(['filter' => $request->filter, 
                        'start' => $request->start,
                        'end' => $request->end,
                        'searchQuery' => $request->searchQuery]);

        return view('reports.taxes', compact('totalCustomers', 'totalTransactions', 
            'totalVatableSales', 'totalVatAmount', 'carts', 'filter'));
    }

    public function expenses(Request $request)
    {
        $filter = $request->filter;

        $expenses = Expense::where('expense_category', 'LIKE', '%' . $request->searchQuery . '%')
            ->select('expense_category')->selectRaw('SUM(amount) as amount')
            ->filterByDate($filter)
            ->groupBy('expense_category')->paginate(15);

        $totalExpenses = $expenses->sum('amount');

        $expenses->appends(['filter' => $request->filter, 'searchQuery' => $request->searchQuery]);
        
        return view('reports.expenses', compact('totalExpenses', 'filter', 'expenses'));
    }

    public function refunds(Request $request)
    {
        $filter = $request->filter;

        $refunds = Refund::when($request->id, function($query) {
            $query->where('id', request()->id);
        })->filterByDate($filter)->orderByDesc('created_at')->paginate(15);

        $refunds->appends(['filter' => $request->filter,
                         'start' => $request->start,
                         'end' => $request->end, 
                         'searchQuery' => $request->searchQuery]);

        return view('reports.refunds', compact('refunds', 'filter'));
    }

    public function refundShow(Refund $refund)
    {
        return view('reports.details.refund_detail', compact('refund'));
    }

    public function badOrders(Request $request)
    {
        $filter = $request->filter;

        $badOrders = BadOrder::where(function ($query) use ($request) {
                        $query->whereHas('cartItem', function ($query) use ($request) {
                            $query->where('quantity', $request->searchQuery)
                                ->orWhereHas('cart', function ($query) use ($request) {
                                    $query->where('reference_number', $request->searchQuery)
                                        ->orWhereHas('customer', function ($query) use ($request) {
                                            $query->where('personnel_name', 'LIKE', '%' . $request->searchQuery . '%')
                                                ->orWhere('company', 'LIKE', '%' . $request->searchQuery . '%');
                                            });
                                })->orWhereHas('item', function ($query) use ($request) {
                                    $query->where('name', 'LIKE', '%' . $request->searchQuery . '%');
                                });
                            });
                        })->when($request->id, function($query) {
                                $query->where('id', request()->id);
                            })->filterByDate($filter)->orderByDesc('created_at')->paginate(15);

        $badOrders->appends([
                'filter' => $request->filter,
                'start' => $request->start,
                'end' => $request->end, 
                'searchQuery' => $request->searchQuery]);

        return view('reports.bad_order', compact('badOrders', 'filter'));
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

    public function salesBySalesperson(Request $request, User $user, Cart $cart)
    {
        $filter = $request->filter;

        $totalUsers = User::whereHas('sales', function ($query) use ($filter) {
                $query->filterByDate($filter);
            })->get();

        $totalSalespeopleCount = $totalUsers->count();

        $totalSales = $totalUsers->sum('salesperson_total_sales');

        $totalVatableSales = $totalUsers->sum('salesperson_vatable_sales');

        $totalVatAmount = $totalUsers->sum('salesperson_vat_amount');

        $totalGrossProfit = $totalUsers->sum('salesperson_gross_profit');

        $totalCostOfSales = $totalUsers->sum('salesperson_cost_of_sales');

        $users = User::where('name', 'LIKE', '%' . $request->searchQuery . '%')
            ->whereHas('sales', function ($query) use ($filter) {
                $query->filterByDate($filter);
            })->paginate(15);

        $users->appends(['filter' => $request->filter, 
                        'start' => $request->start,
                        'end' => $request->end, 
                        'searchQuery' => $request->searchQuery]);

        return view('reports.sales_by_salesperson', compact('totalSalespeopleCount', 'user', 'cart', 'totalSales', 'totalVatableSales', 'totalVatAmount', 'totalGrossProfit', 'totalCostOfSales', 'users', 'filter'));
    }

    public function salesBySalespersonDetails(Request $request, User $user)
    {
        $filter = $request->filter;

        $totalCarts = Cart::whereHas('user', function ($query) use ($user) {
            $query->where('salesman_id', $user->id);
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
                }); })
                ->whereHas('user', function ($query) use ($user) {
                $query->where('salesman_id', $user->id);
                })
                ->filterByDate($filter)->orderByDesc('id')->paginate(15);

        $carts->appends(['filter' => $request->filter, 
                        'start' => $request->start,
                        'end' => $request->end, 
                        'searchQuery' => $request->searchQuery]);

        return view('reports.details.sales_by_salesperson_detail', compact('filter', 'totalSales', 'totalCarts', 'totalGrossProfit', 'totalVatableSales', 'totalVatAmount', 'totalCostOfSales', 'totalTransactions', 'carts', 'user'));
    }

    public function salesByPrincipal(Request $request)
    {
        $filter = $request->filter;
        $suppliers = Supplier::all();

        foreach ($suppliers as $supplier) {
            $itemIds = $supplier->supplierItems->pluck('item_id');
            
            if ($filter == "range") {
                $cartItems = CartItem::whereIn('item_id', $itemIds)
                    ->whereDate('created_at', '>=' , $request->start)
                    ->whereDate('created_at', '<=' , $request->end)->get();
            }else{
                $cartItems = CartItem::whereIn('item_id', $itemIds)
                    ->whereDate('created_at', now())->get();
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
                $query->whereHas('supplierItems');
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

        return view('reports.sales_by_supplier', compact('suppliers', 'filter', 'totalSales',
            'totalVatableSales', 'totalCostOfSales', 'totalDiscount', 
            'totalGrossProfit', 'totalVatAmount'));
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
        return view('reports.trucking_sales', compact('truckings'));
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
}
