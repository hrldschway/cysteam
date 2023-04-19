<?php

namespace App\Http\Controllers;

class ComparativeSalesController extends Controller
{
    public function index()
    {
        return view('comparative_sales.comparative_sales');
    }

    public function items()
    {
        return view('comparative_sales.items');
    }

    public function customers()
    {
        return view('comparative_sales.customers');
    }
}
