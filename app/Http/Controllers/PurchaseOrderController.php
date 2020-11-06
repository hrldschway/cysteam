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
    public function index(Request $request, $state = 'All')
    {
        // Convert the state to state value to be compared in PuchaseRequestState enum value.
        $state = ucwords(str_replace('-', ' ', $state));

        $purchaseOrders = PurchaseOrder::purchaseOrders($state, $request->get('searchPurchaseOrder'))->orderbyDesc('created_at')->paginate(15);

        $purchaseOrders->appends(['searchPurchaseOrder' => $request->get('searchPurchaseOrder')]);

        return view('purchase_orders.index', compact('purchaseOrders', 'state'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, PurchaseOrder $purchaseOrder)
    {
        // Get the related purchase order items then paginate it.
        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems($request->get('searchPurchaseOrderItem'))->paginate(15, ['*'], 'purchaseOrderItemPage');

        // Append the search query for purchase order item.
        $purchaseOrderItems->appends(['searchPurchaseOrderItem' => $request->get('searchPurchaseOrderItem')]);

        return view('purchase_orders.show', compact('purchaseOrder', 'purchaseOrderItems'));
    }

    /**
     * Set the state of purchase order to IN_PROGRESS
     *
     * @param PurchaseOrder $purchaseOrder
     * @return void
     */
    public function inProgress(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->state = PurchaseOrderState::getValue('IN_PROGRESS');

        $purchaseOrder->save();

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'))->withStatus('Purchase order was set to In Progress.');
    }

}
