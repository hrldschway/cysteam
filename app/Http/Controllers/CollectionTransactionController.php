<?php

namespace App\Http\Controllers;

use App\Exports\CollectionExport;
use App\Models\CollectionTransaction;
use App\Models\Collection;
use App\Models\Customer;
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
    public function export(Customer $customer) {
        return new CollectionExport($customer);
    }
}

