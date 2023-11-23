<?php

namespace App\Http\Controllers;

use App\Enums\ItemType;
use App\Models\Trucking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TruckingItemController extends Controller
{
    public function items(Request $request, Trucking $trucking)
    {
        $truckingItems = $trucking->truckingItems->pluck('item_id');

        $query = DB::table('items')
            ->where('items.item_type', ItemType::GOODS)
            ->whereNotIn('items.id', $truckingItems)
            ->whereNull('items.deleted_at');

        $query->leftJoin('brands', 'items.brand_id', '=', 'brands.id')
            ->select('items.id')
            ->selectRaw('CONCAT(items.name, IFNULL(CONCAT(" (", brands.name, ")"), "")) as text');

        if ($request->search) {
            $query->where('items.name', 'LIKE', '%' . $request->search . '%');
        }

        $query = $query->orderBy('items.name')->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }
}
