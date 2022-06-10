<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotServedItemCollection;
use App\Models\NotServedItem;
use Illuminate\Http\Request;

/**
 * @group Not Served Items
 * 
 * API routes to manage the not served items.
 */
class NotServedItemController extends Controller
{
    /**
     * Not Served Item List
     * 
     * Check if can get the list of Not Served Item along with the additional information about the list and return a 200 OK response.
     * 
     * Otherwise, the request will fail if you are unauthenticated and return a 401 Unauthenticated response.
     * 
     * @queryParam search string Filter the items by name. No-example
     * @queryParam page int Go to specific page. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"item":"keratin","not_served_at":"2022-06-10","user": "Ailah"}],"current_page":1,"total":1,"from":1,"to":1,"per_page":15,
     * "last_page":1,"path":"http:\/\/127.0.0.1:8000\/api\/not-served-items","first_page_url":"http:\/\/127.0.0.1:8000\/api\/not-served-items?page=1",
     * "last_page_url":"http:\/\/127.0.0.1:8000\/api\/not-served-items?page=1","next_page_url":null,"prev_page_url":null}}
     */

    public function index(Request $request)
    {
        try {
            $notServedItems = NotServedItem::query();
            if ($request->search) {
                $notServedItems = $notServedItems->whereHas('item', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%');
                });
            }
            $notServedItems = $notServedItems->paginate();

            return response()->json(['results' => new NotServedItemCollection($notServedItems)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }
}
