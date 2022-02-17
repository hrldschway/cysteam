<?php

namespace App\Http\Controllers;

use App\Enums\EmployeeStatus;
use App\Http\Requests\EmployeeJobRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeJob;
use App\Models\EmployeeRate;
use App\Traits\PayslipItemTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EmployeeJobController extends Controller
{
    use PayslipItemTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $employeeJobs = EmployeeJob::searchEmployeeJobs($request->get('search'))->paginate();

        $employeeJobs->appends(['search' => $request->get('search')]);

        return view('employee_job.index', compact('employeeJobs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Employee $employee)
    {
        // $employees = Employee::all('id', 'first_name', 'last_name');

        $departments = Department::all('id', 'name');

        $employeeRates = EmployeeRate::all('id', 'name');

        $employeeStatus = EmployeeStatus::getValues();

        return view('employee_job.create', compact('employee', 'departments', 'employeeRates', 'employeeStatus'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmployeeJobRequest $request, Employee $employee)
    {
        $employeeJob = new EmployeeJob($request->validated());

        $employeeJob->date_of_joining = Carbon::createFromFormat('m/d/Y', $request->date_of_joining);

        $employeeJob->save();

        return redirect()->route('employees.show', $employee->id)->withStatus('Employee Job was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EmployeeJob  $employeeJob
     * @return \Illuminate\Http\Response
     */
    public function show(Employee $employee, EmployeeJob $employeeJob)
    {
        return view('employee_job.show', compact('employeeJob', 'employee'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\EmployeeJob  $employeeJob
     * @return \Illuminate\Http\Response
     */
    public function edit(Employee $employee, EmployeeJob $employeeJob)
    {
        $departments = Department::all('id', 'name');

        $employeeRates = EmployeeRate::all('id', 'name');

        $employeeStatus = EmployeeStatus::getValues();

        return view('employee_job.edit', compact('employeeJob', 'employee', 'departments', 'employeeRates', 'employeeStatus'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\EmployeeJob  $employeeJob
     * @return \Illuminate\Http\Response
     */
    public function update(EmployeeJobRequest $request, Employee $employee, EmployeeJob $employeeJob)
    {
        $employeeJob->fill($request->validated());
        
        $employeeJob->date_of_joining = Carbon::createFromFormat('m/d/Y', $request->date_of_joining);

        $employeeJob->save();

        $payslips = $employee->payslips()->where('is_done', false)->get();
        if ($employee->payslips->isNotEmpty()) {
            foreach ($payslips as $payslip) {
                if ($payslip->payslipItems->isNotEmpty()) {
                    foreach($payslip->payslipItems as $payslipItem) {
                        $this->generatePayslipItemAmount($payslipItem);
                    }
                }
            }
        }

        return redirect()->route('employees.show', $employee->id)->withStatus('The Employee Job was updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EmployeeJob  $employeeJob
     * @return \Illuminate\Http\Response
     */
    public function destroy(Employee $employee, EmployeeJob $employeeJob)
    {
        $employeeJob->delete();

        return redirect()->route('employees.show', $employee->id)->withStatus('Employee Job was deleted!');
    }
}
