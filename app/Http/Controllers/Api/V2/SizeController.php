<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Size;
use Illuminate\Http\Request;

class SizeController extends Controller
{

  public function index(Request $request)
  {
    $query = Size::query();

    if ($request->filled('updated_since')) {
      $updatedSince = $request->input('updated_since');

      if (!strtotime($updatedSince)) {
        return response()->json([
          'message' => 'Invalid updated_since value.'
        ], 422);
      }

      $query->where('updated_at', '>=', $updatedSince);
    }

    $sizes = $query->orderBy('updated_at', 'asc')->paginate(100);

    return response()->json([
      'data' => $sizes->items(),
      'meta' => [
        'current_page' => $sizes->currentPage(),
        'last_page' => $sizes->lastPage(),
        'total' => $sizes->total(),
        'per_page' => $sizes->perPage()
      ]
    ]);
  }
}
