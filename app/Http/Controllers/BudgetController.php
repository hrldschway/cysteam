<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;

class BudgetController extends Controller
{
	public function index()
	{
		return view('accounting.budgets.index');
	}


    public function create()
	{
		return view('accounting.budgets.create');
	}

	public function store(Request $request)
	{
		$validatedData = $request->validate([
			'start_date' => 'required|date',
			'end_date' => 'required|date',
			'metric' => 'required|string',
			'target_amount' => 'required|numeric',
		]);

		Budget::create($validatedData);

		// Todo: use route name
		return redirect('/accounting/budgets');
	}

}
