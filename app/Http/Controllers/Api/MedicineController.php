<?php

namespace App\Http\Controllers\Api;

use App\Models\Medicine;
use App\Http\Resources\MedicineResourceCollection;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the medicines.
     *
     * @param  Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return response()->json(new MedicineResourceCollection(Medicine::searchMedicines($request->searchMedicine)->orderByDesc('created_at')->get()));
    }
}
