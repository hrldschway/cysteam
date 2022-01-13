<?php

namespace App\Http\Controllers;

use App\Enums\ItemType;
use App\Http\Requests\ModifierItemRequest;
use App\Models\Item;
use App\Models\Modifier;
use App\Models\ModifierItem;
use Illuminate\Http\Request;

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
}
