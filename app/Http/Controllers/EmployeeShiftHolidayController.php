<?php

namespace App\Http\Controllers;

use App\Models\EmployeeShiftHoliday;
use Illuminate\Http\Request;

class EmployeeShiftHolidayController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('employee_shift_holiday.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EmployeeShiftHoliday  $employeeShiftHoliday
     * @return \Illuminate\Http\Response
     */
    public function show(EmployeeShiftHoliday $employeeShiftHoliday)
    {
        return view('employee_shift_holiday.show', compact('employeeShiftHoliday'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EmployeeShiftHoliday  $employeeShiftHoliday
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmployeeShiftHoliday $employeeShiftHoliday)
    {
        $employeeShiftHoliday->delete();

        return redirect()->route('employeeShifts.index')->withStatus('Employee Shift was deleted!');
    }
}
