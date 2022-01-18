<?php

namespace App\Http\Controllers;

use App\Enums\CostingMethod;
use App\Enums\ItemType;
use App\Enums\UnitOfMeasurement;
use App\Exports\ItemsExport;
use App\Http\Requests\ItemRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ItemResourceCollection;
use App\Http\Resources\SupplierResource;
use App\Imports\ItemsImport;
use App\Imports\BeginningInventory;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Label;
use App\Models\Manufacturer;
use App\Models\Modifier;
use App\Models\Section;
use App\Models\Size;
use App\Models\Supplier;
use App\Models\SupplierItem;
use App\Services\CartItemInventoryService;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the items.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $items = Item::all();

        $itemGoods = $items->where('item_type', ItemType::GOODS)->count();

        $itemServices = $items->where('item_type', ItemType::SERVICES)->count();

        $itemRentals = $items->where('item_type', ItemType::RENTAL)->count();

        return $items->isEmpty() ? view('item.empty') : view('item.index', compact('itemGoods', 'itemServices', 'itemRentals'));
    }

    /**
     * Show the form for creating a new item.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('item.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ItemRequest $request)
    {
        if ($request->supplier_id) {
            $validatedSupplierData = Validator::make($request->all(), [
                'supplier_id' => ['required', 'exists:suppliers,id'],
                'supplier_price' => ['required', 'numeric', 'gt:0'],
                'supplier_remarks' => ['nullable']
            ])->validate();
        }
        
        try {
            DB::beginTransaction();
            $item = new Item($request->validated());
            $item->reorder_point = $request->reorder_point ? $request->reorder_point : 0;
            $item->is_available = $item->is_promo ? false : $request->is_available;
            $item->save();

            if ($validatedSupplierData) {
                $supplierItem = new SupplierItem();
                $supplierItem->supplier_id = $validatedSupplierData['supplier_id'];
                $supplierItem->item_id     = $item->id;
                $supplierItem->price       = $validatedSupplierData['supplier_price'];
                $supplierItem->discount    = 0;
                $supplierItem->remarks     = $validatedSupplierData['remarks'] ?? null;
                $supplierItem->save();
            }
            DB::commit();

            if ($request->from) {
                $appendedRequest = '';
                if ($request->warehouseId) {
                    $appendedRequest .=  '&warehouseId=' . $request->warehouseId;
                }
                if ($request->ingredientId) {
                    $appendedRequest .=  '&ingredientId=' . $request->ingredientId;
                }
                if ($request->itemId) {
                    $appendedRequest .=  '&ingredientId=' . $item->id;
    
                    return redirect($request->from . '?itemId='. $request->itemId . $appendedRequest)
                    ->with(['status' => 'Ingredient was added!']);
                }
                return redirect($request->from . '?itemId='. $item->id . $appendedRequest)
                    ->with(['status' => 'Item was added!']);
            };

            return redirect()->route('items.index')->withStatus('Item was added!');
        } catch (\Throwable $th) {
            dd($th);
            DB::rollback();
            return redirect()->route('items.index')
                ->withError('Something went wrong when creating the item!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Item $item)
    {
        $inventories = $item->inventories($request->get('searchInventory'))->paginate(15, ['*'], 'inventories_page');

        $inventories->appends(['searchInventory' => $request->get('searchInventory')]);

        $labels = $item->labels($request->get('searchLabel'))->paginate(15, ['*'], 'labels_page');

        $labels->appends(['searchLabel' => $request->get('searchLabel')]);

        $manufacturers = $item->manufacturers($request->get('searchManufacturer'))->paginate(15, ['*'], 'manufacturers_page');

        $manufacturers->appends(['searchManufacturer' => $request->get('searchManufacturer')]);

        $supplierItems = $item->supplierItems()->paginate(15, ['*'], 'supplier_items_page');

        $supplierItems->appends(['searchSupplierItem' => $request->get('searchSupplierItem')]);

        $modifiers = $item->modifiers($request->get('searchModifier'))->paginate(15, ['*'], 'modifiers_page');

        $modifiers->appends(['searchModifier' => $request->get('searchModifier')]);

        $promoItems = $item->promoItems()->when($request->searchPromoItem, function ($query) use ($request) {
            $query->where('name', 'LIKE', '%' . $request->searchPromoItem . '%');
        })->orderBy('name')->paginate(15, ['*'], 'promo_items_page');

        $promoItems->appends(['searchPromoItem' => $request->searchPromoItem]);

        $itemInsights = (new CartItemInventoryService())->itemInsights($item->id);

        return view('item.show', compact('item', 'inventories', 'labels', 'manufacturers', 'supplierItems', 'promoItems', 'modifiers', 'itemInsights'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function edit(Item $item)
    {
        $brands = Brand::select('id', 'name')->orderBy('name')->get();

        $costingMethods = CostingMethod::getValues();
        
        $categories = Category::all('id', 'name');

        $sections = Section::all('id', 'name');

        $brands = Brand::all('id', 'name');

        $unitOfMeasurements = UnitOfMeasurement::getValues();

        $itemTypes = ItemType::getValues();

        return view('item.edit', compact('item', 'costingMethods', 'brands', 'categories', 'sections', 'brands', 'unitOfMeasurements', 'itemTypes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function update(ItemRequest $request, Item $item)
    {
        $item->fill($request->validated());
        $item->reorder_point = $request->reorder_point ? $request->reorder_point : 0;
        $item->save();

        return redirect()->route('items.show', compact('item'))
            ->withStatus('Item was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')->withStatus('Item was deleted');
    }

    /**
     * Show the form for attaching label.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function attachLabelForm(Item $item)
    {
        $labels = Label::all('id', 'name');

        if ($labels->isEmpty()) {
            return redirect()->route('labels.create')->withStatus('Create a label first!');
        }

        return view('item.label', compact('item', 'labels'));
    }

    /**
     * Store the attached label to database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function attachLabelStore(Request $request, Item $item)
    {
        $this->attach($request, $item, 'label', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'items.show' : 'items.attachLabelForm'), compact('item'))->withStatus('Label was attached to the item!');
    }

    /**
     * Detach the label to the item.
     *
     * @param  \App\Models\Item  $item
     * @param  \App\Models\Label  $label
     * @return \Illuminate\Http\Response
     */
    public function detachLabel(Item $item, Label $label)
    {
        $this->detach($item, $label);

        return redirect()->route('items.show', compact('item'))->withStatus('Label was detached to the item!');
    }

    /**
     * Show the form for attaching a manufacturer to item.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function attachManufacturerForm(Item $item)
    {
        $manufacturers = Manufacturer::all('id', 'name');

        if ($manufacturers->isEmpty()) {
            return redirect()->route('manufacturers.create')->withStatus('Create a manufacturer first!');
        }

        return view('item.manufacturer', compact('item', 'manufacturers'));
    }

    /**
     * Store the attached manufacturer to the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function attachManufacturerStore(Request $request, Item $item)
    {
        $this->attach($request, $item, 'manufacturer', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'items.show' : 'items.attachManufacturerForm'), compact('item'))->withStatus('Manufacturer was attached to the item!');
    }

    /**
     * Detach the manufacturer to the item.
     *
     * @param  \App\Models\Item $item
     * @param  \App\Models\Manufacturer $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function detachManufacturer(Item $item, Manufacturer $manufacturer)
    {
        $this->detach($item, $manufacturer);

        return redirect()->route('items.show', compact('item'))->withStatus('Manufacturer was detached to the item!');
    }

    public function attachSizeForm(Item $item)
    {
        $attachedSizes = $item->sizes->pluck('id');

        $sizes = Size::whereNotIn('id', $attachedSizes)->get();

        return view('item.attach.size', compact('item', 'sizes'));
    }

    public function attachSizeStore(Request $request, Item $item)
    {
        $this->attach($request, $item, 'size', 'multiple');

        return $request->submit == 'Add Another'
            ? redirect()->route('items.attachSizeForm', $item->id)->withStatus('The size was attached to the item.')
            : redirect()->route('items.show', compact('item'))->withStatus('The size was attached to the item.');
    }

    public function detachSize(Item $item, Size $size)
    {
        $this->detach($item, $size);

        return redirect()->route('items.show', compact('item'))
            ->withStatus('The size was detached to the item.');
    }

    public function itemSupplierCreate(Item $item)
    {
        return view('item.attach.supplier', compact('item'));
    }

    public function deleteItemSupplier(Item $item, SupplierItem $supplierItem)
    {
        $supplierItem->delete();

        return redirect()->route('items.show', $item->id)->withStatus('Item supplier was deleted!');
    }

    /**
     * Export to excel file the list of items from the database.
     *
     * @return void
     */
    public function export()
    {
        return new ItemsExport();
    }

    /**
     * Show the form for importing items.
     *
     * @return void
     */
    public function importForm()
    {
        return view('item.import');
    }

    /**
     * Import the value of excel file to the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    public function import(Request $request)
    {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new ItemsImport)->import($request->file('file'));

        return redirect()->route('items.index')->withStatus('Items was imported!');
    }

    public function importBeginningInventoryForm()
    {
        return view('item.import-beginning-inventory');
    }

    public function importBeginningInventory(Request $request)
    {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new BeginningInventory)->import($request->file('file'));

        return redirect()->route('items.index')
            ->withStatus('The beginning inventory was generated.');
    }

    public function getRelated(Request $request, $related = 'Brand', $parentId = null)
    {
        $related = Str::title(Str::singular($related));
        switch ($related) {
            case class_basename(Brand::class):
                $relatedModels = Brand::select('id', 'name as text')
                    ->when(trim($request->search), function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . trim($request->search) . '%');
                    })->orderBy('name')->simplePaginate();
                break;
            case class_basename(Category::class):
                $relatedModels = Category::select('id', 'name as text')
                    ->when(trim($request->search), function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . trim($request->search) . '%');
                    })->orderBy('name')->simplePaginate();
                break;
            case class_basename(Section::class):
                $relatedModels = Section::select('id', 'name as text')
                    ->when(trim($request->search), function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . trim($request->search) . '%');
                    })->orderBy('name')->simplePaginate();
                break;
            case class_basename(Item::class):
                $item = Item::find($parentId);

                $attachedPromoItemIds = $item ? $item->promoItems->pluck('id') : [];

                $relatedModels = Item::select('id', 'name as text')
                    ->when(trim($request->search), function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . trim($request->search) . '%');
                    })->where('is_promo', false)
                    ->whereNotIn('id', $attachedPromoItemIds)
                    ->orderBy('name')->simplePaginate();

                return response()->json(['results' => ItemResourceCollection::collection($relatedModels),
                    'hasMorePages' => $relatedModels->hasMorePages()]);
                break;
        }

        return response()->json(['results' => CategoryResource::collection($relatedModels),
            'hasMorePages' => $relatedModels->hasMorePages()]);
    }

    public function attachPromoItemForm(Item $item, $promoItemId = null)
    {
        $promoItem = $item->promoItems()->where('items.id', $promoItemId)->first();

        return view('item.attach.promo-items', compact('item', 'promoItem'));
    }

    public function attachPromoItemStore(Request $request, Item $item)
    {
        Validator::make(
            $request->all(),
            [
            'promo_item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            ],
            ['promo_item_id.required' => 'The promo item is required.']
        )->validate();

        $attachedPromoItem = $item->promoItems()->where('items.id', $request->promo_item_id)->first();
        
        if ($attachedPromoItem) {
            $item->promoItems()->updateExistingPivot(
                $request->promo_item_id,
                ['quantity' => $request->quantity]
            );
        } else {
            $item->promoItems()->attach(
                $request->promo_item_id,
                ['quantity' => $request->quantity]
            );
        }

        if (!$item->is_available) {
            $item->is_available = true;
            $item->save();
        }

        session()->flash('status', 'The promo item was ' . ($attachedPromoItem ? 'updated' : 'attached') . '.');
        return redirect()->route('items.show', $item->id);
    }

    public function detachPromoItem(Item $item, Item $promoItem)
    {
        $item->promoItems()->detach($promoItem->id);

        return redirect()->route('items.show', $item->id)
            ->withStatus('The promo item was detached.');
    }

    public function attachModifierForm(Item $item)
    {
        $modifiers = Modifier::all('id', 'name');

        if ($modifiers->isEmpty()) {
            return redirect()->route('modifiers.create')->withStatus('Create a Modifier first!');
        }

        return view('item.attach.modifier', compact('item', 'modifiers'));
    }

    public function attachModifierStore(Request $request, Item $item)
    {
        $this->attach($request, $item, 'modifier', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'items.show' : 'items.attachModifierForm'), compact('item'))->withStatus('Modifier was attached to the item!');
    }

    public function detachModifier(Item $item, Modifier $modifier)
    {
        $this->detach($item, $modifier);

        return redirect()->route('items.show', compact('item'))->withStatus('Modifier was detached to the item!');
    }

    /**
     * Get Principal Suppliers
     *
     * @param Request $request
     * @return void
     */
    public function getSuppliers(Request $request)
    {
        $suppliers = Supplier::query();

        $suppliers->where('is_principal', true);

        $suppliers->select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%');

        if ($request->supplierIds) {
            $suppliers->whereNotIn('id', $request->supplierIds);
        }

        $suppliers = $suppliers->orderBy('name')->simplePaginate(5);

        return response()->json([
            'results' => SupplierResource::collection($suppliers),
            'hasMorePages' => $suppliers->hasMorePages()
        ]);
    }
}
