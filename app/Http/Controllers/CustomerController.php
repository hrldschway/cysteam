<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Models\Customer;
use App\Models\PurchaseOrder;
use App\Exports\CustomersExport;
use App\Imports\CustomersImport;
use App\Http\Requests\CustomerRequest;
use App\Models\SubInventory;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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
        $customers = Customer::searchCustomers($request->get('searchCustomer'))->orderByDesc('created_at')->paginate(15);

        $customers->appends(['searchCustomer' => $request->get('searchCustomer')]);

        return view('customer.index', compact('customers'));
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

        // $subInventories = SubInventory::select('id', 'name')->orderBy('name')->get();

        $subInventories = SubInventory::whereDoesntHave('customer')->get();
        // dd($subInventories);

        return view('customer.create', compact('modes', 'subInventories'));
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

        $customer->save();

        return $from
            ? redirect()->route($from)->withStatus('Customer was added!')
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
        return view('customer.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function edit(Customer $customer)
    {
        $modes = ModeOfPayment::getValues();

        $subInventories = SubInventory::whereDoesntHave('customer')->get();

        return view('customer.edit', compact('customer', 'modes', 'subInventories'));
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
<<<<<<< HEAD
     * Show the form for importing items.
=======
     * Show the form for importing customers.
>>>>>>> 8483e65b3275fdc6abda1d26dd338af245e2e618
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
}
