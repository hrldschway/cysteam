<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClaimRequest;
use App\Models\Claim;
use App\Models\ClaimType;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('claim.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $claimTypes = ClaimType::all('id', 'title');
    
        return view('claim.create', compact('claimTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ClaimRequest $request, Customer $customer, Supplier $supplier)
    {
        $claim = new Claim($request->validated());

        $claim->save();

        return redirect()->route('claims.show', $claim->id)->withStatus('Claim was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Claim  $claim
     * @return \Illuminate\Http\Response
     */
    public function show(Claim $claim)
    {
        $claimTypes = ClaimType::all('id', 'title');

        return view('barangay.show', compact('claim', 'claimTypes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Claim  $claim
     * @return \Illuminate\Http\Response
     */
    public function edit(Claim $claim, Customer $customer, Supplier $supplier)
    {
        $claimTypes = ClaimType::all('id', 'title');

        return view('claim.create', compact('claim', 'customer', 'supplier', 'claimTypes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Claim  $claim
     * @return \Illuminate\Http\Response
     */
    public function update(ClaimRequest $request, Claim $claim)
    {
        $claim->fill($request->validated());

        $claim->partner_id = $request->partner_id;

        if ($request->partner_type == 'Customer') {
            $claim->partner_type = Customer::class;
        } elseif ($request->partner_type == 'Supplier') {
            $claim->partner_type = Supplier::class;
        }
        $claim->save();

        return redirect()->route('claims.show', $claim->id)->withStatus('Claim was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Claim  $claim
     * @return \Illuminate\Http\Response
     */
    public function destroy(Claim $claim)
    {
        $claim->delete();

        return redirect()->route('claims.index')->withStatus('Claims was deleted!');
    }

    public function getPartners(Request $request)
    {
        $suppliers = Supplier::select('id', 'name')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')->get();

        $partners = collect();

        foreach($suppliers as $supplier) {
            $partners->push([
                'id' => $supplier->id . '-' . get_class($supplier),
				'partner_id' => $supplier->id,
				'partner_type' => get_class($supplier),
                'text' => $supplier->name . ' (' . class_basename($supplier) . ')',
				'tin' => $supplier->tin,
				'withholding_tax' => $supplier->withholding_tax,
				'vat_type' => $supplier->vat_type,
            ]);
        }

        $customers = Customer::select('id', 'company', 'extension_name')
            ->where('company', 'LIKE', '%' . $request->search . '%')
            ->orWhere('extension_name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('company')->get();

        foreach($customers as $customer) {
            $partners->push([
                'id' => $customer->id . '-' . get_class($customer),
                'partner_id' => $customer->id,
                'partner_type' => get_class($customer),
                'text' => $customer->company . ' (' . class_basename($customer) . ')',
                'extension_name' => $customer->extension_name, 
            ]);
        }

        $partners = $partners->paginate(10000);

        return response()->json([
            'results' => $partners->items(),
            'hasMorePages' => $partners->hasMorePages(),
        ]);
    }

}
