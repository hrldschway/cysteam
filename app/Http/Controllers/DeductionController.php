<?php

namespace App\Http\Controllers;

use App\Enums\DeductionType as EnumDeductionType;
use App\Http\Requests\DeductionRequest;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Deduction;
use App\Models\DeductionType;
use Illuminate\Http\Request;

class DeductionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('deduction.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $customers = Customer::all();
        $deductionTypes = EnumDeductionType::getValues();

        return view('deduction.create', compact('customers', 'deductionTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DeductionRequest $request)
    {
        $deduction = new Deduction($request->validated());
        $deduction->save();

        return redirect()->route('deductions.show', $deduction->customer->id)->withStatus('Deduction was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Deduction  $deduction
     * @return \Illuminate\Http\Response
     */
    public function show(Customer $customer)
    {
        $deductions = $customer->deductions()->paginate();

        return view('deduction.show', compact('customer', 'deductions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Deduction  $deduction
     * @return \Illuminate\Http\Response
     */
    public function edit(Customer $customer, Deduction $deduction)
    {
        $customers = Customer::all();
        $deductionTypes = EnumDeductionType::getValues();

        return view('deduction.edit', compact('customer', 'deduction', 'customers', 'deductionTypes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Deduction  $deduction
     * @return \Illuminate\Http\Response
     */
    public function update(DeductionRequest $request, Deduction $deduction, Customer $customer)
    {
        $deduction->fill($request->validated())->save();

        return redirect()->route('deductions.show', $customer->id)->withStatus('Deduction was deleted!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Deduction  $deduction
     * @return \Illuminate\Http\Response
     */
    public function destroy(Deduction $deduction, Customer $customer)
    {
        $deduction->delete();

        return redirect()->route('deductions.index')->withStatus('Deduction was deleted!');
    }

    public function customers(Request $request)
    {
        $customers = Customer::query();

        $customers->select('id')
        ->selectRaw("CONCAT(
            IFNULL(company, ''),
            IF(personnel_name IS NULL, '',
            CONCAT(' (', personnel_name , ')')))
            as text");

        if ($request->search) {
            $customers->where('company', 'LIKE', '%' . $request->search . '%')
                ->orWhere('personnel_name', 'LIKE', '%' . $request->search . '%');
        }
        
        $customers = $customers->paginate(5);

        return response()->json([
            'results' => $customers->items(),
            'hasMorePages' => $customers->hasMorePages()
        ]);
    }

    public function deductionTypes(
        Collection $collection, 
        CollectionTransaction $collectionTransaction
    ) {
        
        return view('deduction.deduction_types', 
            compact('collection', 'collectionTransaction'));
    }

    public function selectDeductionTypes(Request $request)
	{
        $deductionTypes = DeductionType::query();

		$deductionTypes->select('id')->selectRaw('title as text');

		if ($request->search) {
			$deductionTypes->where('title', 'LIKE', '%' . $request->search . '%');
		}

		$deductionTypes = $deductionTypes->paginate(5);

        $items = $deductionTypes->items();

        return response()->json([
            'results' => $items,
            'hasMorePages' => $deductionTypes->hasMorePages(),
        ]);
	}
}
