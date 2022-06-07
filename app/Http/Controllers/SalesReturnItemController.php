<?php

namespace App\Http\Controllers;

use App\Models\SalesReturnItem;
use App\Models\SalesReturn;
use Illuminate\Http\Request;

class SalesReturnItemController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(SalesReturn $salesReturn)
    {
        return view('sales_return_item.create', compact('salesReturn'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SalesRetunItem  $salesRetunItem
     * @return \Illuminate\Http\Response
     */
    public function edit(SalesReturn $salesReturn, SalesReturnItem $salesReturnItem)
    {
        return view('sales_return_item.edit', compact('salesReturn', 'salesReturnItem'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SalesReturnItem  $salesRetunItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(SalesReturn $salesReturn, SalesReturnItem $salesReturnItem)
    {
        $salesReturnItem->sizes()->detach();
        $salesReturnItem->delete();

        $salesReturn->amount = $salesReturn->salesReturnItems->sum('amount');
        $salesReturn->save();

        return redirect()->route('salesReturns.show', $salesReturn->id)->withStatus('Sales Return Item was deleted!');
    }
}
