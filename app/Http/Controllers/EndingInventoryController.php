<?php

namespace App\Http\Controllers;

use App\Models\GeneralInventory;
use Illuminate\Http\Request;

class EndingInventoryController extends Controller
{
    public function index()
    {
        return view('endingInventory.index');
    }
}
