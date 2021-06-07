<?php

namespace App\Http\Controllers;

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
}
