<?php

namespace App\Http\Controllers;

use App\Models\CustomerDivision;
use Illuminate\Http\Request;

class CustomerDivisionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('customer_division.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CustomerDivision  $customerDivision
     * @return \Illuminate\Http\Response
     */
    public function show(CustomerDivision $customerDivision)
    {
        return view('customer_division.show', compact('customerDivision'));
    }
}
