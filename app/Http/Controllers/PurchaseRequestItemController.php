<?php

namespace App\Http\Controllers;

use App\Enums\ItemType;
use App\Models\Item;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\SupplierItem;
use App\Http\Requests\PurchaseRequestItemRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseRequestItemController extends Controller
{

    /**
     * Show the form for creating a new resource.
     *
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function create(PurchaseRequest $purchaseRequest)
    {
        $items = Item::select('id', 'name')->whereHas('supplierItems')->orderBy('name')->get();

        return view('purchase_request_items.create', compact('purchaseRequest', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\PurchaseRequestItemRequest  $request
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function store(PurchaseRequestItemRequest $request, PurchaseRequest $purchaseRequest)
    {
        $itemPrice = SupplierItem::select('price')->whereItemId($request->item_id)->whereSupplierId($request->supplier_id)->first();
        
        $purchaseRequestItem = new PurchaseRequestItem($request->validated());

        $purchaseRequestItem->price = $request->discounted_price * $request->quantity;

        $purchaseRequestItem->purchaseRequest()->associate($purchaseRequest)->save();

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request item was updated!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \app\Models\PurchaseRequest  $purchaseRequest
     * @param  \App\Models\PurchaseRequestItem  $purchaseRequesItem
     * @return \Illuminate\Http\Response
     */
    public function edit(PurchaseRequest $purchaseRequest, PurchaseRequestItem $purchaseRequestItem)
    {
        $items = Item::select('id', 'name')->orderBy('name')->get();

        return view('purchase_request_items.edit', compact('purchaseRequest', 'purchaseRequestItem', 'items'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\PurchaseRequestItemRequest  $request
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @param  \App\Models\PurchaseRequestItem  $purchaseRequestItem
     * @return \Illuminate\Http\Response
     */
    public function update(PurchaseRequestItemRequest $request, PurchaseRequest $purchaseRequest, PurchaseRequestItem $purchaseRequestItem)
    {
        $itemPrice = SupplierItem::select('price')->whereItemId($request->item_id)->whereSupplierId($request->supplier_id)->first();

        $purchaseRequestItem = $purchaseRequestItem->fill($request->validated());

        $purchaseRequestItem->price = $request->discounted_price * $request->quantity;

        $purchaseRequestItem->purchaseRequest()->associate($purchaseRequest)->save();

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request item was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PurchaseRequest $purchaseRequest
     * @param  \App\Models\PurchaseRequestItem $purchaseRequestItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(PurchaseRequest $purchaseRequest, PurchaseRequestItem $purchaseRequestItem)
    {
        $purchaseRequestItem->delete();

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request item was removed!');
    }

    public function items(Request $request, PurchaseRequest $purchaseRequest)
    {
        $purchaseRequestItems = $purchaseRequest->purchaseRequestItems->pluck('item_id');

        $query = DB::table('items')
            ->where('items.item_type', ItemType::GOODS)
            ->whereNotIn('items.id', $purchaseRequestItems)
            ->whereNull('items.deleted_at');

        if ($purchaseRequest->supplier) {
            $query->whereExists(function ($query) use ($purchaseRequest) {
                $query->select(DB::raw(1))
                    ->from('supplier_items')
                    ->whereColumn('supplier_items.item_id', 'items.id')
                    ->where('supplier_items.supplier_id', object_get($purchaseRequest, 'supplier_id', 0));
            });
        } else {
            $query->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('supplier_items')
                    ->whereColumn('supplier_items.item_id', 'items.id');
            });
        }

        $query->leftJoin('brands', 'items.brand_id', '=', 'brands.id')
            ->select('items.id')
            ->selectRaw('CONCAT(items.name, IFNULL(CONCAT(" (", brands.name, ")"), "")) as text');

        if ($request->search) {
            $query->where('items.name', 'LIKE', '%' . $request->search . '%');
        }

        $query = $query->orderBy('items.name')->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }
}
