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
     * Floating Inventory List
     * 
     * Get the list of floating inventories from the database.
     * 
     * @queryParam search string Filter the floating inventories by name. No-example
     * @queryParam page int Go to specific page. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"cart":"201-1312","cart_item":"Test","item": "Test", "quantity": "12", "is_item_ingredient": "0", "is_modifier_item": "0"}],
     * "current_page":1,"total":1,"from":1,"to":1,"per_page":15,
     * "last_page":1,"path":"http:\/\/127.0.0.1:8000\/api\/floatingInventories","first_page_url":"http:\/\/127.0.0.1:8000\/api\/floatingInventories?page=1",
     * "last_page_url":"http:\/\/127.0.0.1:8000\/api\/floatingInventories?page=1","next_page_url":null,"prev_page_url":null}}
     */
    public function index(Request $request)
    {
        try {
            $floatingInventories = FloatingInventory::query();
            if ($request->search) {
                $floatingInventories = $floatingInventories->whereHas('cart', function ($query) use ($request) {
                    $query->where('reference_number', 'LIKE', '%' . $request->search . '%');
                })->orWhereHas('cartItem', function ($query) use ($request) {
                    $query->whereHas('item', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->search . '%');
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
