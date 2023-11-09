<?php

namespace App\Http\Controllers;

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
}
