<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CollectionCollection;
use App\Models\Collection;
use App\Models\Salesperson;
use App\Traits\AccountReceivableTrait;
use Illuminate\Http\Request;

/**
 * @group Collections
 * 
 * API routes to manage the collections.
 */
class CollectionController extends Controller
{
    use AccountReceivableTrait;

    /**
     * Collection List
     * 
     * Get the list of collections from the database.
     * 
     * @queryParam search string Filter the collections by name. No-example
     * @queryParam filter string Filter the collection by paid or unpaid. No-example
     * @queryParam page int Go to specific page. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"customer":"Test","balance":"1000","last_payment": "100", "last_payment_at": "2021-11-13 14:02:37"}],"current_page":1,"total":1,"from":1,"to":1,"per_page":15,
     * "last_page":1,"path":"http:\/\/127.0.0.1:8000\/api\/collections","first_page_url":"http:\/\/127.0.0.1:8000\/api\/collections?page=1",
     * "last_page_url":"http:\/\/127.0.0.1:8000\/api\/collections?page=1","next_page_url":null,"prev_page_url":null}}
     */
    public function index(string $salesPerson, Request $request)
    {
        try {
            if (Salesperson::where('id', $salesPerson)->exists()) {
                $accountReceivables = $this->accountReceivables(
                    $salesPerson,
                    null,
                    null,
                    null,
                    $request->search,
                    $request->perPage,
                    $request->page
                );
                return response()->json($accountReceivables->items());
            } else {
                $accountReceivables = $this->accountReceivablesOverview($request->search, 15);
                return response()->json($accountReceivables->items());
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }
}
