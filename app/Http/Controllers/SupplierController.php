<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;

class SupplierController extends Controller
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
        $this->authorize('viewAny', Supplier::class);

        $suppliers = Supplier::suppliers($request->get('searchSupplier'))->paginate(15);

        $suppliers->appends(['searchSupplier' => $request->get('searchSupplier')]);

        return view('supplier.index', compact('suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', Supplier::class);

        $modes = array_values(ModeOfPayment::asArray());

        return view('supplier.create', compact('modes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SupplierRequest $request)
    {
        $this->authorize('create', Supplier::class);

        $supplier = new Supplier($request->validated());

        $supplier->save();

        return redirect()->route('suppliers.index')->withStatus('Supplier was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Supplier $supplier)
    {
        $this->authorize('view', $supplier);

        $supplierItems = $supplier->supplierItems($request->get('searchSupplierItem'))->paginate(15);

        $supplierItems->appends(['searchSupplierItem' => $request->get('searchSupplierItem')]);

        return view('supplier.show', compact('supplier', 'supplierItems'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function edit(Supplier $supplier)
    {
        $this->authorize('update', $supplier);

        $modes = ModeOfPayment::getValues();

        return view('supplier.edit', compact('supplier', 'modes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\SupplierRequest  $request
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function update(SupplierRequest $request, Supplier $supplier)
    {
        $this->authorize('update', $supplier);

        $supplier->fill($request->validated())->save();

        return redirect()->route('suppliers.show', compact('supplier'))->withStatus('Supplier was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function destroy(Supplier $supplier)
    {
        $this->authorize('forceDelete', $supplier);

        $supplier->delete();

        return redirect()->route('suppliers.index')->withStatus('Supplier was deleted!');
    }

    /**
     * Show the form for attaching purchase order.
     *
     * @param  \App\Models\Request  $request
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function attachPurchaseOrderForm(Request $request, Supplier $supplier)
    {
        $this->authorize('update', $supplier);

        $purchaseOrders = PurchaseOrder::all('id', 'name');

        return view('supplier.purchase_order', compact('supplier', 'purchaseOrders'));
    }

    /**
     * Store the attached purchase order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function attachPurchaseOrderStore(Request $request, Supplier $supplier)
    {
        $this->authorize('update', $supplier);

        $this->attach($request, $supplier, 'PurchaseOrder', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'suppliers.show' : 'suppliers.attachPurchaseOrderForm'), compact('supplier'))->withStatus('Purchase order was attached to the supplier!');
    }

    /**
     * Detach the waybill to the inventory.
     *
     * @param  \App\Models\Supplier  $supplier
     * @param  \App\Models\PurchaseOrder  $purchaseOrder
     * @return \Illuminate\Http\Response
     */
    public function detachPurchaseOrder(Supplier $supplier, PurchaseOrder $purchaseOrder)
    {
        $this->authorize('update', $supplier);

        $this->detach($supplier, $purchaseOrder);

        return redirect()->route('suppliers.show', compact('supplier'))->withStatus('Purchase order was detached to the supplier!');
    }

}
