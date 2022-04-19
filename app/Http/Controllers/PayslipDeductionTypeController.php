<?php

namespace App\Http\Controllers;

use App\Models\PayslipDeductionType;
use Illuminate\Http\Request;

class PayslipDeductionTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('payslip_deduction_type.index');
    }

    public function getPayslipDeductionTypes(Request $request)
    {
        $payslipDeductionTypes = PayslipDeductionType::query();
        
        $payslipDeductionTypes->select('id')
            ->selectRaw("name as text");

        if ($request->search) {
            $payslipDeductionTypes->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $payslipDeductionTypes = $payslipDeductionTypes->simplePaginate(5);

        return response()->json([
            'results' => $payslipDeductionTypes->items(),
            'hasMorePages' => $payslipDeductionTypes->hasMorePages()
        ]);
    }
}
