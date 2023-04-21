<?php

namespace App\Http\Controllers;

use App\Exports\SalespersonReceivablesExport;
use App\Models\Salesperson;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Traits\SalespersonAnalysisTrait;

class SalespersonController extends Controller
{
	use SalespersonAnalysisTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
		$last4MonthsSales = $this->getLast4MonthsSales();
		$salesPerSalespersonLast4Months = $this->getSalesPerSalespersonLast4Months();

        return view('salesperson.index', compact('last4MonthsSales', 'salesPerSalespersonLast4Months'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Salesperson $salesperson)
    {
        return view('salesperson.show', compact('salesperson'));
    }

    public function dashboard(Salesperson $salesperson)
    {
        return view('salesperson.details.dashboard', compact('salesperson'));
    }

    public function customers(Salesperson $salesperson)
    {
        return view('salesperson.details.customers', compact('salesperson'));
    }

    public function sales(Salesperson $salesperson)
    {
        return view('salesperson.details.sales', compact('salesperson'));
    }

    public function receivables(Salesperson $salesperson)
    {
        return view('salesperson.details.receivables', compact('salesperson'));
    }

    public function collections(Salesperson $salesperson)
    {
        return view('salesperson.details.collections', compact('salesperson'));
    }

    public function performance(Salesperson $salesperson)
    {
        return view('salesperson.details.performance', compact('salesperson'));
    }

    public function salespersonReceivablesExport(Request $request, Salesperson $salesperson)
    {
        return new SalespersonReceivablesExport($request, $salesperson);
    }

    public function itemsSalesComparison(Salesperson $salesperson)
    {
        return view('salesperson.analysis.items-sales-comparison', compact('salesperson'));
    }

    public function customersSalesComparison(Salesperson $salesperson)
    {
        return view('salesperson.analysis.customers-sales-comparison', compact('salesperson'));
    }

    public function suppliers(Request $request)
	{
        $suppliers = Supplier::where('is_principal', true);

		$suppliers->select('id')->selectRaw('name as text');

		if ($request->search) {
			$suppliers->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$suppliers = $suppliers->paginate(5);

        $items = $suppliers->items();
        if ($request->page == 1) {
            $items = collect($suppliers->items())->prepend(['id' => 'All', 'text' => 'All Suppliers', 'selected' => true]);
        }

        return response()->json([
            'results' => $items,
            'hasMorePages' => $suppliers->hasMorePages(),
        ]);
	}
}
