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
