<?php

namespace App\Http\Controllers;

use App\Enums\ItemType;
use App\Http\Resources\ItemResourceCollection;
use App\Models\Category;
use App\Models\Item;
use App\Models\Modifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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

    public function destroy(Modifier $modifier)
    {
        $modifier->delete();

        return redirect()->route('modifiers.index')
            ->withStatus('The modifier was deleted.');
    }

    /**
     * Show form for attaching items to modifier by item category.
     *
     * @return void
     */
    public function attachItemByCategory()
    {
        $modifiers = Modifier::all();

        $categories = Category::whereHas('items', function ($query) {
                $query->where('item_type', ItemType::SERVICES);
            })->get();

        return view('modifiers.attach_item', compact('modifiers', 'categories'));
    }

    /**
     * Store data of attached items to modifier in storage.
     *
     * @param Request $request
     * @return void
     */
    public function attachItemByCategoryStore(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'modifier_id' => ['required', 'exists:modifiers,id'],
            'category_id' => ['bail', 'required', 'exists:categories,id']
        ])->validate();

        $modifier = Modifier::find($validatedData['modifier_id']);
        $category = Category::find($validatedData['category_id']);

        $items = $category->items()
            ->where('item_type', ItemType::SERVICES)
            ->whereDoesntHave('modifiers', function ($query) use ($modifier) {
                $query->where('id', $modifier->id);
            })->get();

        if ($items->isEmpty()) {
            return redirect()->route('modifiers.index')->withStatus('Items were already attached!');
        }

        foreach ($items as $item) {
            $item->modifiers()->attach($modifier);
        }

        return redirect()->route('modifiers.index')->withStatus('Items was attached!');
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
