<?php

namespace App\Http\Controllers;

use App\Exports\CollectionExport;
use App\Models\CollectionTransaction;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CollectionTransactionController extends Controller
{
    public function payments(Collection $collection, CollectionTransaction $collectionTransaction)
    {
        return view('collection.payment', compact('collection', 'collectionTransaction'));
    }

    /** 
     * Export to excel file the list of customers from the database.
     *
     * @return void
     */
    public function export(Collection $collection, $type = 'All') {
        return new CollectionExport($collection, $type);
    }
}

