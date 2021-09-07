<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayrollRequest;
use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('payroll.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $employees = Employee::all('id', 'first_name', 'last_name');

        return view('payroll.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PayrollRequest $request)
    {
        $payroll = new Payroll($request->validated());

        $payroll->save();

        return redirect()->route('payrolls.index')->withStatus('Payroll was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Payroll  $payroll
     * @return \Illuminate\Http\Response
     */
    public function show(Payroll $payroll)
    {
        return view('payroll.show', compact('payroll'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Payroll  $payroll
     * @return \Illuminate\Http\Response
     */
    public function edit(Payroll $payroll)
    {
        $employees = Employee::all('id', 'first_name', 'last_name');

        return view('payroll.edit', compact('payroll', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Payroll  $payroll
     * @return \Illuminate\Http\Response
     */
    public function update(PayrollRequest $request, Payroll $payroll, Employee $employee)
    {
        $payroll->fill($request->validated())->save();

        return redirect()->route('payrolls.show', compact('payroll','employee'))->withStatus('The Payroll was updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Payroll  $payroll
     * @return \Illuminate\Http\Response
     */
    public function destroy(Payroll $payroll)
    {
        $payroll->delete();

        return redirect()->route('payrolls.index')->withStatus('Payroll was deleted!');
    }

    public function submit(Payroll $payroll)
    {
        $payroll->is_submitted = true;
        $payroll->save();

        return redirect()->route('payrolls.show', $payroll->id)->withStatus('Payroll was submitted!');
    }
}
