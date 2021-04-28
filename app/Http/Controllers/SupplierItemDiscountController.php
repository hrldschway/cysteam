<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierItemDiscountRequest;
use App\Models\Supplier;
use App\Models\SupplierItem;
use App\Models\SupplierItemDiscount;
use Illuminate\Http\Request;

class SupplierItemDiscountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Supplier $supplier, SupplierItem $supplierItem, SupplierItemDiscount $supplierItemDiscount)
    {
        $supplierItemDiscounts = SupplierItemDiscount::latest()->paginate(15);

        return view('supplier_item_discount.index', compact('supplier', 'supplierItem', 'supplierItemDiscounts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Supplier $supplier, SupplierItem $supplierItem, SupplierItemDiscount $supplierItemDiscount)
    {
        return view('supplier_item_discount.create', compact('supplier', 'supplierItem', 'supplierItemDiscount'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SupplierItemDiscountRequest $request, Supplier $supplier, SupplierItem $supplierItem)
    {
        $supplierItemDiscount = new SupplierItemDiscount($request->validated());

        $supplierItemDiscount->save();

        return redirect()->route('supplierItemDiscounts.index', compact('supplier', 'supplierItem'))->withStatus('Supplier Item Discount was created! ');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SupplierItemDiscount  $supplierItemDiscount
     * @return \Illuminate\Http\Response
     */
    public function show(Supplier $supplier, SupplierItem $supplierItem, SupplierItemDiscount $supplierItemDiscount)
    {
        return view('supplier_item_discount.show', compact('supplier', 'supplierItem', 'supplierItemDiscount'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SupplierItemDiscount  $supplierItemDiscount
     * @return \Illuminate\Http\Response
     */
    public function edit(Supplier $supplier, SupplierItem $supplierItem, SupplierItemDiscount $supplierItemDiscount)
    {
        return view('supplier_item_discount.edit', compact('supplier', 'supplierItem', 'supplierItemDiscount'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SupplierItemDiscount  $supplierItemDiscount
     * @return \Illuminate\Http\Response
     */
    public function update(SupplierItemDiscountRequest $request, Supplier $supplier, SupplierItem $supplierItem, SupplierItemDiscount $supplierItemDiscount)
    {
        $supplierItemDiscount->fill($request->validated())->save();

        return redirect()->route('supplierItemDiscounts.show', compact('supplier', 'supplierItem', 'supplierItemDiscount'))->withStatus('Supplier Discount was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SupplierItemDiscount  $supplierItemDiscount
     * @return \Illuminate\Http\Response
     */
    public function destroy(Supplier $supplier, SupplierItem $supplierItem, SupplierItemDiscount $supplierItemDiscount)
    {
        $supplierItemDiscount->delete();

        return redirect()->route('supplierItemDiscounts.index', compact('supplier', 'supplierItem', 'supplierItemDiscount'))->withStatus('Supplier Discount was deleted!');
    }
}
