<?php

namespace App\Http\Controllers;

use App\Models\GeneralInventory;
use Illuminate\Http\Request;

class GeneralInventoryController extends Controller
{
    public function index() {
        $generalInventories = GeneralInventory::all();
        
        return $generalInventories->isEmpty() ? view('generalInventory.empty') : view('generalInventory.index');
    }
}