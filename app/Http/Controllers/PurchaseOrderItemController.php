<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseOrderItemState;
use App\Models\Medicine;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Http\Requests\PurchaseOrderItemRequest;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Console\Input\Input;

class PurchaseOrderItemController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(PurchaseOrder $purchaseOrder)
    {
        $medicines = Medicine::all('id', 'name');

        if(!$medicines->count()) {
            return redirect()->route('medicines.index')->withStatus('Create a medicine first!');
        }

        // Get the value of PurchaseOrderItemState enum class.
        $purchaseOrderItemStates = array_values(PurchaseOrderItemState::asArray());

        return view('purchaseOrderItem.create', compact('purchaseOrder', 'medicines', 'purchaseOrderItemStates'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PurchaseOrderItemRequest $request, PurchaseOrder $purchaseOrder)
    {
        // to improve validation
        $purchaseOrderItem = $purchaseOrder->purchaseOrderItems()
        ->where('medicine_id',$request->get('medicine_id'))->count();
        // dd($purchaseOrderItem);

        $validator = Validator::make($purchaseOrder);
        
        $validator->after(function ($validator) {
            if ($this->somethingElseIsInvalid()) {
                $validator->errors()->add('medicine_id', 'Medicine is already selected!');
            }
        });

        $purchaseOrderItem = new PurchaseOrderItem($request->validated());

        $purchaseOrderItem->purchaseOrder()->associate($purchaseOrder)->save();

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $medicines = Medicine::all('id', 'name');

        if(!$medicines->count()) {
            return redirect()->route('medicines.index')->withStatus('Create a medicine first!');
        }

        // Get the value of PurchaseOrderItemState enum class.
        $purchaseOrderItemStates = array_values(PurchaseOrderItemState::asArray());

        return view('purchaseOrderItem.edit', compact('purchaseOrder', 'purchaseOrderItem', 'medicines', 'purchaseOrderItemStates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PurchaseOrderItemRequest $request, PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $purchaseOrderItem = $purchaseOrderItem->fill($request->validated());

        $purchaseOrderItem->purchaseOrder()->associate($purchaseOrder)->save();

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $purchaseOrderItem->delete();

        return redirect()->route('purchaseOrder.show', compact('purchaseOrder'));
    }
}
