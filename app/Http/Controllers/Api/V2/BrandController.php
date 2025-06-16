<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
  public function index(Request $request)
  {
    $query = Brand::query();

    if ($request->filled('updated_since')) {
      $updatedSince = $request->input('updated_since');

      if (!strtotime($updatedSince)) {
        return response()->json([
          'message' => 'Invalid updated_since value.'
        ], 422);
      }

      $query->where('updated_at', '>=', $updatedSince);
    }

    $brands = $query->orderBy('updated_at', 'asc')->paginate(100);

    return response()->json([
      'data' => $brands->items(),
      'meta' => [
        'current_page' => $brands->currentPage(),
        'last_page' => $brands->lastPage(),
        'total' => $brands->total(),
        'per_page' => $brands->perPage()
      ]
    ]);
  }
}
