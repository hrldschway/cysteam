<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemVariant;
use App\Models\Variant;
use Illuminate\Http\Request;

class ItemVariantController extends Controller
{
    public function create(Item $item)
    {
        return view('itemVariant.create', compact('item'));
    }

    public function edit(Item $item, ItemVariant $itemVariant)
    {
        return view('itemVariant.edit', compact('item', 'itemVariant'));
    }

    public function show(Item $item, ItemVariant $itemVariant)
    {
        return view('itemVariant.show', compact('item', 'itemVariant'));
    }

    public function destroy(Item $item, ItemVariant $itemVariant)
    {
        $itemVariant->delete();

        return redirect()->route('items.show', $item->id)
            ->withStatus('The item variant was deleted.');
    }

    public function variants(Request $request, Item $item)
    {
        $attachedVariants = $item->itemVariants()
            ->where('id', '!=', $request->variant_id)->pluck('variant_id');

        $variants = Variant::select('id', 'name as text')
            ->whereNotIn('id', $attachedVariants)
            ->where('name', 'LIKE', '%' . $request->search . '%')->paginate();

        return response()->json(['results' => $variants->items(), 'hasMorePages' => $variants->hasMorePages()]);
    }
}
