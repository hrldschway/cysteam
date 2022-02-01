<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeBenefitTypeRequest;
use App\Models\EmployeeBenefitType;
use Illuminate\Http\Request;

class EmployeeBenefitTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $employeeBenefitTypes = EmployeeBenefitType::searchEmployeeBenefitTypes($request->get('search'))->paginate();

        $employeeBenefitTypes->appends(['search' => $request->get('search')]);

        return view('employee_benefit_type.index', compact('employeeBenefitTypes'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EmployeeBenefitType  $employeeBenefitType
     * @return \Illuminate\Http\Response
     */
    public function show(EmployeeBenefitType $employeeBenefitType)
    {
        return view('employee_benefit_type.show', compact('employeeBenefitType'));
    }
}
