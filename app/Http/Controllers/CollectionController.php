<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CollectionController extends Controller
{
    public function index(Request $request)
    {
        $totalCustomers = Customer::whereHas('collections')->count();

        $totalReceivables = Collection::sum('balance');

        return view('collection.index', compact('totalCustomers', 'totalReceivables'));
    }

    public function transactions(Customer $customer, Request $request)
    {
        $collection = $customer->collection;
        $collectionTransactions = $collection->collectionTransactions;
        
        return view('collection.transactions', compact('collection', 'collectionTransactions'));
    }

    public function histories(Collection $collection, CollectionTransaction $collectionTransaction, Request $request)
    {
        $histories = CollectionTransaction::where('reference_id', $collectionTransaction->id)->where('source_type', 'App\Models\Payment')->get();
        return view('collection.histories', compact('collection', 'collectionTransaction', 'histories'));
    }
}
