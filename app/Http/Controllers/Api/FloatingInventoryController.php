<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FloatingInventoryCollection;
use App\Models\FloatingInventory;
use Illuminate\Http\Request;

/**
 * @group Floating Inventories
 * 
 * API routes to manage the floating inventories.
 */
class FloatingInventoryController extends Controller
{
    /**
     * Collection List
     * 
     * Get the list of collections from the database.
     * 
     * @queryParam search string Filter the collections by name. No-example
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
            $floatingInventories = FloatingInventory::query();
            if ($request->search) {
                $floatingInventories = $floatingInventories->whereHas('cart', function ($query) {
                    $query->where('reference_number', 'LIKE', '%' . $this->search . '%');
                })->orWhereHas('cartItem', function ($query) {
                    $query->whereHas('item', function ($query) {
                        $query->where('name', 'LIKE', '%' . $this->search . '%');
                    });
                });
            }
            $floatingInventories = $floatingInventories->paginate();

            return response()->json(['results' => new FloatingInventoryCollection($floatingInventories)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }
}
