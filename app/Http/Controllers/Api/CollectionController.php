<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CollectionCollection;
use App\Models\Collection;
use Illuminate\Http\Request;

/**
 * @group Collections
 * 
 * API routes to manage the collections.
 */
class CollectionController extends Controller
{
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
    public function index(Request $request)
    {
        try {
            $collections = Collection::query();
            if ($request->search) {
                $collections = $collections->whereHas('customer', function ($query) use ($request) {
                    $query->where('personnel_name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('company', 'LIKE', '%' . $request->search . '%');
                });
            }
            switch ($request->filter) {
                case 'unpaid':
                    $collections = $collections->where('balance', '>', 0);
                    break;
                case 'paid':
                    $collections = $collections->where('balance', 0);
                    break;
            }
            switch ($request->sortBy) {
                case 'highest':
                    $collections = $collections->orderByDesc('balance');
                    break;
                case 'lowest':
                    $collections = $collections->orderBy('balance');
                    break;
                default:
                    $collections = $collections->orderByDesc('balance');
                    break;
            }
            $collections = $collections->paginate();

            return response()->json(['results' => new CollectionCollection($collections)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }
}
