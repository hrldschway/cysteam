<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
  public function index(Request $request)
  {
    $query = Category::query();

    if ($request->filled('updated_since')) {
      $updatedSince = $request->input('updated_since');

      if (!strtotime($updatedSince)) {
        return response()->json([
          'message' => 'Invalid updated_since value.'
        ], 422);
      }

      $query->where('updated_at', '>=', $updatedSince);
    }

    $categories = $query->orderBy('updated_at', 'asc')->paginate(100);

    return response()->json([
      'data' => $categories->items(),
      'meta' => [
        'current_page' => $categories->currentPage(),
        'last_page' => $categories->lastPage(),
        'total' => $categories->total(),
        'per_page' => $categories->perPage()
      ]
    ]);
  }
}
