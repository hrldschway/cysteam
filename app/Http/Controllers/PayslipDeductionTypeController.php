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
}
