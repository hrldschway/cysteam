<?php

namespace App\Http\Controllers;

use App\Models\GeneralInventory;
use Illuminate\Http\Request;

class GeneralInventoryController extends Controller
{
  public function index(Request $request)
  {
    $hasGeneralInventory = GeneralInventory::exists();

    return view('generalInventory.index', compact('hasGeneralInventory'));
  }
}
