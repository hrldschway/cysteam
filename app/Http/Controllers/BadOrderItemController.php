<?php

namespace App\Http\Controllers;

use App\Models\BadOrder;
use App\Models\BadOrderItem;
use Illuminate\Http\Request;

class BadOrderItemController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(BadOrder $badOrder)
    {
        return view('bad_order_item.create', compact('badOrder'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BadOrderItem  $badOrderItem
     * @return \Illuminate\Http\Response
     */
    public function edit(BadOrder $badOrder, BadOrderItem $badOrderItem)
    {
        return view('bad_order_item.edit', compact('badOrder', 'badOrderItem'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BadOrderItem  $badOrderItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(BadOrder $badOrder, BadOrderItem $badOrderItem)
    {
        $badOrderItem->sizes()->detach();
        $badOrderItem->delete();

        $badOrder->amount = $badOrder->badOrderItems->sum('amount');
        $badOrder->save();

        return redirect()->route('badOrders.show', $badOrder->id)->withStatus('Bad Order Item was deleted!');
    }
}
