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

        $carts = Cart::where('state', CartState::COMPLETED)->whereHas('user', function($query) use($request) {
                        $query->where('name', 'LIKE', '%' . $request->searchUser . "%");
                        })->filterByDate($filter)->orderByDesc('id')->paginate(15);

        return view('reports.receipts', compact('carts', 'filter'));
    }

    /**
     * Get the reciept of specified cart.
     *
     * @param  App\Models\Cart $cart
     * @return void
     */
    public function receiptDetail(Cart $cart)
    {
        // $cartItems = $cart->cartItems()->whereHas('medicine.inventories.lots')->get();
        // $cartItems = $cart->cartItems->each(function($cartItem) {
        //     $cartItem->medicine->inventories->each(function($inventory) {
        //         $inventory->lots;
        //     });
        // });
        // dd($cartItems);

        // $cartItems = $cart->cartItems()->with([
        //     'medicine',
        //     'inventories.medicine',
        //     'lots.inventories'
        // ])->get();

        // dd($cartItems);

        // foreach($cart->cartItems as $cartItem) {
        //     // dump($cartItem->medicine);
        //     if($cartItem->medicine) {
        //         foreach($cartItem->medicine->inventories as $inventory) {
        //             // dump($inventory->lots);
        //             foreach($inventory as $lot) {
        //                 dump($lot->lot_number . '       ' . 'Expiration:' . $lot->expiration_date);
        //             }
        //         }
        //     }
        // }
        // return;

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

        $users = User::where('name', 'LIKE', '%' . $request->searchUser . '%')
                    ->whereHas('carts', function($query) use($filter) {
                        $query->filterByDate($filter);
                    })->paginate(15);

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

        if(!in_array($paymentType, array_merge(['All'], $paymentTypes))) {
            return abort(404);
        }

        $carts = Cart::filterByPaymentType($paymentType)
                    ->whereIsPaid(false)
                    ->whereHas('customer', function($query) use($request) {
                        $query->where('company', 'LIKE' , '%' . $request->searchCustomer . '%');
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

        $items = CartItem::whereHas('medicine', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->searchMedicine . '%');
                        })->filterByDate($filter)->orderByDesc('created_at')->paginate(15);

        return view('reports.sales_by_item', compact('items', 'filter'));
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

        $carts = Cart::where('reference_number', 'LIKE', '%' . $request->search . '%')->where('discount', '<>', null)->filterByDate($filter)->paginate(15);

        return view('reports.discounts', compact('carts', 'filter'));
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
        $filter = $request->filter;

        $expenses = Expense::whereHas('user', function ($query) use ($request) {
                            $query->where('name', 'LIKE', '%' . $request->searchUser . '%');
                            })->filterByDate($filter)->orderBy('date_expense')->paginate(15);

        $expenses->appends(['filter' => $request->filter, 'searchUser' => $request->searchUser]);

        return view('reports.expenses', compact('filter', 'expenses'));
    }
}
