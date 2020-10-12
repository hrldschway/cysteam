<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseOrderState;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Http\Requests\PurchaseOrderRequest;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $purchaseOrders = PurchaseOrder::where('name', 'LIKE', '%' . $request->get('searchPurchaseOrder') . '%')->paginate(15);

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
        // Get the value of PurchaseOrderState enum class.
        $purchaseOrderStates = array_values(PurchaseOrderState::asArray());

        return view('purchaseOrder.create', compact('purchaseOrderStates'));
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
        $searchQuery = $request->get('searchPurchaseOrderItem');

        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems()
            ->where(function($query) use($searchQuery) {
                $query->where('quantity', 'LIKE', '%' . $searchQuery . '%')
                      ->orWhere('price', 'LIKE', '%' . $searchQuery . '%')
                      ->orWhereHas('medicine', function($query) use($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
            })->paginate(15);

        $purchaseOrderItems->appends(['searchPurchaseOrderItem' => $searchQuery]);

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
        // Get the value of PurchaseOrderState enum class.
        $purchaseOrderStates = array_values(PurchaseOrderState::asArray());

        return view('purchaseOrder.edit', compact('purchaseOrder', 'purchaseOrderStates'));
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
        $purchaseOrder->fill($request->validated());

        $purchaseOrder->save();

        return redirect()->route('purchaseOrders.index')->withStatus("Purchase order was updated!");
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
}
