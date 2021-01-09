<?php

namespace App\Http\Controllers;

use App\Enums\CartState;
use App\Models\User;
use App\Enums\CartPaymentType;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Expense;
use App\Models\Label;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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

        $totalCartsCount = Cart::whereState(CartState::COMPLETED)->filterByDate($filter)->count();

        $totalCustomersCount = Cart::whereState(CartState::COMPLETED)->whereHas('user')
                                    ->filterByDate($filter)->distinct('customer_id')->count();

        $totalEmployeesCount = Cart::whereState(CartState::COMPLETED)->whereHas('user')
                                    ->filterByDate($filter)->distinct('customer_id')->count();

        $totalSales = Cart::whereState(CartState::COMPLETED)->whereHas('user')
                                    ->filterByDate($filter)->sum('total_sales');

        $carts = Cart::whereState(CartState::COMPLETED)->where(function($query) use($request) {
            $query->where('reference_number', 'LIKE', '%' . $request->searchQuery . '%')
                ->orWhereHas('user', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->searchQuery . "%");
                });
        })->filterByDate($filter)->orderByDesc('id')->paginate(15);
        
        $carts->appends(['filter' => $request->filter, 'searchQuery' => $request->searchQuery]);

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
     * Get the sales of employee.
     *
     * @param  \Illuminate\Http\Request $request
     * @return void
     */
    public function salesByEmployee(Request $request)
    {
        $filter = $request->filter;

        $totalEmployeesCount = User::whereHas('carts', function ($query) use ($filter) {
                $query->filterByDate($filter);
            })->count();

        $totalSales = User::whereHas('carts', function ($query) use ($filter) {
            $query->filterByDate($filter);
        })->get();

        $users = User::where('name', 'LIKE', '%' . $request->searchUser . '%')
            ->whereHas('carts', function ($query) use ($filter) {
                $query->filterByDate($filter);
            })->paginate(15);

        dd($totalSales);

        return view('reports.sales_by_employee', compact('users', 'filter'));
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

        $carts = Cart::filterByPaymentType($paymentType)
            ->whereIsPaid(false)
            ->whereHas('customer', function ($query) use ($request) {
                $query->where('company', 'LIKE', '%' . $request->searchCustomer . '%');
            })->filterByDate($filter)
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('reports.receivables', compact('carts', 'paymentType', 'filter'));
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
            ->whereHas('medicines.cartItems')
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

        $medicines = $label->medicines()->whereHas('cartItems')->where('name', 'LIKE', '%' . $request->searchMedicine . '%')->paginate(15);

        return view('reports.details.sales_by_label_details', compact('filter', 'label', 'medicines'));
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

        $totalMedicineCount = CartItem::whereHas('medicine')->filterByDate($filter)->distinct('medicine_id')->count();

        $totalQuantityCount = CartItem::whereHas('medicine')->filterByDate($filter)->sum('quantity');

        $totalCostOfSaleCount = CartItem::whereHas('medicine')->filterByDate($filter)->sum('cost_of_sales');

        $totalGrossProfit = CartItem::whereHas('medicine')->filterByDate($filter)->sum('gross_profit');

        $items = CartItem::whereHas('medicine', function ($query) use ($request) {
            $query->where('name', 'LIKE', '%' . $request->searchCartItem . '%');
        })->filterByDate($filter)->orderByDesc('created_at')->paginate(15);

        $items->appends(['filter' => $request->filter, 'searchCartItem' => $request->searchCartItem]);

        return view('reports.sales_by_item', compact('totalMedicineCount', 'totalQuantityCount', 'totalCostOfSaleCount', 'totalGrossProfit', 'items', 'filter'));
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

        $totalCustomer = Cart::filterByDate($filter)->distinct('customer_id')->count();

        $totalDiscount = Cart::filterByDate($filter)->sum('discount');

        $carts = Cart::where('reference_number', 'LIKE', '%' . $request->search . '%')->where('discount', '>', 0)->filterByDate($filter)->paginate(15);

        $carts->appends(['filter' => $request->filter, 'search' => $request->search]);

        return view('reports.discounts', compact('totalCustomer', 'totalDiscount', 'carts', 'filter'));
    }

    public function taxes(Request $request)
    {
        $filter = $request->filter;

        $carts = Cart::where('state', CartState::COMPLETED)
            ->whereHas('customer', function ($query) use ($request) {
                $query->where('company', 'LIKE', '%' . $request->searchCustomer . '%');
            })->filterByDate($filter)->orderByDesc('id')->paginate(15);

        return view('reports.taxes', compact('carts', 'filter'));
    }

    public function expenses(Request $request)
    {
        $filter = $request->filter ?? "today";

        $expenses = Expense::where('expense_category', 'LIKE', '%' . $request->searchExpense . '%')
            ->select('expense_category')->selectRaw('SUM(amount) as amount')
            ->filterByDate($filter)
            ->groupBy('expense_category')->get();

        return view('reports.expenses', compact('filter', 'expenses'));
    }
}
