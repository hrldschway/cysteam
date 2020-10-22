<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;

class PointOfSaleController extends Controller
{
    public function index()
    {
        $medicines = Medicine::paginate(15);
        return view('point_of_sale.index', compact('medicines'));
    }
}
