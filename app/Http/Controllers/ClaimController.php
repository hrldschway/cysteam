<?php

namespace App\Http\Controllers;

use App\Enums\WalletTransactionType;
use App\Http\Requests\ClaimRequest;
use App\Models\Claim;
use App\Models\ClaimType;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Supplier;
use App\Traits\WalletTrait;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    use WalletTrait;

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
    public function store(ClaimRequest $request)
    {
        $partner = explode('-', $request->partner_id);
        $partnerId = $partner[0];
        $partnerType = $partner[1];

        $claim = new Claim($request->validated());
        $claim->partner_id = $partnerId;
        $claim->partner_type = $partnerType;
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
        return view('claim.show', compact('claim'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Claim  $claim
     * @return \Illuminate\Http\Response
     */
    public function edit(Claim $claim)
    {
        $claimTypes = ClaimType::all('id', 'title');

        return view('claim.edit', compact('claim', 'claimTypes'));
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
        $partner = explode('-', $request->partner_id);
        $partnerId = $partner[0];

        $claim->fill($request->validated());
        $claim->partner_id = $partnerId;

        if (array_key_exists(1, $partner)) {
          $partnerType = $partner[1];

          $claim->partner_type = $partnerType;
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

        return redirect()->route('claims.index')->withStatus('Claim was deleted!');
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
            $extension = $customer->extension_name ?  ' - ' . $customer->extension_name : '';

            $partners->push([
                'id' => $customer->id . '-' . get_class($customer),
                'partner_id' => $customer->id,
                'partner_type' => get_class($customer),
                'text' => $customer->company . $extension . ' (' . class_basename($customer) . ')',
                'extension_name' => $customer->extension_name,
            ]);
        }

        $employees = Employee::select('id', 'first_name', 'middle_name', 'last_name')
        ->where(function ($query) use ($request) {
            $query->where('first_name', 'LIKE', '%' . $request->search . '%')
            ->orWhere('middle_name', 'LIKE', '%' . $request->search . '%')
            ->orWhere('last_name', 'LIKE', '%' . $request->search . '%');
        })->orderBy('first_name')->get();

        foreach($employees as $employee) {
            $partners->push([
                'id' => $employee->id . '-' . get_class($employee),
                'partner_id' => $employee->id,
                'partner_type' => get_class($employee),
                'text' => $employee->full_name . ' (' . class_basename($employee) . ')',
                'tin' => '',
                'withholding_tax' => '',
                'vat_type' => '',
            ]);
        }

        $partners = $partners->paginate(10000);

        return response()->json([
            'results' => $partners->items(),
            'hasMorePages' => $partners->hasMorePages(),
        ]);
    }

    public function submit(Claim $claim)
    {
        $this->transaction($claim, $claim->partner, WalletTransactionType::FUND(), $claim->amount);

        $claim->is_submitted = true;
        $claim->save();

        return redirect()->route('claims.show', $claim->id)->withStatus('Claim was submitted!');
    }

    public function claimTypes(Request $request)
    {
        $claimTypes = ClaimType::query();

        $claimTypes->select('id')
            ->selectRaw('title as text');

        if ($request->search) {
            $claimTypes->where('title', 'LIKE', '%' . $request->search . '%');
        }
        
        $claimTypes = $claimTypes->paginate(5);

        return response()->json([
            'results' => $claimTypes->items(),
            'hasMorePages' => $claimTypes->hasMorePages()
        ]);
    }
}
