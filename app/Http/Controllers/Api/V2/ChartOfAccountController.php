<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
  public function index(Request $request)
  {
    $query = ChartOfAccount::query();

    if ($request->filled('updated_since')) {
      $updatedSince = $request->input('updated_since');

      if (!strtotime($updatedSince)) {
        return response()->json([
          'message' => 'Invalid updated_since value.'
        ], 422);
      }

      $query->where('updated_at', '>=', $updatedSince);
    }

    $chartOfAccounts = $query->orderBy('updated_at', 'asc')->paginate(100);

    return response()->json([
      'data' => $chartOfAccounts->items(),
      'meta' => [
        'current_page' => $chartOfAccounts->currentPage(),
        'last_page' => $chartOfAccounts->lastPage(),
        'total' => $chartOfAccounts->total(),
        'per_page' => $chartOfAccounts->perPage()
      ]
    ]);
  }
}
