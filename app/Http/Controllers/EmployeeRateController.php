<?php

namespace App\Http\Controllers;

use App\Enums\EmployeeType;
use App\Enums\PayType;
use App\Http\Requests\EmployeeRateRequest;
use App\Models\EmployeeRate;
use Illuminate\Http\Request;

class EmployeeRateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $employeeRates = EmployeeRate::searchEmployeeRates($request->get('search'))->paginate();

        $employeeRates->appends(['search' => $request->get('search')]);

        return view('employee_rate.index', compact('employeeRates'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $employeeTypes = EmployeeType::getValues();

        $payTypes = PayType::getValues();

        return view('employee_rate.create', compact('employeeTypes', 'payTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmployeeRateRequest $request)
    {
        $employeeRate = new EmployeeRate($request->validated());

        $employeeRate->save();

        return redirect()->route('employeeRates.show', $employeeRate->id)->withStatus('Employee rate was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EmployeeRate  $employeeRates
     * @return \Illuminate\Http\Response
     */
    public function show(EmployeeRate $employeeRate)
    {
        return view('employee_rate.show', compact('employeeRate'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\EmployeeRate  $employeeRates
     * @return \Illuminate\Http\Response
     */
    public function edit(EmployeeRate $employeeRate)
    {
        $employeeTypes = EmployeeType::getValues();

        $payTypes = PayType::getValues();

        return view('employee_rate.edit', compact('employeeRate','employeeTypes', 'payTypes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\EmployeeRate  $employeeRates
     * @return \Illuminate\Http\Response
     */
    public function update(EmployeeRateRequest $request, EmployeeRate $employeeRate)
    {
        $employeeRate->fill($request->validated());
        
        $employeeRate->save();

        return redirect()->route('employeeRates.index')->withStatus('Employee rate was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EmployeeRate  $employeeRates
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmployeeRate $employeeRate)
    {
        $employeeRate->delete();

        return redirect()->route('employeeRates.index')->withStatus('Employee rate was deleted!');
    }
}
