<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseRequestState;
use App\Models\Customer;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Http\Requests\PurchaseOrderRequest;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $purchaseOrders = PurchaseOrder::purchaseOrders()->searchPurchaseOrders($request->get('searchPurchaseOrder'))->orderbyDesc('created_at')->paginate(15);

        $purchaseOrders->appends(['searchPurchaseOrder' => $request->get('searchPurchaseOrder')]);

        return view('purchaseOrder.index', compact('purchaseOrders'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Get all id and name of suppliers.
        $suppliers = Supplier::all('id', 'name');

        // Get the value of PurchaseOrderState enum class.
        $purchaseOrderStates = array_values(PurchaseOrderState::asArray());

        return view('purchaseOrder.create', compact('purchaseOrderStates', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PurchaseOrderRequest $request)
    {
        $purchaseOrder = new PurchaseOrder($request->validated());

        $purchaseOrder->save();

        $this->attach($request, $purchaseOrder, 'customer', 'single');

        return redirect()->route('purchaseOrders.index')->withStatus('Purchase order was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, PurchaseOrder $purchaseOrder)
    {
        // Check if purchase order has state of approved or cancelled then show the 404 page.
        if(!in_array($purchaseOrder->state, array_values(PurchaseOrderState::asArray()))) {
            return abort(404);
        }

        // Get the related purchase order items then paginate it.
        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems($request->get('searchPurchaseOrderItem'))->paginate(15, ['*'], 'purchaseOrderItemPage');

        // Append the search query for purchase order item.
        $purchaseOrderItems->appends(['searchPurchaseOrderItem' => $request->get('searchPurchaseOrderItem')]);

        return view('purchaseOrder.show', compact('purchaseOrder', 'purchaseOrderItems'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(purchaseOrder $purchaseOrder)
    {
        // Get all id and name of suppliers.
        $suppliers = Supplier::all('id', 'name');

        // Get the value of PurchaseOrderState enum class.
        $purchaseOrderStates = array_values(PurchaseOrderState::asArray());

        return view('purchaseOrder.edit', compact('purchaseOrder', 'purchaseOrderStates', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PurchaseOrderRequest $request, PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->fill($request->validated())->save();

        $this->attach($request, $purchaseOrder, 'supplier', 'single');

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'))->withStatus("Purchase order was updated!");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();

        return redirect()->route('purchaseOrders.index')->withStatus('Purchase order was deleted!');
    }

    /**
     * Checkout the accepted purchase order items.
     * 
     * @param  \App\Models\PurchaseOrder $purchaseOrder
     * @return void 
     */
    public function checkout(PurchaseOrder $purchaseOrder)
    {
        $total = $purchaseOrder->purchaseOrderItems()->selectRaw('sum(quantity * price) as total')->whereState('Accepted')->get()->first();

        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems()->with('medicine:id,name')->get();

        if (!count($purchaseOrderItems)) {
            return back()->withStatus('No accepted purchase order items.');
        }

        return view('purchaseOrder.checkout', compact('purchaseOrder', 'purchaseOrderItems', 'total'));
    }
}
