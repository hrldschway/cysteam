<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Pricing;
use App\Models\PurchaseOrder;
use App\Exports\CustomersExport;
use App\Imports\CustomersImport;
use App\Http\Requests\CustomerRequest;
use App\Models\Barangay;
use App\Models\SubInventory;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\CustomerCategory;
use App\Models\Municipality;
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
        $customers = Customer::searchCustomers($request->get('searchCustomer'));

        $totalCustomerCounts = Customer::all()->count();

        $totalCustomerIndebted = Customer::whereHas('collections', function ($query) {
            $query->where('is_paid', 0);
        })->count();

        $totalCustomerTransactions = Customer::wherehas('carts', function ($query){
            $query->whereDate('created_at', '>=', Carbon::today()->subDays(30));
        })->count();

        // $customers->appends(['searchCustomer' => $request->get('searchCustomer')]);

        return view('customer.index', compact('customers', 'totalCustomerCounts', 'totalCustomerIndebted', 'totalCustomerTransactions'));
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

        $subInventories = SubInventory::whereDoesntHave('customer')->get();

        $customerCategories = CustomerCategory::all('id', 'category');

        $municipalities = Municipality::all('id', 'name');

        $barangays = Barangay::all('id', 'name');

        $customer = null;

        return view('customer.create', compact('modes', 'customerCategories', 'municipalities', 'barangays', 'subInventories', 'customer'))->withFrom($request->session()->get('from'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\CustomerRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CustomerRequest $request)
    {
        $from = $request->session()->get('from');

        $customer = new Customer($request->validated());

        $customer->credit_limit 
            ? $customer->credit_limit = $request->credit_limit 
            : $customer->credit_limit = $request->credit_limit = 0;

        $customer->save();

        return request()->from
            ? redirect()->route($from)->with(['status' => 'Customer was created.', 'customerId' => $customer->id])
            : redirect()->route('customers.index')->withStatus('Customer was added!');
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
        $carts = $customer->carts($request->get('searchCart'))->orderBy('created_at', 'desc')->paginate(15);
        
        $carts->appends(['searchCart' => $request->get('searchCart')]);

        // $municipalities = Municipality::all('id', 'name');
        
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

        $subInventories = SubInventory::all();

        return view('customer.edit', compact('customer', 'modes', 'subInventories', 'customerCategories', 'municipalities', 'barangays'));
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
        $customer->fill($request->validated())->save();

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
    public function export() {
        return new CustomersExport();
    }

    /**
     * Show the form for importing customers.
     *
     * @return void
     */
    public function importForm() {
        return view('customer.import');
    }

    /**
     * Import the value of excel file to the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    public function import(Request $request) {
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

        if($request->customer && Customer::whereId($request->customer)->exists()) {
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

    /**
     * Show the form for attaching the municipality to customer.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Inventory $customer
     * @return \Illuminate\Http\Response
     */
    public function attachMunicipalityForm(Request $request, Customer $customer)
    {
        $request->session()->keep(['active']);

        $municipalities = Municipality::all('id', 'name');

        return view('customer.index-municipality', compact('customer', 'municipalities'));

        // $request->session()->keep(['active']);

        // $municipalities = Municipality::all('id', 'name');

        // return view('customer.attach.municipality', compact('customer', 'municipalities'));
    }

    /**
     * Store the attached municipality to the database.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $customer
     * @return \Illuminate\Http\Response
     */
    public function attachMunicipalityStore(Request $request, Customer $customer)
    {
        $this->attach($request, $customer, 'Lot', 'single');

        return redirect()->route(($request->submit === 'Add' ? 'customers.show' : 'customers.attachLotForm'), compact('customer'))->withStatus('Municipality was attached to the inventory!');
    }

    /**
     * Detach the municipality to the customer.
     *
     * @param  \App\Models\Inventory $inventory
     * @param  \App\Models\Lot $lot
     * @return \Illuminate\Http\Response
     */
    public function detachMunicipality(Customer $customer, Municipality $municipality)
    {
        $this->detach($customer, $municipality);

        return redirect()->route('customers.show', compact('customer'))->withStatus('Municipality was detached to the customer!');
    }
}
