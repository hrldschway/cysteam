<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Enums\PaymentTerms;
use App\Exports\CustomerTransactionExport;
use App\Exports\CustomersExport;
use App\Http\Requests\CustomerRequest;
use App\Imports\CustomersImport;
use App\Models\Barangay;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Models\Pricing;
use App\Models\PurchaseOrder;
use App\Models\Municipality;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;

class CustomerController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $customers = Customer::all();
        $totalCustomerCounts = Customer::all()->count();

        $totalCustomerIndebted = Customer::whereHas('collections', function ($query) {
            $query->where('balance', '<>', 0);
        })->count();

        $totalCustomerTransactions = Customer::wherehas('carts', function ($query) {
            $query->whereDate('created_at', '>=', Carbon::today()->subDays(30));
        })->count();

        return $customers->isEmpty() ? view('customer.empty') : view('customer.index', compact('customers', 'totalCustomerCounts', 'totalCustomerIndebted', 'totalCustomerTransactions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $request->session()->keep(['from']);

        $modes = ModeOfPayment::getValues();

        $paymentTerms = PaymentTerms::getValues();

        $customerCategories = CustomerCategory::all('id', 'category');

        $municipalities = Municipality::all('id', 'name');

        $barangays = Barangay::all('id', 'name');

        $customer = null;

        return view('customer.create', compact('modes', 'customerCategories', 'municipalities', 'barangays', 'paymentTerms', 'customer'))->withFrom($request->session()->get('from'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\CustomerRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CustomerRequest $request)
    {
        $customer = new Customer($request->validated());

        if (env('LENDING')) {
            $middleName = $request->middle_name ? $request->middle_name . ' ' : '';
            $fullName = $request->first_name . ' ' . $middleName . $request->last_name;
            $customer->name = $fullName;
        } else {
            if (!env('RETAIL')) {
                $extensionName = $request->extension_name ? ' ' . '(' . $request->extension_name . ')' : '';
                $customer->name = $request->company . $extensionName;
            }
        }

        $customer->date_of_birth = Carbon::createFromFormat('m/d/Y', $request->date_of_birth);

        $customer->credit_limit
            ? $customer->credit_limit = $request->credit_limit
            : $customer->credit_limit = $request->credit_limit = 0;

        $customer->save();

        if ($request->from) {
            return redirect($request->from . '?customerId=' . $customer->id)->with(['status' => 'Customer was created.']);
        }
        return redirect()->route('customers.index')->withStatus('Customer was added!');
    }


    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Customer $customer)
    {
        $carts = Cart::where('customer_id', $customer->id)->searchCarts($request->get('searchCart'))->orderBy('created_at', 'desc')->paginate(15);

        $carts->appends(['searchCart' => $request->get('searchCart')]);

        return view('customer.show', compact('customer', 'carts'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function edit(Customer $customer)
    {
        $customerCategories = CustomerCategory::all();

        $municipalities = Municipality::all();

        $barangays = Barangay::all();

        $modes = ModeOfPayment::getValues();

        $paymentTerms = PaymentTerms::getValues();

        return view('customer.edit', compact('customer', 'modes', 'paymentTerms', 'customerCategories', 'municipalities', 'barangays'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function update(CustomerRequest $request, Customer $customer)
    {
        $customer->fill($request->validated());

        if (env('LENDING')) {
            $middleName = $request->middle_name ? $request->middle_name . ' ' : '';
            $fullName = $request->first_name . ' ' . $middleName . $request->last_name;
            $customer->name = $fullName;
        } else {
            if (!env('RETAIL')) {
                $extensionName = $request->extension_name ? ' ' . '(' . $request->extension_name . ')' : '';
                $customer->name = $request->company . $extensionName;
            }
        }

        $customer->date_of_birth = Carbon::createFromFormat('m/d/Y', $request->date_of_birth);

        $customer->save();

        return redirect()->route('customers.show', compact('customer'))->withStatus('Customer was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->withStatus('Customer was deleted!');
    }

    /**
     * Show the form for attaching purchase order.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function attachPurchaseOrderForm(Customer $customer)
    {
        $purchaseOrders = PurchaseOrder::all('id', 'name');

        return view('customer.purchase_order', compact('customer', 'purchaseOrders'));
    }

    /**
     * Store the attached purchase order to the database.
     *
     * @param  \Illuminate\Http\Request
     * @param  \App\Models\Customer $customer
     * @return \Illuminate\Http\Response
     */
    public function attachPurchaseOrderStore(Request $request, Customer $customer)
    {
        $attached = $this->attach($request, $customer, 'PurchaseOrder', 'multiple');

        return redirect()->route('customers.show', compact('customer'))->withStatus('Purchase order was attached to the customer!');
    }

    /**
     * Detach the purchase order to the supplier.
     *
     * @param  \App\Models\Supplier  $supplier
     * @param  \App\Models\PurchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function detachPurchaseOrder(Customer $customer, PurchaseOrder $purchaseOrder)
    {
        $this->detach($customer, $purchaseOrder);

        return redirect()->route('customers.show', compact('customer'))->withStatus('Purchase order was detached to the customer!');
    }

    /**
     * Export to excel file the list of customers from the database.
     *
     * @return void
     */
    public function export(Request $request)
    {
        return (new CustomersExport())
            ->forSearch($request->search)
            ->forAccountType($request->accountType)
            ->forCategory($request->category)
            ->forMunicipality($request->municipality)
            ->forModeOfPayment($request->modeOfPayment);
    }

    /**
     * Show the form for importing customers.
     *
     * @return void
     */
    public function importForm()
    {
        return view('customer.import');
    }

    /**
     * Import the value of excel file to the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    public function import(Request $request)
    {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new CustomersImport)->import($request->file('file'));

        return redirect()->route('customers.index')->withStatus('Customers was imported!');
    }

    public function getAttributes(Request $request)
    {
        $customer = null;

        if ($request->customer && Customer::whereId($request->customer)->exists()) {
            $customer = Customer::find($request->customer);
        }

        return $customer;
    }

    public function attachPricingForm(Customer $customer)
    {
        $pricings = Pricing::all('id', 'name');

        return view('customer.attach.pricing', compact('customer', 'pricings'));
    }

    public function attachPricingStore(Request $request, Customer $customer)
    {
        Validator::make(
            $request->all(),
            [
                'pricing_id' => ['nullable', 'exists:pricings,id']
            ]
        )->validate();

        $customer->pricing_id = $request->pricing_id;
        $customer->save();

        return redirect()->route('customers.show', compact('customer'))->withStatus('The pricing was attached to the customer.');
    }

    public function detachPricing(Customer $customer, Pricing $pricing)
    {
        $customer->pricing_id = null;
        $customer->save();

        return redirect()->route('customers.show', $customer->id)->withStatus('The pricing was detached to customer.');
    }

    public function wallet(Customer $customer)
    {
        return view('customer.wallet', compact('customer'));
    }

    public function customerTransactionExport(Request $request)
    {
        return new CustomerTransactionExport($request);
    }

    public function comments(Customer $customer)
    {
        return view('customer.comments', compact('customer'));
    }

    public function municipalities(Request $request)
    {
        $municipalities = Municipality::query();

		$municipalities->select('id')->selectRaw('name as text');

		if ($request->search) {
			$municipalities->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$municipalities = $municipalities->paginate(5);

        return response()->json([
            'results' => $municipalities->items(),
            'hasMorePages' => $municipalities->hasMorePages(),
        ]);
    }

    public function customerCategories(Request $request)
    {
        $customerCategories = CustomerCategory::query();

		$customerCategories->select('id')->selectRaw('category as text');

		if ($request->search) {
			$customerCategories->where('category', 'LIKE', '%' . $request->search . '%');
		}

		$customerCategories = $customerCategories->paginate(5);

        return response()->json([
            'results' => $customerCategories->items(),
            'hasMorePages' => $customerCategories->hasMorePages(),
        ]);
    }
}
