<?php

namespace App\Http\Controllers;

use App\Enums\InventoryState;
use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseOrderItemState;
use App\Enums\PurchaseRequestState;
use App\Enums\TradeType;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Http\Requests\PurchaseOrderItemRequest;
use Illuminate\Http\Request;

class PurchaseOrderItemController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(PurchaseOrder $purchaseOrder)
    {
        $items = Item::all('id', 'name');

        if($items->isEmpty()) return redirect()->route('items.index')->withStatus('Create a item first!');

        $purchaseOrderItemStates = array_values(PurchaseOrderItemState::asArray());

        return view('purchaseOrderItem.create', compact('purchaseOrder', 'items', 'purchaseOrderItemStates'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\PurchaseOrderItemRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PurchaseOrderItemRequest $request, PurchaseOrder $purchaseOrder)
    {
        $purchaseOrderItem = new PurchaseOrderItem($request->validated());

        $purchaseOrderItem->purchaseOrder()->associate($purchaseOrder)->save();

        if(in_array($purchaseOrder->state, array_values(PurchaseRequestState::asArray())) && $purchaseOrder->state != 'Approved') {
            return redirect()->route('purchaseRequests.show', compact('purchaseOrder'))->withStatus('Purchase request item was updated!');

        }

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'))->withStatus('Purchase order item was updated!');
    }


    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PurchaseOrder $purchaseOrder
     * @param  \App\Models\PurchaseOrderItem $purchaseOrderItem
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        // Get the related purchase order items then paginate it.
        $comments = $purchaseOrderItem->comments()->paginate(15, ['*'], 'commentsPage');

        // Append the search query for purchase order item.
        $comments->appends(['searchComment' => $request->get('searchComment')]);

        return view('purchase_order_items.show', compact('purchaseOrder', 'purchaseOrderItem', 'comments'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PurchaseOrder      $purchaseOrder
     * @param  \App\Models\PurchaseOrderItem  $purchaseOrderItem
     * @return \Illuminate\Http\Response
     */
    public function edit(PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $items = Item::all('id', 'name');

        if(!$items->count()) {
            return redirect()->route('items.index')->withStatus('Create a item first!');
        }

        // Get the value of PurchaseOrderItemState enum class.
        $purchaseOrderItemStates = array_values(PurchaseOrderItemState::asArray());

        return view('purchaseOrderItem.edit', compact('purchaseOrder', 'purchaseOrderItem', 'items', 'purchaseOrderItemStates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request       $request
     * @param  \App\Models\PurchaseOrder      $purchaseOrder
     * @param  \App\Models\PurchaseOrderItem  $purchaseOrderItem
     * @return \Illuminate\Http\Response
     */
    public function update(PurchaseOrderItemRequest $request, PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $purchaseOrderItem = $purchaseOrderItem->fill($request->validated());

        $purchaseOrderItem->purchaseOrder()->associate($purchaseOrder)->save();

        if(in_array($purchaseOrder->state, array_values(PurchaseRequestState::asArray())) && $purchaseOrder->state != 'Approved') {
            return redirect()->route('purchaseRequests.show', compact('purchaseOrder'))->withStatus('Purchase request item was updated!');

        }

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'))->withStatus('Purchase order item was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PurchaseOrder      $purchaseOrder
     * @param  \App\Models\PurchaseOrderItem  $purchaseOrderItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $purchaseOrderItem->delete();

        if(in_array($purchaseOrder->state, array_values(PurchaseRequestState::asArray())) && $purchaseOrder->state != 'Approved') {
            return redirect()->route('purchaseRequests.show', compact('purchaseOrder'))->withStatus('Purchase request item was removed!');

        }

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'))->withStatus('Purchase order item was removed!');
    }

    /**
     * Show the comment form before changing the state of purchase order item to 'Pending'.
     *
     * @param  \App\Models\PurchaseOrder      $purchaseOrder
     * @param  \App\Models\PurchaseOrderItem  $purchaseOrderItem
     * @return \Illuminate\Http\Response
     */
    public function comment(PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        return view('purchase_order_items.comments', compact('purchaseOrder', 'purchaseOrderItem'));
    }

    /**
     * Store the related comment to the database.
     *
     * @param  \Illuminate\Http\Request       $request
     * @param  \App\Models\PurchaseOrder      $purchaseOrder
     * @param  \App\Models\PurchaseOrderItem  $purchaseOrderItem
     * @return \Illuminate\Http\Response
     */
    public function commentStore(Request $request, PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        // Save the comment for purchase order item.
        $purchaseOrderItem->comments()->create([
            'comment' => $request->get('comment'),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('purchaseOrderItems.show', [$purchaseOrder, $purchaseOrderItem])->withStatus('Purchase order item comment was added.');
    }

    /**
     * Change the purchase order item state to 'Pending'
     *
     * @param  \Illuminate\Http\Request       $request
     * @param  \App\Models\PurchaseOrder      $purchaseOrder
     * @param  \App\Models\PurchaseOrderItem  $purchaseOrderItem
     * @return \Illuminate\Http\Response
     */
    public function pending(Request $request, PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        // Change the state to pending.
        $purchaseOrderItem->state = PurchaseOrderItemState::getValue('PENDING');

        // Save the purchase order item to the database.
        $purchaseOrderItem->save();

        // Save the comment for purchase order item.
        $purchaseOrderItem->comments()->create([
            'comment' => $request->get('comment'),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('purchaseOrders.show', $purchaseOrder)->withStatus('Purchase order item was set to pending.');
    }

    /**
     * Change the purchase order item state to 'Completed'
     *
     * @param  \Illuminate\Http\Request       $request
     * @param  \App\Models\PurchaseOrder      $purchaseOrder
     * @param  \App\Models\PurchaseOrderItem  $purchaseOrderItem
     * @return \Illuminate\Http\Response
     */
    public function completed(Request $request, PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $purchaseOrderItem->state = PurchaseOrderItemState::getValue('COMPLETED');

        $purchaseOrderItem->save();

        if($purchaseOrder->purchaseOrderItems()->whereState(PurchaseOrderState::getValue('COMPLETED'))->get()->isNotEmpty()) {
            $purchaseOrder->state = PurchaseOrderState::getValue('IN_PROGRESS');

            $purchaseOrder->save();
        }

        if($purchaseOrder->purchaseOrderItems()->where('state', '!=', PurchaseOrderState::getValue('COMPLETED'))->get()->isEmpty()) {
            $purchaseOrder->state = PurchaseOrderState::getValue('COMPLETED');

            $purchaseOrder->save();
        }

        return redirect()->route('purchaseOrders.show', $purchaseOrder)->withStatus('Purchase order item was set to completed.');
    }

    public function addToInventory(PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $inventory = new Inventory();
        $inventory->user_id = auth()->user()->id;
        $inventory->item_id = $purchaseOrderItem->item_id;
        $inventory->purchase_order_item_id = $purchaseOrderItem->id;
        $inventory->purchase_price = ($purchaseOrderItem->price / $purchaseOrderItem->quantity);
        $inventory->quantity = $purchaseOrderItem->quantity;
        $inventory->purchase_date = date('Y-m-d', strtotime($purchaseOrderItem->updated_at));
        // $inventory->trade_type = TradeType::RETAIL();
        $inventory->state = InventoryState::PUBLISHED();
        $inventory->save();

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder', 'purchaseOrderItem'))->withStatus('The purchase order item was added to the inventory.');
    }
}
