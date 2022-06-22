<?php

namespace App\Http\Controllers;

use App\Enums\Gender;
use App\Http\Requests\EmployeeRequest;
use App\Imports\DateTimeRecordImport;
use App\Imports\EmployeeImport;
use App\Models\DateTimeRecord;
use App\Models\Employee;
use App\Models\EmployeeShift;
use App\Models\Payslip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $employees = Employee::searchEmployees($request->get('search'))->paginate();

        $employees->appends(['search' => $request->get('search')]);

        return $employees->isEmpty() ? view('employee.empty') : view('employee.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $genders = Gender::getValues();

        return view('employee.create', compact('genders'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmployeeRequest $request)
    {
        $employee = new Employee($request->validated());

        if ($request->birthday) {
            $employee->birthday = Carbon::createFromFormat('m/d/Y', $request->birthday);
        }

        $employee->save();

        if ($request->from) {
            $appendedRequest = '';
            if ($request->supplierId) {
                $appendedRequest .=  '&supplierId=' . $request->supplierId;
            }
            return redirect($request->from . '?employeeId=' . $employee->id . $appendedRequest)->with(['status' => 'Employee was created!']);
        };

        return redirect()->route('employees.index')->withStatus('Employee was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Employee $employee)
    {
        $employeeJob = $employee->employeeJob;

        // $employeeSchedule = $employee->employeeSchedule;

        $employeeSchedules = $employee->employeeSchedules($request->get('searchEmployeeSchedules'))->paginate(15, ['*'], 'employee_schedule_page');

        $employeeSchedules->appends(['searchEmployeeSchedules' => $request->get('searchEmployeeSchedules')]);

        return view('employee.show', compact('employee', 'employeeJob', 'employeeSchedules'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function edit(Employee $employee)
    {
        $genders = Gender::getValues();

        return view('employee.edit', compact('employee', 'genders'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function update(EmployeeRequest $request, Employee $employee)
    {
        $employee->fill($request->validated());

        if ($request->birthday) {
            $employee->birthday = Carbon::createFromFormat('m/d/Y', $request->birthday);
        }

        $employee->save();

        return redirect()->route('employees.index')->withStatus('Employee was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')->withStatus('Employee was deleted!');
    }

    public function attachUserForm(Employee $employee)
    {
        $users = User::whereDoesntHave('employee')->orderBy('email')->get()->except(1);

        return view('employee.attach.user', compact('employee', 'users'));
    }

    public function attachUserStore(Request $request, Employee $employee)
    {
        $employee->user_id = $request->user_id;
        $employee->save();

        return redirect()->route('employees.show', $employee->id)->withStatus('User was attached!');
    }

    public function detachUser(Employee $employee)
    {
        $employee->user_id = null;
        $employee->save();

        return redirect()->route('employees.show', $employee->id)->withStatus('User was detached!');
    }

    public function employeeShifts(Request $request)
    {
        $employeeShifts = EmployeeShift::query();

        $employeeShifts->select('id')
            ->selectRaw('title as text');

        if ($request->search) {
            $employeeShifts->where('title', 'LIKE', '%' . $request->search . '%');
        }

        $employeeShifts = $employeeShifts->paginate(5);

        return response()->json([
            'results' => $employeeShifts->items(),
            'hasMorePages' => $employeeShifts->hasMorePages()
        ]);
    }


    /**
     * Show the form for importing dtr.
     *
     * @return void
     */
    public function importForm(Employee $employee, DateTimeRecord $dateTimeRecord)
    {
        return view('date_time_record.import', compact('employee', 'dateTimeRecord'));
    }

    /**
     * Import the value of excel file to the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    public function import(Request $request, Employee $employee)
    {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new DateTimeRecordImport($employee->id))->import($request->file('file'));

        return redirect()->route('employees.dateTimeRecord', $employee->id)->withStatus('Employee DTR was imported!');
    }

    public function employeeImportForm()
    {
        return view('employee.import');
    }

    public function employeeImport(Request $request)
    {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new EmployeeImport)->import($request->file('file'));

        return redirect()->route('employees.index')->withStatus('Employees was imported!');
    }

    public function dateTimeRecord(Employee $employee)
    {
        return view('employee.dtr', compact('employee'));
    }

    public function getCashAdvanceTransactions(Request $request, Employee $employee, $payslipId = null)
    {
        if($employee->cashAdvance()->doesntExist()) {
            return response()->json(['results' => [], 'hasMorePages' => false]);
        }
        $cashAdvanceTransactions = $employee->cashAdvance->cashAdvanceTransactions()
            ->select('id')
            ->selectRaw("CONCAT(IFNULL(description, ''), IF(amount IS NULL, '',CONCAT(' (', amount , ')'))) as text");
        if ($request->cash_advance_transaction_id) {
            $cashAdvanceTransactions = $cashAdvanceTransactions->where('id', $request->cash_advance_transaction_id);
        } else {
            $payslip = Payslip::find($payslipId);
            if ($payslip) {
                $usedCashAdvanceTransactionIds = $payslip->cashAdvanceTransactions()->pluck('cash_advance_transactions.id');
                $cashAdvanceTransactions = $cashAdvanceTransactions->whereNotIn('cash_advance_transactions.id', $usedCashAdvanceTransactionIds);
            }
            if ($request->search) {
                $cashAdvanceTransactions = $cashAdvanceTransactions->where('amount', 'LIKE', '%' . $request->search . '%');
            }
        }
        $cashAdvanceTransactions = $cashAdvanceTransactions->simplePaginate(5);

        return response()->json([
            'results' => $cashAdvanceTransactions->items(),
            'hasMorePages' => $cashAdvanceTransactions->hasMorePages()
        ]);
    }
}
