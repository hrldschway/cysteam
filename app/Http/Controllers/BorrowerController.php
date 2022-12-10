<?php

namespace App\Http\Controllers;

use App\Enums\WorkingStatus;
use App\Http\Requests\BorrowerRequest;
use App\Models\Borrower;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BorrowerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('borrower.index'); 
    }

    public function show(Borrower $borrower)
    {
        return view('borrower.show', compact('borrower'));
    }

    public function edit(Borrower $borrower)
    {
        $customers = Customer::all();

        $workingStatuses = WorkingStatus::getValues();

        return view('borrower.edit', compact('borrower','customers', 'workingStatuses'));
    }

    public function update(BorrowerRequest $request, Borrower $borrower)
    {
        $borrower->fill($request->validated());

        $borrower->date_of_birth = Carbon::createFromFormat('m/d/Y', $request->date_of_birth);
        
        $borrower->save();

        return redirect()->route('borrowers.show', compact('borrower'))->withStatus('Borrower was updated!');
    }

	public function borrowerApplications()
	{
		return view('borrower.borrower_application.borrower_application');
	}

	public function createCollateral(Borrower $borrower)
	{
		return view('borrower.collaterals.collateral_create', compact('borrower'));
	}
}
