<?php

namespace App\Http\Controllers;

use App\Enums\ItemType;
use App\Enums\UnitOfMeasurement;
use App\Http\Requests\ItemIngredientRequest;
use App\Models\Item;
use App\Models\ItemIngredient;
use Illuminate\Http\Request;

class ItemIngredientController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Item $item)
    {
        $excludedItems = $item->itemIngredients->pluck('ingredient_id');

        $ingredients = Item::where('item_type', ItemType::GOODS)->whereNotIn('id', $excludedItems)
                    ->orderBy('name')->get();

        $unitOfMeasurements = UnitOfMeasurement::getValues();

        return view('item_ingredient.create', compact('item', 'unitOfMeasurements', 'ingredients'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ItemIngredientRequest $request, Item $item)
    {
        $itemIngredient = new ItemIngredient($request->validated());
        $itemIngredient->save();

        $ingredient = $itemIngredient->ingredient;
        $ingredient->is_display_pos = false;
        $ingredient->save();

        return redirect()->route('items.show', $item->id)->withStatus('Item ingredient was added!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Http\Response
     */
    public function edit(Item $item, ItemIngredient $itemIngredient)
    {
        $unitOfMeasurements = UnitOfMeasurement::getValues();

        return view('item_ingredient.edit', compact('item', 'itemIngredient','unitOfMeasurements'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Http\Response
     */
    public function update(ItemIngredientRequest $request, Item $item, ItemIngredient $itemIngredient)
    {
        $itemIngredient->fill($request->validated())->save();
        
        $ingredient = $itemIngredient->ingredient;
        $ingredient->is_display_pos = false;
        $ingredient->save();

        return redirect()->route('items.show', $item->id)->withStatus('Item ingredient was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Http\Response
     */
    public function destroy(Item $item, ItemIngredient $itemIngredient)
    {
        $item = $itemIngredient->item;

        $itemIngredient->delete();

        return redirect()->route('items.show', $item->id)->withStatus('Item ingredient was deleted!');
    }
}
