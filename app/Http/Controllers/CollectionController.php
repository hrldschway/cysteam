<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Collection;
use App\Models\Customer;
use App\Http\Requests\CollectionRequest;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\CartPaymentType;
use App\Http\Requests\CartRequest;
use App\Models\Debt;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class CollectionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $customers = Customer::whereHas('collections')->paginate(15);

        $totalCustomers = Customer::whereHas('collections')->count();

        $totalReceivables = Customer::whereHas('collections', function ($query) {
            $query->where('is_paid', 0);
        })->get();

        $collections = Collection::where('collect_type', '!=', 'App\Models\Payment')
                                ->paginate(15)->sortBy('due_date_at');

        $dueCount = $collections->where('is_paid', '!=', 1)->whereNotNull('due_date_at')->count();
        
        return view('collection.index', compact('customers', 'collections', 'dueCount', 'totalCustomers', 'totalReceivables'));
    }

    /**
     * Get the transactions of customer.
     *
     * @param Customer $customer
     * @return \Illuminate\Http\Response
     */
    public function transaction(Customer $customer)
    {
        return view('collection.transaction', compact('customer'));
    }

    public function dues()
    {
        $collections = Collection::where('collect_type', '!=', 'App\Models\Payment')
                                ->where('is_paid', '!=', 1)
                                ->paginate(15)->sortBy('due_date_at');
                                
        $dueCount = $collections->where('due_date_at', '>=', Carbon::today()->toDateString())->count();

        $dueTodayCount = $collections->where('due_date_at', Carbon::today())->count();

        $overdueCount = $collections->where('due_date_at', '<', Carbon::today()->toDateString())->whereNotNull('due_date_at')->count();

        return view('collection.due', compact('collections', 'dueCount', 'overdueCount', 'dueTodayCount'));
    }

    public function overdue()
    {
        $collections = Collection::where('collect_type', '!=', 'App\Models\Payment')
                                ->where('is_paid', '!=', 1)
                                ->where('due_date_at', '<', Carbon::today()->toDateString())
                                ->whereNotNull('due_date_at')
                                ->paginate(15)->sortBy('due_date_at');

        return view('collection.overdue', compact('collections'));
    }

    public function payments(Collection $collection)
    {
        return view('collection.payment', compact('collection'));
    }

    public function chargeInvoiceDetail(Customer $customer, Cart $cart)
    {
        return view('collection.charge_invoice.charge_invoice_detail', compact('customer', 'cart'));
    }

    public function addDeliveryReceiptNumber(Customer $customer, Cart $cart)
    {
        return view('collection.charge_invoice.add.delivery_receipt_number', compact('cart', 'customer'));
    }

    public function storeDeliveryReceiptNumber(CartRequest $request, Customer $customer, Cart $cart)
    {
        $cart->fill($request->validated());

        $cart->user()->associate($request->user())->save();

        return redirect()->route('collections.chargeInvoiceDetail', [$customer->id, $cart->id])->withStatus('Delivery receipt number was added!');
    }

    public function addSalesInvoiceNumber(Customer $customer, Cart $cart)
    {
        return view('collection.charge_invoice.add.sales_invoice_number', compact('cart', 'customer'));
    }

    public function storeSalesInvoiceNumber(CartRequest $request, Customer $customer, Cart $cart)
    {
        $cart->fill($request->validated());

        $cart->user()->associate($request->user())->save();

        return redirect()->route('collections.chargeInvoiceDetail', [$customer->id, $cart->id])->withStatus('Sales Invoice number was added!');
    }
}
