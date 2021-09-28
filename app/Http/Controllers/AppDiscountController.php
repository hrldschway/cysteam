<?php

namespace App\Http\Controllers;

use App\Enums\DiscountType;
use App\Http\Requests\AppDiscountRequest;
use App\Models\AppDiscount;
use Illuminate\Http\Request;

class AppDiscountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('app_discount.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $discountTypes = DiscountType::getValues();

        return view('app_discount.create', compact('discountTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AppDiscountRequest $request)
    {
        $appDiscounts = new AppDiscount($request->validated());

        $appDiscounts->save();

        return redirect()->route('appDiscounts.index')->withStatus('App Discount was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AppDiscount  $appDiscount
     * @return \Illuminate\Http\Response
     */
    public function show(AppDiscount $appDiscount)
    {
        return view('app_discount.show', compact('appDiscount'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AppDiscount  $appDiscount
     * @return \Illuminate\Http\Response
     */
    public function edit(AppDiscount $appDiscount)
    {
        $discountTypes = DiscountType::getValues();

        return view('app_discount.edit', compact('appDiscount', 'discountTypes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AppDiscount  $appDiscount
     * @return \Illuminate\Http\Response
     */
    public function update(AppDiscountRequest $request, AppDiscount $appDiscount)
    {
        $appDiscount->fill($request->validated());
        
        $appDiscount->save();

        return redirect()->route('appDiscounts.index')->withStatus('App Discount rate was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AppDiscount  $appDiscount
     * @return \Illuminate\Http\Response
     */
    public function destroy(AppDiscount $appDiscount)
    {
        $appDiscount->delete();

        return redirect()->route('appDiscounts.index')->withStatus('App Discount was deleted!');
    }
}
