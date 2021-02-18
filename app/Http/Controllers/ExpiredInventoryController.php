<?php

namespace App\Http\Controllers;

use App\Models\ExpiredInventory;
use App\Models\Item;
use Illuminate\Http\Request;

class ExpiredInventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'desc');

        $expiredInventories = ExpiredInventory::orderBy('quantity', $sort)->expiredInventoriesGroupByItem($request->get('searchExpiredInventory'))->paginate(15);

        $expiredInventories->appends(['searchExpiredInventory' => $request->get('searchExpiredInventory'), 'sort' => $sort]);

        return view('expired_inventory.index', compact('expiredInventories'));
    }

    public function item(Request $request, Item $item)
    {
        $expiredInventories = $item->expiredInventories()->relatedExpiredInventoriesOfItem($request->get('searchExpiredInventory'))->paginate(15);

        $expiredInventories->appends(['searchExpiredInventory' => $request->get('searchExpiredInventory')]);

        return view('expired_inventory.item', compact('item', 'expiredInventories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ExpiredInventory  $expiredInventory
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, ExpiredInventory $expiredInventory)
    {
        return view('expired_inventory.show', compact('expiredInventory'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ExpiredInventory  $expiredInventory
     * @return \Illuminate\Http\Response
     */
    public function edit(ExpiredInventory $expiredInventory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ExpiredInventory  $expiredInventory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ExpiredInventory $expiredInventory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ExpiredInventory  $expiredInventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(ExpiredInventory $expiredInventory)
    {
        //
    }
}
