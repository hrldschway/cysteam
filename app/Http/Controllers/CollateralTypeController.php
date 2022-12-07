<?php

namespace App\Http\Controllers;

use App\Models\CollateralType;
use Illuminate\Http\Request;

class CollateralTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('collateral_type.index');
    }
}
