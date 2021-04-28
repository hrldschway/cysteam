<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierDiscountRequest;
use App\Models\Supplier;
use App\Models\SupplierDiscount;
use Illuminate\Http\Request;

class SupplierDiscountController extends Controller
{
   /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Supplier $supplier, SupplierDiscount $supplierDiscount)
    {
        $supplierDiscounts = SupplierDiscount::latest()->paginate(15);

        return view('supplier_discount.index', compact('supplier', 'supplierDiscounts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Supplier $supplier, SupplierDiscount $supplierDiscount)
    {

        return view('supplier_discount.create', compact('supplier', 'supplierDiscount'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SupplierDiscountRequest $request, Supplier $supplier)
    {
        $supplierDiscount = new SupplierDiscount($request->validated());

        $supplierDiscount->save();

        return redirect()->route('supplierDiscounts.index', compact('supplier'))->withStatus('Supplier Discount was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Supplier $supplier, SupplierDiscount $supplierDiscount)
    {
        return view('supplier_discount.show', compact('supplierDiscount', 'supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Supplier $supplier, SupplierDiscount $supplierDiscount)
    {
        return view('supplier_discount.edit', compact('supplierDiscount', 'supplier'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(SupplierDiscountRequest $request, Supplier $supplier, SupplierDiscount $supplierDiscount)
    {    
        $supplierDiscount->fill($request->validated())->save();

        return redirect()->route('supplierDiscounts.show', compact('supplier', 'supplierDiscount'))->withStatus('Supplier Discount was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Supplier $supplier, SupplierDiscount $supplierDiscount)
    {
        $supplierDiscount->delete();

        return redirect()->route('supplierDiscounts.index', compact('supplier'))->withStatus('Supplier Discount was deleted!');
    }
}
