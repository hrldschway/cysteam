<?php

namespace App\Http\Controllers;

use App\Models\Overtime;
use Illuminate\Http\Request;

class OvertimeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('overtime.index');
    }

    public function getPayslipItemOvertimes(Request $request)
    {
        $overtimes = Overtime::query();

        $overtimes->select('id', 'title as text')
            ->where('title', 'LIKE', '%' . $request->search . '%');

        $overtimes = $overtimes->orderBy('title')->simplePaginate(5);

        return response()->json([
            'results' => $overtimes->items(),
            'hasMorePages' => $overtimes->hasMorePages()
        ]);
    }
}
