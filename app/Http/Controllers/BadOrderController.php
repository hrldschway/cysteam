<?php

namespace App\Http\Controllers;

use App\Enums\WalletTransactionType;
use App\Http\Requests\BadOrderRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ItemResourceCollection;
use App\Http\Resources\SupplierResource;
use App\Models\BadOrder;
use App\Models\BadOrderItem;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Supplier;
use App\Traits\WalletTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BadOrderController extends Controller
{
    use WalletTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('bad_order.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $customers = Customer::all();

        return view('bad_order.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BadOrderRequest $request)
    {
        $badOrder = new BadOrder($request->validated());
        $badOrder->date = Carbon::createFromFormat('m/d/Y', $request->date);
        $badOrder->save();

        return redirect()->route('badOrders.show', $badOrder->id)->withStatus('Bad Order was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Http\Response
     */
    public function show(BadOrder $badOrder)
    {
        $totalBadOrderItems = $badOrder->badOrderItems()->count();

        return view('bad_order.show', compact('badOrder', 'totalBadOrderItems'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Http\Response
     */
    public function edit(BadOrder $badOrder)
    {
        $customers = Customer::all();

        return view('bad_order.edit', compact('badOrder', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Http\Response
     */
    public function update(BadOrderRequest $request, BadOrder $badOrder)
    {
        $badOrder->fill($request->validated());
        $badOrder->date = Carbon::createFromFormat('m/d/Y', $request->date);
        $badOrder->save();

        return redirect()->route('badOrders.show', $badOrder->id)->withStatus('Bad Order was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Http\Response
     */
    public function destroy(BadOrder $badOrder)
    {
        $badOrder->delete();

        return redirect()->route('badOrders.index')->withStatus('Bad Order was deleted!');
    }

    public function suppliers(Request $request, BadOrder $badOrder)
    {
        $badOrderItems = $badOrder->badOrderItems->pluck('item_id');

        $suppliers = Supplier::query();

        $suppliers->where('is_principal', true);

        $suppliers->select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%');

        $suppliers = $suppliers->orderBy('name')->simplePaginate(5);

        return response()->json(['results' => SupplierResource::collection($suppliers),
            'hasMorePages' => $suppliers->hasMorePages()]);
    }

    public function categories(Request $request, BadOrder $badOrder)
    {
        $supplier = Supplier::find($request->selectedSupplier);

        $categories = Category::query();

        $categories->select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%');

        if($supplier) {
          $categoryIds = collect();

          foreach($supplier->supplierItems as $supplierItem) {
              $categoryIds->push($supplierItem->item->category_id);
          }

          $categories->whereIn('id', $categoryIds->unique());
        }

        $categories = $categories->orderBy('name')->simplePaginate(5);

        return response()->json(['results' => CategoryResource::collection($categories),
            'hasMorePages' => $categories->hasMorePages()]);
    }

    public function items(Request $request, BadOrder $badOrder)
    {
        $badOrderItems = $badOrder->badOrderItems->pluck('item_id')->toArray();
        $supplier = Supplier::find($request->selectedSupplier);
        $category = Category::find($request->selectedCategory);

        $availablePromoItems = Item::with('promoItems.inventories')->where('is_promo', true)
            ->whereHas('promoItems', function($query) {
                $query->where('promo_items.quantity', '>', 0)
                    ->whereHas('inventories', function($query) {
                        $query->where('quantity', '>=', 'promo_items.quantity');
                    });
            })->pluck('id')->toArray();

        $notPromoItems = Item::where('is_promo', false)->withCount('inventories')
            ->having('inventories_count', '>', 0)->pluck('id')->toArray();

        $items = Item::select('id', 'name as text')
            ->whereIn('id', array_merge($availablePromoItems, $notPromoItems))
            ->where('name', 'LIKE', '%' . $request->search . '%');

        $items->whereNotIn('id', $badOrderItems)
            ->when($supplier && !$category, function($query) use($supplier, $badOrderItems) {
                $supplierItems = $supplier->supplierItems()
                    ->pluck('item_id')->diff($badOrderItems);
                $query->whereIn('id', $supplierItems);
            })->when($category && !$supplier, function($query) use($category) {
                $query->where('category_id', $category->id);
            })->when($category && $supplier, function($query) use($category, $supplier) {
                $supplierItemIds = $supplier->supplierItems->pluck('item_id');
                $query->whereIn('id', $supplierItemIds)->where('category_id', $category->id);
            });

        $items = $items->orderBy('name')->simplePaginate(5);
        return response()->json([
            'results' => ItemResourceCollection::collection($items),
            'hasMorePages' => $items->hasMorePages()
        ]);
    }

    public function submit(BadOrder $badOrder)
    {
        $this->transaction($badOrder, $badOrder->customer, WalletTransactionType::FUND(), $badOrder->total_amount);

        $badOrder->is_submitted = true;
        $badOrder->save();

        return redirect()->route('badOrders.show', $badOrder->id)->withStatus('Bad Order was submitted!');
    }

    public function badOrderPrint(BadOrder $badOrder, BadOrderItem $badOrderItem)
    {
        return view('bad_order.print', compact('badOrder', 'badOrderItem'));
    }

    public function showCartItem(BadOrder $badOrder){

        return view('bad_order.show_for_cart', compact('badOrder'));
    }
}
