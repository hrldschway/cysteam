<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseOrderState;
use App\Models\PurchaseOrder;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  string $state
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $state = 'All')
    {
        $this->authorize('viewAny', PurchaseOrder::class);

        $state = ucwords(str_replace('-', ' ', $state));

        $purchaseOrders = PurchaseOrder::purchaseOrders($state, $request->get('searchPurchaseOrder'))->orderbyDesc('created_at')->paginate(15);

        $purchaseOrders->appends(['searchPurchaseOrder' => $request->get('searchPurchaseOrder')]);

        return view('purchase_orders.index', compact('purchaseOrders', 'state'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PurchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, PurchaseOrder $purchaseOrder)
    {
        $this->authorize('view', $purchaseOrder);

        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems($request->get('searchPurchaseOrderItem'))->paginate(15, ['*'], 'purchaseOrderItemPage');

        $purchaseOrderItems->appends(['searchPurchaseOrderItem' => $request->get('searchPurchaseOrderItem')]);

        return view('purchase_orders.show', compact('purchaseOrder', 'purchaseOrderItems'));
    }

    /**
     * Set the state of purchase order to In Progress.
     *
     * @param  \App\Models\PurchaseOrder $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function inProgress(PurchaseOrder $purchaseOrder)
    {
        $this->authorize('update', $purchaseOrder);

        $purchaseOrder->state = PurchaseOrderState::getValue('IN_PROGRESS');

        $purchaseOrder->save();

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'))->withStatus('Purchase order was set to In Progress.');
    }

}
