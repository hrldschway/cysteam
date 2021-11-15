<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeShiftRequest;
use App\Models\EmployeeShift;
use Illuminate\Http\Request;

class EmployeeShiftController extends Controller
{
    public function index(Request $request)
    {
        return view('employee_shift.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('employee_shift.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmployeeShiftRequest $request)
    {
        $employeeShift = new EmployeeShift($request->validated());

        $employeeShift->save();

        return redirect()->route('employeeShifts.show', $employeeShift->id)->withStatus('Employee Shift was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EmployeeShift  $employeeShifts
     * @return \Illuminate\Http\Response
     */
    public function show(EmployeeShift $employeeShift)
    {
        return view('employee_shift.show', compact('employeeShift'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\EmployeeShift  $employeeRates
     * @return \Illuminate\Http\Response
     */
    public function edit(EmployeeShift $employeeShift)
    {
        return view('employee_shift.edit', compact('employeeShift'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\EmployeeShift  $employeeShifts
     * @return \Illuminate\Http\Response
     */
    public function update(EmployeeShiftRequest $request, EmployeeShift $employeeShift)
    {
        $employeeShift->fill($request->validated());
        
        $employeeShift->save();

        return redirect()->route('employeeShifts.index')->withStatus('Employee Shift was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EmployeeShift  $employeeShifts
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmployeeShift $employeeShift)
    {
        $employeeShift->delete();

        return redirect()->route('employeeShifts.index')->withStatus('Employee Shift was deleted!');
    }
}
