<?php

namespace App\Http\Controllers;

use App\Enums\ItemType;
use App\Enums\UnitOfMeasurement;
use App\Http\Requests\ItemIngredientRequest;
use App\Models\Item;
use App\Models\ItemIngredient;
use App\Models\ItemVariant;
use Illuminate\Http\Request;

class ItemIngredientController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Item $item, ItemVariant $itemVariant)
    {
        $excludedItems = $itemVariant->itemIngredients()->pluck('ingredient_id');

        $ingredients = Item::where('item_type', ItemType::GOODS)->whereNotIn('id', $excludedItems)
                    ->orderBy('name')->get();

        $unitOfMeasurements = UnitOfMeasurement::getValues();

        return view('item_ingredient.create', compact('item', 'itemVariant', 'unitOfMeasurements', 'ingredients'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ItemIngredientRequest $request, Item $item,ItemVariant $itemVariant)
    {
        $itemIngredient = new ItemIngredient($request->validated());
        $itemIngredient->item_variant_id = $itemVariant->id;
        $itemIngredient->save();

        $ingredient = $itemIngredient->ingredient;
        $ingredient->is_display_pos = false;
        $ingredient->save();

        $this->calculateItemVariantCost($itemVariant);

        return redirect()->route('itemVariants.show', [$item->id, $itemVariant->id])
            ->withStatus('Item variant ingredient was added!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Http\Response
     */
    public function edit(Item $item, ItemVariant $itemVariant, ItemIngredient $itemIngredient)
    {
        $unitOfMeasurements = UnitOfMeasurement::getValues();

        return view('item_ingredient.edit', compact('item', 'itemVariant', 'itemIngredient','unitOfMeasurements'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Http\Response
     */
    public function update(ItemIngredientRequest $request, Item $item, ItemVariant $itemVariant, ItemIngredient $itemIngredient)
    {
        $itemIngredient->fill($request->validated());
        $itemIngredient->item_variant_id = $itemVariant->id;
        $itemIngredient->save();

        $ingredient = $itemIngredient->ingredient;
        $ingredient->is_display_pos = false;
        $ingredient->save();

        $this->calculateItemVariantCost($itemVariant);

        return redirect()->route('itemVariants.show', [$item->id, $itemVariant->id])
            ->withStatus('Item variant ingredient was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Http\Response
     */
    public function destroy(Item $item, ItemVariant $itemVariant, ItemIngredient $itemIngredient)
    {
        $itemIngredient->delete();

        $this->calculateItemVariantCost($itemVariant);

        return redirect()->route('itemVariants.show', [$item->id, $itemVariant->id])
            ->withStatus('Item variant ingredient was deleted!');
    }

    protected function calculateItemVariantCost(ItemVariant $itemVariant)
    {
        $totalCost = 0;

        if ($itemVariant->itemIngredients->isNotEmpty()) {
            foreach($itemVariant->itemIngredients as $itemIngredient) {
                $totalCost += $itemIngredient->cost ?? 0;
            }
        }

        $itemVariant->cost = $totalCost;
        $itemVariant->save();
    }

    public function getIngredients(Request $request)
    {
        $itemVariant = ItemVariant::find($request->itemVariant);
        
        $ingredients = Item::select('id')
            ->selectRaw("name as text")
            ->like('name', $request->search)
            ->where('item_type', ItemType::GOODS);

        if ($itemVariant->itemIngredients->isNotEmpty()) {
            $excludedItems = $itemVariant->itemIngredients()->pluck('ingredient_id');
            $ingredients->whereNotIn('id', $excludedItems);
        }

        $ingredients = $ingredients->paginate(5);

        return response()->json([
            'results' => $ingredients->items(),
            'hasMorePages' => $ingredients->hasMorePages()
        ]);
    }
}
