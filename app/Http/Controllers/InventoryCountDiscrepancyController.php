<?php

namespace App\Http\Controllers;

use App\Enums\GeneralInventoryType;
use App\Models\InventoryCountDiscrepancy;
use Illuminate\Http\Request;
use App\Traits\GeneralInventorable;

class InventoryCountDiscrepancyController extends Controller
{
    use GeneralInventorable;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return  view('inventory_count_discrepancy.index');
    }
}
