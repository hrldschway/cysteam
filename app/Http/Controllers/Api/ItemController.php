<?php

namespace App\Http\Controllers\Api;

use App\Models\Item;
use App\Http\Resources\MedicineResourceCollection;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the items.
     *
     * @param  Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // return response()->json(new ItemResourceCollection(Item::searchItems($request->searchItem)->orderByDesc('created_at')->get()));
    }
}
