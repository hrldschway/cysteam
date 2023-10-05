<?php

namespace App\Http\Controllers;

use App\Enums\ItemType;
use App\Models\Category;
use App\Models\Item;
use App\Models\Modifier;
use Illuminate\Http\Request;

class ModifierController extends Controller
{
    public function index()
    {
        return view('modifiers.index');
    }

    public function show(Modifier $modifier)
    {
        return view('modifiers.show', compact('modifier'));
    }

    public function items(Request $request)
    {
        $query = Item::where('item_type', ItemType::GOODS);

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        $items = $query->items();

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function getModifiers(Request $request)
	{
        $query = Modifier::query();

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        $items = $query->items();

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages(),
        ]);
	}

    public function getCategories(Request $request)
	{
        $query = Category::whereHas('items', function ($query) {
            $query->where('item_type', ItemType::SERVICES);
        });

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        $items = $query->items();

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages(),
        ]);
	}
}
