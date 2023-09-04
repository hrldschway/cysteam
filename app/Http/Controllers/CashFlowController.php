<?php

namespace App\Http\Controllers;

use App\Models\CashflowTemplate;
use Illuminate\Http\Request;

class CashFlowController extends Controller
{
    public function index()
    {
        return view('accounting.cash_flow');
    }

    public function cashflowTemplates(Request $request)
    {
        $query = CashflowTemplate::query();

		$query->select('id')->selectRaw('description as text');

		if ($request->search) {
			$query->where('description', 'LIKE', '%' . $request->search . '%');
		}
        
		$perPage = 5;
        $query = $query->paginate($perPage);
        $currentPage = $query->currentPage();
        $items = ($currentPage === 1) ? 
        collect($query->items())->prepend(['id' => 'Default', 'text' => 'Default', 'selected' => true])
        : collect($query->items());

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }
}
