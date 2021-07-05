<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccountPayableRequest;
use App\Models\Supplier;
use App\Models\Vendor;
use App\Models\AccountPayable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class AccountPayableController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('account_payable.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AccountPayableRequest $request)
    {
        $validated = collect($request->validated())->merge([
            'partner_id' => Str::of($request->partner_id)->before('-'),
            'partner_type' => Str::of($request->partner_id)->after('-'),
            'due_date_at' => Carbon::createFromFormat('m/d/Y', $request->validated()['due_date_at']),
        ]);
        
        $accountPayable = new AccountPayable($validated->toArray());

        $accountPayable->save();
        
        return redirect()->route('accountPayables.show', $accountPayable->id)
            ->withStatus('The account payable was created.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AccountPayable  $accountPayable
     * @return \Illuminate\Http\Response
     */
    public function show(AccountPayable $accountPayable)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AccountPayable  $accountPayable
     * @return \Illuminate\Http\Response
     */
    public function edit(AccountPayable $accountPayable)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AccountPayable  $accountPayable
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AccountPayable $accountPayable)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AccountPayable  $accountPayable
     * @return \Illuminate\Http\Response
     */
    public function destroy(AccountPayable $accountPayable)
    {
        //
    }

    public function getPartners(Request $request)
    {
        $suppliers = Supplier::select('id', 'name')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')->get();

        $vendors = Vendor::select('id', 'name')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')->get();

        $partners = collect();

        foreach($suppliers as $supplier) {
            $partners->push([
                'id' => $supplier->id . '-' . class_basename($supplier),
                'text' => $supplier->name . ' (' . class_basename($supplier) . ')',
            ]);
        }

        foreach($vendors as $vendor) {
            $partners->push([
                'id' => $vendor->id . '-' . class_basename($vendor),
                'text' => $vendor->name . ' (' . class_basename($vendor) . ')',
            ]);
        }

        $partners = $partners->paginate(5);

        return response()->json([
            'results' => $partners->items(),
            'hasMorePages' => $partners->hasMorePages(),
        ]);
    }
}
