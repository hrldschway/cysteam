<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GeneralInventoryController extends Controller
{
    public function index() {
        return view('generalInventory.index');
    }
}