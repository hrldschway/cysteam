<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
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
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with('purchaseOrderItems')->get()->sortByDesc('id');

        return view('purchaseOrder.index', compact('purchaseOrders'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $suppliers = Supplier::all('id', 'name');

        if(!$suppliers->count()) {
            return redirect()->route('suppliers.index')->withStatus('Create a supplier first!');
        }

        return view('purchaseOrder.create', compact('suppliers'));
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

        $supplier = Supplier::find($request->validated()['supplier']);

        $purchaseOrder->supplier()->associate($supplier)->save();

        return redirect()->route('purchaseOrders.index')->withStatus('Purchase order was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->purchaseOrderItems;

        return view('purchaseOrder.show', compact('purchaseOrder'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(purchaseOrder $purchaseOrder)
    {
        $suppliers = Supplier::all('id', 'name');

        if(!$suppliers->count()) {
            return redirect()->route('suppliers.index')->withStatus('Create a supplier first!');
        }

        return view('purchaseOrder.edit', compact('suppliers', 'purchaseOrder'));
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

        $supplier = Supplier::find($request->validated()['supplier']);

        $purchaseOrder->supplier()->associate($supplier)->save();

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
