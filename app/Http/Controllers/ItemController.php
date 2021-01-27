<?php

namespace App\Http\Controllers;

use App\Enums\CostingMethod;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Section;
use App\Http\Requests\ItemRequest;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::paginate(15);

        $items->appends(['searchQuery' => $request->searchQuery]);

        return view('item.index', compact('items'));
    }

    public function create()
    {
        $brands = Brand::all('id', 'name');
        $categories = Category::all('id', 'name');
        $sections = Section::all('id', 'name');
        $costingMethods = CostingMethod::getValues();

        return view('item.create', compact('brands', 'categories', 'sections', 'costingMethods'));
    }

    public function store(ItemRequest $request)
    {
        $item = new Item($request->validated());
        $item->save();

        return redirect()->route('items.show', $item->id)->withStatus('Item was created.');
    }

    public function show(Request $request, Item $item)
    {
        $inventories = $item->inventories($request->get('searchInventory'))->paginate(15, ['*'], 'inventories_page');

        $inventories->appends(['searchInventory' => $request->get('searchInventory')]);

        $suppliers = $item->suppliers($request->get('searchSupplier'))->paginate(15, ['*'], 'suppliers_page');

        $suppliers->appends(['searchSupplier' => $request->get('searchSupplier')]);

        $manufacturers = $item->manufacturers($request->get('searchManufacturer'))->paginate(15, ['*'], 'manufacturers_page');

        $manufacturers->appends(['searchManufacturer' => $request->get('searchManufacturer')]);

        return view('item.show', compact('item', 'inventories', 'suppliers', 'manufacturers'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
