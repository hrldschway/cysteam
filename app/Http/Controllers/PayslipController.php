<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayslipRequest;
use App\Models\Employee;
use App\Models\EmployeeBenefit;
use App\Models\Payroll;
use App\Models\Payslip;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Traits\AttachTrait;

class PayslipController extends Controller
{
    use AttachTrait;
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
        $payslip->start_at = Carbon::createFromFormat('m/d/Y', $request->start_at);
        $payslip->end_at = Carbon::createFromFormat('m/d/Y', $request->end_at);
        $payslip->save();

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
        $attachedEmployeeBenefits = $payslip->employeeBenefits()->pluck('id');

        $employeeBenefitOptions = EmployeeBenefit::where('employee_id', $payslip->employee->id)
            ->whereNotIn('id', $attachedEmployeeBenefits)->get();
        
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
        // $employees = Employee::all('id', 'first_name', 'last_name');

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
        $payslip->start_at = Carbon::createFromFormat('m/d/Y', $request->start_at);
        $payslip->end_at = Carbon::createFromFormat('m/d/Y', $request->end_at);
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
        if($request->employee_benefit_id) {
            $payslip->employeeBenefits()->attach($request->employee_benefit_id);
            $this->attach($request, $payslip, 'employeeBenefit', 'multiple');

            return redirect()->route(($request->submit === 'Add' ? 'payslips.show' : 'payslips.attachEmployeeBenefit'), 
                [$payroll->id, $payslip->id], compact('payroll', 'payslip'))
                ->withStatus('Employee benefit was attached to Payslip!');

        }
    }

    public function detachEmployeeBenefit(Payroll $payroll, Payslip $payslip, EmployeeBenefit $employeeBenefit)
    {
        $payslip->employeeBenefits()->detach($employeeBenefit->id);

        return redirect()->route('payslips.show', [$payroll->id, $payslip->id])
            ->withStatus('Employee Benefit  was detached to the Payslip!');
    }
}
