<?php

namespace App\Http\Controllers;

use Akaunting\Money\Money;
use App\Models\Item;
use App\Models\Pricing;
use App\Models\PricingItem;
use App\Http\Requests\PricingItemRequest;
use App\Http\Resources\ItemResourceCollection;
use Illuminate\Http\Request;

class PricingItemController extends Controller
{
    public function create(Pricing $pricing)
    {
        $pricingItems = $pricing->pricingItems->pluck('item_id');

        $items = Item::whereNotIn('id', $pricingItems)->orderBy('name')->get();

        return view('pricingItem.create', compact('pricing', 'items'));
    }

    public function store(PricingItemRequest $request, Pricing $pricing)
    {
        $pricingItem = new PricingItem($request->validated());

        $pricingItem->pricing_id = $pricing->id;

        $pricingItem->save();

        return redirect()->route('pricings.show', compact('pricing'))->withStatus('The pricing item was created.');
    }

    public function edit(Pricing $pricing, PricingItem $pricingItem)
    {
        $pricingItems = $pricing->pricingItems->pluck('item_id');

        $items = Item::whereNotIn('id', $pricingItems)->orderBy('name')->get();

        return view('pricingItem.edit', compact('pricing', 'pricingItem', 'items'));
    }

    public function update(PricingItemRequest $request, Pricing $pricing, PricingItem $pricingItem)
    {
        $pricingItem->fill($request->validated());

        $pricingItem->save();

        return redirect()->route('pricings.show', compact('pricing'))->withStatus('The pricing item was updated.');
    }

    public function destroy(Pricing $pricing, PricingItem $pricingItem)
    {
        $pricingItem->delete();

        return redirect()->route('pricings.show', $pricing->id)->withStatus('The pricing item was deleted.');
    }

    public function fetchItemPrice(Request $request)
    {
        $item = Item::whereId($request->item)->first();

        if($item) {
            $original = $item->price;
            $price = Money::PHP($item->price ?? 0, true)->format();
        } else {
            $original = Item::orderBy('name')->first()->price;
            $price = Money::PHP(Item::orderBy('name')->first()->price ?? 0, true)->format();
        }

        return ['original' => $original, 'formatted' => $price];
    }

    public function items(Request $request, Pricing $pricing)
    {
        $pricingItems = $pricing->pricingItems->pluck('item_id');

        $items = Item::query();

        $items->leftJoin('brands', 'brands.id', '=', 'items.brand_id')
            ->selectRaw('items.id as id')
            ->selectRaw("CONCAT(
                IFNULL(items.name, ''),
                IF(brands.name IS NULL, '',
                CONCAT(' (', brands.name , ')')))
                as text")
            ->whereNotIn('items.id', $pricingItems)
            ->where('items.name', 'LIKE', '%' . $request->search . '%')
            ->orWhere('brands.name', 'LIKE', '%' . $request->search . '%');

        $items = $items->orderBy('items.name')->simplePaginate(5);

        return response()->json([
            'results' => ItemResourceCollection::collection($items),
            'hasMorePages' => $items->hasMorePages()
        ]);
    }
}
