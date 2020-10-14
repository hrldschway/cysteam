<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $suppliers = Supplier::where('name', 'LIKE', '%' . $request->get('searchSupplier') . '%')
                    ->orWhere('email', 'LIKE', '%' . $request->get('searchSupplier') . '%')
                    ->orWhere('address', 'LIKE', '%' . $request->get('searchSupplier') . '%')
                    ->orWhere('contacts', 'LIKE', '%' . $request->get('searchSupplier') . '%')->paginate(15);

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
        $supplier = new Supplier($request->validated());
        $supplier->save();

        return redirect()->route('suppliers.index')->withStatus('Supplier was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function show(Supplier $supplier)
    {
        $supplier->supplierItems;

        return view('supplier.show', compact('supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function edit(Supplier $supplier)
    {
        $modes = array_values(ModeOfPayment::asArray());
        return view('supplier.edit', compact('supplier', 'modes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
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
}
