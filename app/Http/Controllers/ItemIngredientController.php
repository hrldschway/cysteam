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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('item_ingredient.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $items = Item::where('item_type', ItemType::SERVICES)
                    ->orderBy('name')->get();

        $ingredients = Item::where('item_type', '!=', ItemType::SERVICES)
                        ->orderBy('name')->get();

        $unitOfMeasurements = UnitOfMeasurement::getValues();

        return view('item_ingredient.create', compact('items', 'unitOfMeasurements', 'ingredients'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ItemIngredientRequest $request)
    {
        $itemIngredient = new ItemIngredient($request->validated());
        $itemIngredient->save();

        $item = $itemIngredient->ingredient;
        $item->is_display_pos = false;
        $item->save();

        return redirect()->route('itemIngredients.show', $itemIngredient->item->id)->withStatus('Item ingredient was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Http\Response
     */
    public function show(Item $item)
    {
        return view('item_ingredient.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Http\Response
     */
    public function edit(ItemIngredient $itemIngredient)
    {
        $items = Item::where('item_type', ItemType::SERVICES)
                    ->orderBy('name')->get();

        $ingredients = Item::where('item_type', '!=', ItemType::SERVICES)
                        ->orderBy('name')->get();

        $unitOfMeasurements = UnitOfMeasurement::getValues();

        return view('item_ingredient.edit', compact('itemIngredient', 'items', 'ingredients', 'unitOfMeasurements'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Http\Response
     */
    public function update(ItemIngredientRequest $request, ItemIngredient $itemIngredient)
    {
        $itemIngredient->fill($request->validated())->save();
        
        $item = $itemIngredient->ingredient;
        $item->is_display_pos = false;
        $item->save();

        return redirect()->route('itemIngredients.show', $itemIngredient->item->id)->withStatus('Item ingredient was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ItemIngredient  $itemIngredient
     * @return \Illuminate\Http\Response
     */
    public function destroy(ItemIngredient $itemIngredient)
    {
        $item = $itemIngredient->item;

        $itemIngredient->delete();

        return $item->itemIngredients->count()
            ?   redirect()->route('itemIngredients.show', $item->id)->withStatus('Item ingredient was deleted!')
            :   redirect()->route('itemIngredients.index')->withStatus('Item ingredient was deleted!');
    }
}
