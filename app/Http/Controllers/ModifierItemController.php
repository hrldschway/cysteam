<?php

namespace App\Http\Controllers;

use App\Enums\ItemType;
use App\Http\Requests\ModifierItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Modifier;
use App\Models\ModifierItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ModifierItemController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Modifier $modifier)
    {
        $items = Item::whereDoesntHave('modifierItems', function ($query) use ($modifier) {
            $query->where('modifier_id', $modifier->id);
        })->where('item_type', ItemType::GOODS())->get();

        return view('modifier_item.create', compact('modifier', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ModifierItemRequest $request, Modifier $modifier)
    {
        $modifierItem = new ModifierItem($request->validated());
        $modifierItem->save();

        return redirect()->route('modifiers.show', $modifier->id)->withStatus('Modifier item was added!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ModifierItem  $modifierItem
     * @return \Illuminate\Http\Response
     */
    public function edit(Modifier $modifier, ModifierItem $modifierItem)
    {
        return view('modifier_item.edit', compact('modifier', 'modifierItem'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ModifierItem  $modifierItem
     * @return \Illuminate\Http\Response
     */
    public function update(ModifierItemRequest $request, Modifier $modifier, ModifierItem $modifierItem)
    {
        $modifierItem->fill($request->validated())->save();

        return redirect()->route('modifiers.show', $modifier->id)->withStatus('Modifier item was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ModifierItem  $modifierItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(Modifier $modifier, ModifierItem $modifierItem)
    {
        $modifierItem->delete();

        return redirect()->route('modifiers.show', $modifier->id)->withStatus('Modifier item was deleted!');
    }

    /**
     * Show the form for adding modifier items by category.
     *
     * @param Modifier $modifier
     * @return void
     */
    public function createByCategory(Modifier $modifier)
    {
        $categories = Category::whereHas('items', function ($query) use ($modifier) {
            $query->whereDoesntHave('modifierItems', function ($query) use ($modifier) {
                $query->where('modifier_id', $modifier->id);
            })->where('item_type', ItemType::GOODS());
        })->get();

        return view('modifier_item.create_by_category', compact('modifier', 'categories'));
    }

    /**
     * Store items as modifier items based on the chosen category.
     *
     * @param Request $request
     * @param Modifier $modifier
     * @return void
     */
    public function createByCategoryStore(Request $request, Modifier $modifier)
    {
        $validatedData = Validator::make($request->all(), [
            'modifier_id' => ['required', 'exists:modifiers,id'],
            'category_id' => ['bail', 'exists:categories,id'],
            'quantity' => ['bail', 'required', 'numeric'],
            'price' => ['bail', 'required', 'numeric', 'min:0.1'],
        ])->validate();

        $selectedModifier = Modifier::find($validatedData['modifier_id']);
        $category = Category::find($validatedData['category_id']);

        $items = Item::whereDoesntHave('modifierItems', function ($query) use ($selectedModifier) {
                $query->where('modifier_id', $selectedModifier->id);
            })->where('item_type', ItemType::GOODS())
            ->where('category_id', $category->id)
            ->get();

        foreach ($items as $item) {
            $modifierItem = new ModifierItem();
            $modifierItem->modifier_id = $selectedModifier->id;
            $modifierItem->item_id = $item->id;
            $modifierItem->quantity = $validatedData['quantity'];
            $modifierItem->price = $validatedData['price'];
            $modifierItem->save();
        }

        return redirect()->route('modifiers.show', $modifier->id)->withStatus('Modifier items were added!');
    }
}
