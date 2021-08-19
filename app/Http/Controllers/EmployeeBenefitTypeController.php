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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('employee_benefit_type.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmployeeBenefitTypeRequest $request)
    {
        $employeeBenefitType = new EmployeeBenefitType($request->validated());

        $employeeBenefitType->save();

        return redirect()->route('employeeBenefitTypes.index')->withStatus('Employee Benefit Type was added!');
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\EmployeeBenefitType  $employeeBenefitType
     * @return \Illuminate\Http\Response
     */
    public function edit(EmployeeBenefitType $employeeBenefitType)
    {
        return view('employee_benefit_type.edit', compact('employeeBenefitType'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\EmployeeBenefitType  $employeeBenefitType
     * @return \Illuminate\Http\Response
     */
    public function update(EmployeeBenefitTypeRequest $request, EmployeeBenefitType $employeeBenefitType)
    {
        $employeeBenefitType->fill($request->validated());

        $employeeBenefitType->save();

        return redirect()->route('employeeBenefitTypes.index')->withStatus('Employee benefit type was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EmployeeBenefitType  $employeeBenefitType
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmployeeBenefitType $employeeBenefitType)
    {
        $employeeBenefitType->delete();

        return redirect()->route('employeeBenefitTypes.index')->withStatus('Employee benefit type was deleted!');
    }
}
