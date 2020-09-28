<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierProductRequest;
use App\Models\Supplier;
use App\Models\SupplierProduct;
use Illuminate\Http\Request;

class SupplierProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $supplierProducts = SupplierProduct::with('supplier')->get();
        return view('supplier_product.index', compact('supplierProducts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $suppliers = Supplier::all('id', 'name');
        return view('supplier_product.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SupplierProductRequest $request)
    {
        $supplierProduct = new SupplierProduct($request->validated());
        $supplier = Supplier::find($request->validated()['supplier_id']);

        $supplierProduct->supplier()->associate($supplier)->save();

        return redirect()->route('supplier_products.index')->withStatus('Supplier Product was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SupplierProduct  $supplierProduct
     * @return \Illuminate\Http\Response
     */
    public function show(SupplierProduct $supplierProduct)
    {
        return view('supplier_product.show', compact('supplierProduct'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SupplierProduct  $supplierProduct
     * @return \Illuminate\Http\Response
     */
    public function edit(SupplierProduct $supplierProduct)
    {
        $suppliers = Supplier::all('id', 'name');
        return view('supplier_product.edit', compact('supplierProduct', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SupplierProduct  $supplierProduct
     * @return \Illuminate\Http\Response
     */
    public function update(SupplierProductRequest $request, SupplierProduct $supplierProduct)
    {
        $supplierProduct->fill($request->validated())->save();

        return redirect()->route('supplier_products.index')->withStatus('Supplier Product was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SupplierProduct  $supplierProduct
     * @return \Illuminate\Http\Response
     */
    public function destroy(SupplierProduct $supplierProduct)
    {
        $supplierProduct->delete();

        return redirect()->route('supplier_products.index')->withStatus('Supplier Product was deleted!');
    }
}
