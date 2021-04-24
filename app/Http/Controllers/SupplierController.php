<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Enums\PaymentTerms;
use App\Exports\SuppliersExport;
use App\Http\Requests\SupplierDiscountRequest;
use App\Imports\SuppliersImport;
use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\SupplierDiscount;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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
        $suppliers = Supplier::suppliers($request->get('searchSupplier'))->paginate(15);

        $suppliers->appends(['searchSupplier' => $request->get('searchSupplier')]);

        $totalSuppliers = Supplier::all()->count();
        
        return view('supplier.index', compact('suppliers', 'totalSuppliers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $modes = ModeOfPayment::getValues();

        $paymentTerms = PaymentTerms::getValues();

        return view('supplier.create', compact('modes', 'paymentTerms'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SupplierRequest $request)
    {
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
        $modes = ModeOfPayment::getValues();

        $paymentTerms = PaymentTerms::getValues();

        return view('supplier.edit', compact('supplier', 'modes', 'paymentTerms'));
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
        $this->detach($supplier, $purchaseOrder);

        return redirect()->route('suppliers.show', compact('supplier'))->withStatus('Purchase order was detached to the supplier!');
    }

    /**
     * Export to excel file the list of customers from the database.
     *
     * @return void
     */
    public function export() {
        return new SuppliersExport();
    }

    /**
     * Show the form for importing items.
     *
     * @return void
     */
    public function importForm() {
        return view('supplier.import');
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

        (new SuppliersImport)->import($request->file('file'));

        return redirect()->route('suppliers.index')->withStatus('Suppliers was imported!');
    }

    //SUPPLIER DISCOUNT

/**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function supplierDiscountIndex(Supplier $supplier, SupplierDiscount $supplierDiscount)
    {
        $supplierDiscounts = SupplierDiscount::latest()->paginate(15);
        // $supplierDiscounts = $supplier->supplierDiscounts()->paginate(15);

        return view('supplier.supplier_discount_index', compact('supplierDiscounts', 'supplier'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function supplierDiscountCreate(Supplier $supplier)
    {

        return view('supplier.supplier_discount_create', compact('supplier'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function supplierDiscountStore(SupplierDiscountRequest $request, Supplier $supplier)
    {
        $supplierDiscount = new SupplierDiscount($request->validated());

        $supplierDiscount->save();

        return redirect()->route('suppliers.supplierDiscountIndex', compact('supplier'))->withStatus('Supplier Discount was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function supplierDiscountShow(Supplier $supplier, SupplierDiscount $supplierDiscount)
    {
        return view('supplier.supplier_discount_show', compact('supplierDiscount', 'supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function supplierDiscountEdit(Supplier $supplier, SupplierDiscount $supplierDiscount)
    {
        return view('supplier.supplier_discount_edit', compact('supplierDiscount', 'supplier'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function supplierDiscountUpdate(SupplierDiscountRequest $request, Supplier $supplier, SupplierDiscount $supplierDiscount)
    {    
        $supplierDiscount->fill($request->validated())->save();

        return redirect()->route('suppliers.supplierDiscountShow', compact('supplier', 'supplierDiscount'))->withStatus('Supplier Discount was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function supplierDiscountDestroy(Supplier $supplier, SupplierDiscount $supplierDiscount)
    {
        $supplierDiscount->delete();

        return redirect()->route('suppliers.supplierDiscountIndex', compact('supplier'))->withStatus('Supplier Discount was deleted!');
    }
}
