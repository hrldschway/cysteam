<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayrollRequest;
use App\Models\EmployeeBenefit;
use App\Models\EmployeeBenefitType;
use App\Models\Payable;
use App\Models\Payroll;
use App\Traits\PayableTransactionTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    use PayableTransactionTrait;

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

    /**
     * Submit Payroll
     *
     * @param Payroll $payroll
     * @return void
     */
    public function submit(Payroll $payroll)
    {
        foreach ($payroll->payslips as $payslip) {
            $employee = $payslip->employee;
            $this->generatePayable($employee, $payslip);
        }

        $employeeBenefitTypes = EmployeeBenefitType::selectRaw('
                employee_benefit_types.id,
                employee_benefit_types.name,
                SUM(employee_benefits.employee_share_amount) as total_employee_share_amount,
                SUM(employee_benefits.employer_share_amount) as total_employer_share_amount
            ')->join('employee_benefits', 'employee_benefits.employee_benefit_type_id', '=' ,'employee_benefit_types.id')
            ->join('payslip_deductions', function ($query) {
                $query->on('payslip_deductions.source_id', '=', 'employee_benefits.id')
                    ->where('source_type', EmployeeBenefit::class);
            })->join('payslips', 'payslips.id', '=' ,'payslip_deductions.payslip_id')
            ->join('payrolls', function ($query) use ($payroll) {
                $query->on('payrolls.id', '=', 'payslips.payroll_id')
                    ->where('payrolls.id', $payroll->id);
            })->groupBy(
                'employee_benefit_types.id',
                'employee_benefit_types.name',
            )->get();

        foreach ($employeeBenefitTypes as $employeeBenefitType) {
            $payable = Payable::firstOrNew([
                'partner_type' => get_class($employeeBenefitType),
                'partner_id' => $employeeBenefitType->id,
            ]);

            $payable->balance = $payable->balance ?? 0;
            $payable->last_payment = $payable->last_payment ?? 0;
            $payable->last_payment_at = $payable->last_payment_at ?? null;
            $payable->save();

            $amount = $employeeBenefitType->total_employee_share_amount + $employeeBenefitType->total_employer_share_amount;

            $this->createPayableTransaction($payroll, $payable->id, $amount, 'add', null, null, null);
        }

        $payroll->is_submitted = true;
        $payroll->save();

        return redirect()->route('payrolls.show', $payroll->id)->withStatus('Payroll was submitted!');
    }

    /**
     * Generate Payable.
     *
     * @param Model $partner
     * @param Model $source
     * @return void
     */
    private function generatePayable(Model $partner, Model $source)
    {
        $payable = Payable::firstOrNew([
            'partner_type' => get_class($partner),
            'partner_id' => $partner->id,
        ]);

        $payable->balance = $payable->balance ?? 0;
        $payable->last_payment = $payable->last_payment ?? 0;
        $payable->last_payment_at = $payable->last_payment_at ?? null;
        $payable->save();

        $amount = $source->amount;

        if ($payable->partner_type == EmployeeBenefitType::class) {
            $employeeBenefit = EmployeeBenefit::find($source->source_id);
            $amount = $employeeBenefit->employee_share_amount + $employeeBenefit->employer_share_amount;
        }

        $this->createPayableTransaction($source, $payable->id, $amount, 'add', null, null, null);
    }
}
