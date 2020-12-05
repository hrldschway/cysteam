<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use App\Models\Municipality;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use App\Traits\AttachTrait;

class CustomerController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $customers = Customer::searchCustomers($request->get('searchCustomer'))->paginate(15);
        
        $customers->appends(['searchCustomer' => $request->get('searchCustomer')]);
        return view('customer.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $municipalities = Municipality::all('id', 'name');
        $modes = array_values(ModeOfPayment::asArray());
        
        return view('customer.create', compact('modes', 'municipalities'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CustomerRequest $request)
    {
        $customer = new Customer($request->validated());
        $customer->save();

        return redirect()->route('customers.index')->withStatus('Customer was added!');
    }

    /**
     * Display the specified resource.
     *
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
        $municipalities = Municipality::all('id', 'name');
        $modes = array_values(ModeOfPayment::asArray());
        return view('customer.edit', compact('customer', 'modes', 'municipalities'));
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
     * @param  \App\Models\Customer  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function attachPurchaseOrderForm(Customer $customer)
    {
        // Get all purchase order.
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
     * @param Illuminate\Http\Request $request
     * @param App\Models\Supplier $supplier
     * @param App\Models\PurchaseOrder $purchaseOrder
     * @return void
     */
    public function detachPurchaseOrder(Supplier $supplier, PurchaseOrder $purchaseOrder)
    {
        $this->detach($supplier, $purchaseOrder);

        return redirect()->route('suppliers.show', compact('supplier'))->withStatus('Purchase order was detached to the supplier!');
    }
}
