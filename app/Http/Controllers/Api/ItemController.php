<?php

namespace App\Http\Controllers\Api;

use App\Models\Item;
use App\Http\Controllers\Controller;
use App\Http\Resources\ItemResource;
use App\Models\ReceiptItem;
use Carbon\Carbon;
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

    public function show(Item $item)
    {
        $receiptItems = ReceiptItem::where('item_id', $item->id)
            ->whereHas('receipt', function ($query) {
                $query->where('is_first_receipt', true);
            })->where('receipt_date', '>=', Carbon::today()->subDays(7))
            ->where('receipt_date', '<=', Carbon::today())
            ->get();
        
        return response()->json([
            new ItemResource($item),
            'average_cost' => $receiptItems->avg('cost'),
            'gross_sales' => round($receiptItems->sum('total_amount'), 2)
        ]);
    }
}
