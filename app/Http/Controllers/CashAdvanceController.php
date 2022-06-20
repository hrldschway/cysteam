<?php

namespace App\Http\Controllers;

use App\Models\CashAdvance;
use App\Models\Employee;
use App\Models\Payslip;
use Illuminate\Http\Request;

class CashAdvanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('cash_advance.index');
    }

     /**
     * Display the specified resource.
     *
     * @param  \App\Models\CashAdvance  $cashAdvance
     * @return \Illuminate\Http\Response
     */
    public function show(CashAdvance $cashAdvance)
    {
        return view('cash_advance.show', compact('cashAdvance'));
    }

    /**
     * Get employees for select options.
     *
     * @param Request $request
     * @return void
     */
    public function employees(Request $request)
    {
        $employees = Employee::query();

        $employees->select('id')
            ->selectRaw("CONCAT(first_name, ' ', last_name) as text");

        if ($request->search) {
            $employees->where('first_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('last_name', 'LIKE', '%' . $request->search . '%');
        }
        
        $employees = $employees->simplePaginate(5);

        return response()->json([
            'results' => $employees->items(),
            'hasMorePages' => $employees->hasMorePages()
        ]);
    }

    /**
     * Get payslips for select options.
     *
     * @param Request $request
     * @return void
     */
    public function payslips(Request $request)
    {
        $payslips = Payslip::query();

        $payslips->select('payslips.id')
            ->selectRaw("CONCAT(
                payrolls.name, ' - ',
                employees.first_name, ' ', employees.last_name,
                ' (Amount: ', payslips.amount, ')'
            ) as text")
            ->join('payrolls', 'payrolls.id', '=', 'payslips.payroll_id')
            ->join('employees', 'employees.id', '=', 'payslips.employee_id');

        if ($request->search) {
            $payslips->where(function ($query) use ($request) {
                $query->where('payrolls.name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('employees.first_name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('employees.last_name', 'LIKE', '%' . $request->search . '%');
            });
        }

        if ($request->employeeId) {
            $payslips->where('payslips.employee_id', $request->employeeId);
        }

        $payslips = $payslips->orderBy('payrolls.name')->simplePaginate(5);

        return response()->json([
            'results' => $payslips->items(),
            'hasMorePages' => $payslips->hasMorePages()
        ]);
    }
}
