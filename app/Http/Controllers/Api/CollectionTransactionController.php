<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CollectionTransactionCollection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use Illuminate\Http\Request;

class CollectionTransactionController extends Controller
{
    public function index(Request $request)
    {
        try {
            $customer = Customer::find($request->customer);
            if ($customer) {
                $collection = $customer->collection;
                if ($collection) {
                    $collectionTransactions = $collection->collectionTransactions();
                    if ($request->search) {
                        $collectionTransactions = $collectionTransactions->where('');
                    }
                    if ($request->sort == 'asc') {
                        $collectionTransactions = $collectionTransactions->orderBy('created_at', 'asc');
                    } else {
                        $collectionTransactions = $collectionTransactions->orderBy('created_at', 'desc');
                    }
                    $collectionTransactions = $collectionTransactions->paginate();
                    return response()->json(new CollectionTransactionCollection($collectionTransactions));
                } else {
                    return response()->json(['message' => 'No collection found.'], 404);
                }
            } else {
                return response()->json(['message' => 'Customer doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th,
            ]);
        }
    }
}
