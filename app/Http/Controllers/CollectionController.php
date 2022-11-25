<?php

namespace App\Http\Controllers;

use App\Exports\CollectionOverviewExport;
use App\Exports\StatementOfAccountExport;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function index(Request $request)
    {
        $totalCustomers = Customer::whereHas('collections')->count();

        $totalReceivables = Collection::sum('balance');

        $collections = Collection::all();

        return view('collection.index', compact('totalCustomers', 'totalReceivables'));
    }

    public function transactions(Customer $customer, Request $request)
    {
        $collection = $customer->collection;

        return view('collection.transactions', compact('collection'));
    }

    public function histories(Collection $collection, CollectionTransaction $collectionTransaction, Request $request)
    {
        $histories = CollectionTransaction::where('reference_id', $collectionTransaction->id)->get();

        return view('collection.histories', compact('collection', 'collectionTransaction', 'histories'));
    }

    public function statementOfAccounts()
    {
        return view('collection.statement_of_accounts');
    }

    public function exportStatementOfAccount(Request $request)
    {
        return new StatementOfAccountExport($request);
    }

    public function collectionGroups(Customer $customer)
    {
        return view('collection.groups', compact('customer'));
    }

    public function exportCollection()
    {
        return new CollectionOverviewExport();
    }

    public function renderCollectionGroups(Request $request)
    {
        $customer = Customer::find($request->customerId);

        $collectionGroups = $customer->collectionGroups();

        $collectionGroups->select('id', 'name as text');

        if ($request->search) {
            $collectionGroups->where('name', 'LIKE', '%' . $request->search . '%');
        }
        
        $collectionGroups = $collectionGroups->paginate(5);

        return response()->json([
            'results' => $collectionGroups->items(),
            'hasMorePages' => $collectionGroups->hasMorePages()
        ]);
    }

	public function collectionPerformance(Request $request) {
		return view('collection.collection_performance');
	}
}
