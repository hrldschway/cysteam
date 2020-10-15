<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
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
        $customers = Customer::where('personnel_name', 'LIKE', '%' . $request->get('searchCustomer') . '%')
                    ->orWhere('company', 'LIKE', '%' . $request->get('searchCustomer') . '%')
                    ->orWhere('details', 'LIKE', '%' . $request->get('searchCustomer') . '%')
                    ->orWhere('address', 'LIKE', '%' . $request->get('searchCustomer') . '%')
                    ->orWhere('contact_number', 'LIKE', '%' . $request->get('searchCustomer') . '%')
                    ->orWhere('email', 'LIKE', '%' . $request->get('searchCustomer') . '%')->paginate(15);
        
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
        $modes = array_values(ModeOfPayment::asArray());
        return view('customer.create', compact('modes'));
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
        $searchQuery = $request->get('searchPurchaseOrder');

        $purchaseOrders = $customer->purchaseOrders()
            ->where(function ($query) use ($searchQuery) {
                $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('description', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('state', 'LIKE', '%' . $searchQuery . '%');
            })->paginate(15);

        $purchaseOrders->appends(['searchPurchaseOrder' => $searchQuery]);
        return view('customer.show', compact('customer', 'purchaseOrders'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function edit(Customer $customer)
    {
        $modes = array_values(ModeOfPayment::asArray());
        return view('customer.edit', compact('customer', 'modes'));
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
}
