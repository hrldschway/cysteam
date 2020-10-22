<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseRequestState;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Traits\AttachTrait;
use App\Http\Requests\PurchaseRequestRequest;
use Illuminate\Http\Request;

class PurchaseRequestController extends Controller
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
        // Get all purchase requests.
        $purchaseRequests = PurchaseOrder::purchaseRequests()->searchPurchaseOrders($request->get('searchPurchaseRequest'))->paginate(15, ['*'], 'purchaseRequestPage');

        // Append searchPurchaseRequest from $request response.
        $purchaseRequests->append(['searchPurchaseRequest' => $request->get('searchPurchaseRequest')]);

        return view('purchase_requests.index', compact('purchaseRequests'));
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

        return view('purchase_requests.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PurchaseRequestRequest $request)
    {
        // Instantiate the PurchaseOrder model with the validated data.
        $purchaseOrder = new PurchaseOrder($request->validated());

        // Save the purchase order to the database.
        $purchaseOrder->save();

        // Attach the related supplier to the purchase order.
        $this->attach($request, $purchaseOrder, 'supplier', 'single');

        return redirect()->route('purchaseRequests.index')->withStatus('Purchase requests was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request   $request
     * @param  \App\Models\PurchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, PurchaseOrder $purchaseOrder)
    {
        // Check if purchase order has state of approved or cancelled then show the 404 page.
        if(in_array($purchaseOrder->state, array_values(PurchaseOrderState::asArray()))) {
            return abort(404);
        }

        // Get the related purchase order items.
        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems($request->get('searchPurchaseOrderItem'))->paginate(15, ['*'], 'purchaseOrderItemPage');

        // Append the search query for purchase order item.
        $purchaseOrderItems->appends(['searchPurchaseOrderItem' => $request->get('searchPurchaseOrderItem')]);

        return view('purchase_requests.show', compact('purchaseOrder', 'purchaseOrderItems'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PurchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function edit(PurchaseOrder $purchaseOrder)
    {
        // Get the purchase request states.
        $purchaseRequestStates = array_values(PurchaseRequestState::asArray());

        // Get all id and name of suppliers.
        $suppliers = Supplier::all('id', 'name');

        return view('purchase_requests.edit', compact('purchaseOrder', 'purchaseRequestStates', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PurchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function update(PurchaseRequestRequest $request, PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->fill($request->validated())->save();

        $this->attach($request, $purchaseOrder, 'supplier', 'single');

        if(in_array($purchaseOrder->state, array_values(PurchaseRequestState::asArray())) && $purchaseOrder->state != 'Approved')
        {
            return redirect()->route('purchaseRequests.show', compact('purchaseOrder'))->withStatus("Purchase request was updated!");
        }

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'))->withStatus("Purchase request was moved to purchase order!");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PurchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();

        return redirect()->route('purchaseOrders.index')->withStatus('Purchase order was deleted!');
    }
}
