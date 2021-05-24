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

        $dueCount = 0; // Todo: Setup cronjob that will handle this
        
        return view('collection.index', compact('dueCount', 'totalCustomers', 'totalReceivables'));
    }

    public function transactions(Collection $collection, Request $request)
    {
        $collectionTransactions = $collection->collectionTransactions;
        
        return view('collection.transactions', compact('collection', 'collectionTransactions'));
    }

    public function histories(Collection $collection, CollectionTransaction $collectionTransaction, Request $request)
    {
        return view('collection.histories', compact('collection', 'collectionTransaction'));
    }
}
