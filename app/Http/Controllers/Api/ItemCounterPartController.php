<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemCounterpartCollection;
use App\Models\Item;
use Illuminate\Http\Request;

/**
 * @group Counterparts
 * 
 * The APIs for creating, updating and removing item counterparts.
 */
class ItemCounterPartController extends Controller
{
     /**
     * Item Counterpart Items
     * 
     * Get the counterpart items of specified counterpart.
     * If Item exists, it will fetch the counterpart items and return a 200 OK response.
     * If not, return a 404 Not Found response.
     * 
     * @urlParam counterpart int required Item ID No-example
     * 
     * @queryParam search string optional Filter the counter items of counterpart by item name. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"data":[{"id":8,"item":{"id":15,"name":"Crema de Fruta"},"quantity":"13.000",
     * "price":"150.00"},{"id":9,"item":null,"quantity":"1.000","price":"50.00"}],"current_page":1,"total":2,
     * "from":1,"to":2,"per_page":15,"last_page":1,"path":"http:\/\/127.0.0.1:8000\/api\/counterparts\/8\/counterpart-items",
     * "first_page_url":"http:\/\/127.0.0.1:8000\/api\/counterparts\/8\/counterpart-items?page=1","last_page_url":
     * "http:\/\/127.0.0.1:8000\/api\/counterparts\/8\/counterpart-items?page=1","next_page_url":null,"prev_page_url":null}
     */
    public function index(Request $request)
    {
        try {
            $item = Item::find($request->item);
            if ($item) {
                $itemCounterparts = $item->itemCounterparts();
                if ($request->search) {
                    $itemCounterparts = $itemCounterparts->whereHas('item', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->search . '%');
                    });
                }
                $itemCounterparts = $itemCounterparts->paginate();
                return response()->json(new ItemCounterpartCollection($itemCounterparts));
            }
            return response()->json(['message' => 'The item counterpart doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }
}
