<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\v2\ItemResource;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
  public function index(Request $request)
  {
    $query = Item::query();

    if ($request->filled('updated_since')) {
      $updatedSince = $request->input('updated_since');

      if (!strtotime($updatedSince)) {
        return response()->json([
          'message' => 'Invalid updated_since value.'
        ], 422);
      }

      $query->where('updated_at', '>=', $updatedSince);
    }

    $items = $query->orderBy('updated_at', 'asc')->paginate(100);

    return response()->json([
      'data' => ItemResource::collection($items),
      'meta' => [
        'current_page' => $items->currentPage(),
        'last_page' => $items->lastPage(),
        'total' => $items->total(),
        'per_page' => $items->perPage()
      ]
    ]);
  }
}
