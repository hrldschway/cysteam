<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayslipRequest;
use App\Http\Resources\PayslipItemHolidayResource;
use App\Models\Employee;
use App\Models\EmployeeBenefit;
use App\Models\EmployeeShiftHoliday;
use App\Models\Payroll;
use App\Models\Payslip;
use Illuminate\Http\Request;
use App\Traits\AttachTrait;
use App\Traits\PayslipDeductionTrait;
use App\Traits\PayslipItemTrait;

class PayslipController extends Controller
{
    use AttachTrait, PayslipItemTrait, PayslipDeductionTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Payroll $payroll)
    {
        $employees = Employee::all('id', 'first_name', 'last_name');

        return view('payslip.create', compact('payroll','employees'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PayslipRequest $request, Payroll $payroll)
    {
        $payslip = new Payslip($request->validated());
        $payslip->save();

        $this->generatePayslipItems($payslip);
        $this->generatePayslipDeductions($payslip);

        return redirect()->route('payslips.show', [$payroll->id, $payslip->id])->withStatus('Payslip was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Payslip  $payslip
     * @return \Illuminate\Http\Response
     */
    public function show(Payroll $payroll, Payslip $payslip)
    {
        $employeeBenefitOptions = EmployeeBenefit::where('employee_id', $payslip->employee->id)->get();
        
        $employeeBenefits = $payslip->employeeBenefits()->paginate(15, ['*'], 'employee_benefits_page');

        return view('payslip.show', compact('payslip', 'payroll', 'employeeBenefitOptions', 'employeeBenefits'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Payslip  $payslip
     * @return \Illuminate\Http\Response
     */
    public function edit(Payroll $payroll, Payslip $payslip)
    {
        $employees = Employee::all('id', 'first_name', 'last_name');

        return view('payslip.edit', compact('payslip','payroll', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Payslip  $payslip
     * @return \Illuminate\Http\Response
     */
    public function update(Payroll $payroll, PayslipRequest $request, Payslip $payslip, Employee $employee)
    {
        $payslip->fill($request->validated());
        $payslip->save();

        return redirect()->route('payrolls.show', $payroll->id)->withStatus('Payslip was updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Payslip  $payslip
     * @return \Illuminate\Http\Response
     */
    public function destroy(Payroll $payroll, Payslip $payslip)
    {
        $payslip->delete();

        return redirect()->route('payrolls.show', $payroll->id)->withStatus('Payslip was deleted!');
    }

    public function attachEmployeeBenefitStore(Request $request, Payroll $payroll, Payslip $payslip)
    {
        if($request->employee_benefit_id && $payslip->employeeBenefits()->where('id', $request->employee_benefit_id)->doesntExist()) {
            $payslip->employeeBenefits()->attach($request->employee_benefit_id);
            $this->attach($request, $payslip, 'employeeBenefit', 'multiple');

            return redirect()->route('payslips.show', [$payroll->id, $payslip->id])->withStatus('Employee benefit was attached to Payslip!');
        }

        return redirect()->route('payslips.show', [$payroll->id, $payslip->id])->withStatus('Employee benefit was already attached!');
    }

    public function detachEmployeeBenefit(Payroll $payroll, Payslip $payslip, EmployeeBenefit $employeeBenefit)
    {
        $payslip->employeeBenefits()->detach($employeeBenefit->id);

        return redirect()->route('payslips.show', [$payroll->id, $payslip->id])
            ->withStatus('Employee Benefit  was detached to the Payslip!');
    }

    public function getHolidays(Request $request)
    {
        $holidays = EmployeeShiftHoliday::query();

        $holidays->select('id', 'title as text')
            ->where('title', 'LIKE', '%' . $request->search . '%');

        $holidays = $holidays->orderBy('title')->simplePaginate(5);

        return response()->json([
            'results' => PayslipItemHolidayResource::collection($holidays),
            'hasMorePages' => $holidays->hasMorePages()
        ]);
    }
}
