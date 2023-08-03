<?php

namespace App\Http\Controllers;

class ReceiptController extends Controller
{
    public function index()
    {
        return view('receipt.index');
    }
}
