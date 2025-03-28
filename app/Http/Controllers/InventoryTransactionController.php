<?php

namespace App\Http\Controllers;

use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryTransactionController extends Controller
{
  public function index()
  {
    return view('inventoryTransaction.index');
  }

  public function items(Request $request)
  {
    $itemsQuery = DB::table('items')
      ->select(
        'items.id',
        DB::raw("CONCAT(TRIM(items.name), IF(brands.name IS NOT NULL, CONCAT(' (', brands.name, ')'), '')) AS text")
      )
      ->join('inventory_transactions', 'inventory_transactions.item_id', '=', 'items.id')
      ->leftJoin('brands', 'brands.id', '=', 'items.brand_id')
      ->when($request->search, function ($query) use ($request) {
        $query->where('items.name', 'LIKE', '%' . $request->search . '%');
      })
      ->distinct()
      ->orderBy('text')
      ->simplePaginate(5);

    $items = $itemsQuery->items();

    if ($request->page < 2) {
      array_unshift($items, (object) ['id' => 'all', 'text' => 'All']);
    }

    return response()->json([
      'results' => $items,
      'hasMorePages' => $itemsQuery->hasMorePages(),
    ]);
  }

  public function users(Request $request)
  {
    $usersQuery = DB::table('users')->select(
      'users.id',
      'users.name as text'
    )
      ->join('inventory_transactions', 'inventory_transactions.user_id', 'users.id')
      ->when($request->search, function ($query) use ($request) {
        $query->where('users.name', 'LIKE', '%' . $request->search . '%');
      })
      ->distinct()
      ->orderBy('users.name')
      ->simplePaginate(5);

    $items = $usersQuery->items();

    if ($request->page < 2) {
      array_unshift($items, (object) ['id' => 'all', 'text' => 'All']);
    }

    return response()->json([
      'results' => $items,
      'hasMorePages' => $usersQuery->hasMorePages(),
    ]);
  }

  public function sources(Request $request)
  {
    $sourcesQuery = InventoryTransaction::selectRaw("
      DISTINCT source_type as source_id,
      SUBSTRING_INDEX(source_type, '\\\', -1) as text
    ")
      ->when($request->search, function ($query) use ($request) {
        $query->havingRaw("text LIKE ?", ["%{$request->search}%"]);
      })
      ->orderBy('text')
      ->simplePaginate(5);

    $sourcesQuery->getCollection()->transform(function ($source) {
      return [
        'id' => $source->source_id, // Keep original source_type if needed
        'text' => preg_replace('/([a-z])([A-Z])/', '$1 $2', $source->text) // Format class name
      ];
    });

    $items = $sourcesQuery->items();

    if ($request->page < 2) {
      array_unshift($items, (object) ['id' => 'all', 'text' => 'All']);
    }

    return response()->json([
      'results' => $items,
      'hasMorePages' => $sourcesQuery->hasMorePages(),
    ]);
  }

  public function brands(Request $request)
  {
    $brandsQuery = DB::table('brands')->select('id', 'name as text')
      ->when($request->search, function ($query) use ($request) {
        $query->where('name', 'LIKE', '%' . $request->search . '%');
      })
      ->orderBy('name')
      ->simplePaginate(5);

    $items = $brandsQuery->items();

    if ($request->page < 2) {
      array_unshift($items, (object) ['id' => 'all', 'text' => 'All']);
    }

    return response()->json([
      'results' => $items,
      'hasMorePages' => $brandsQuery->hasMorePages()
    ]);
  }
}
