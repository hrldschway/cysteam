<?php

namespace App\Http\Controllers;

use App\Enums\CompanyDetailType;
use App\Enums\ModeOfPayment;
use App\Http\Requests\PayrollRequest;
use App\Models\CompanyDetail;
use App\Models\Disbursement;
use App\Models\EmployeeBenefit;
use App\Models\EmployeeBenefitType;
use App\Models\EmployeeDeduction;
use App\Models\EmployeeLoan;
use App\Models\EmployeeLoanPayment;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\Payroll;
use App\Models\Payslip;
use App\Models\PayslipDeductionType;
use App\Traits\PayableTransactionTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
        $totalPayrollOfheYear = Payroll::where('is_submitted', true)
            ->whereYear('created_at', Carbon::now())
            ->sum('amount');

        $lastMonthPayroll = Payroll::where('is_submitted', true)
            ->whereMonth('created_at', Carbon::now()->subMonth())->sum('amount');

        $employeeBenefitTypes = EmployeeBenefitType::selectRaw("
                employee_benefit_types.id,
                employee_benefit_types.name,
                employee_benefit_types.description,
                SUM(employee_benefits.employee_share_amount) as total_employee_share_amount,
                SUM(employee_benefits.employer_share_amount) as total_employer_share_amount
            ")->join('employee_benefits', 'employee_benefits.employee_benefit_type_id', '=', 'employee_benefit_types.id')
            ->join('payslip_deductions', function($query) {
                $query->on('payslip_deductions.source_id', '=', 'employee_benefits.id')
                    ->where('source_type', EmployeeBenefit::class);
            })->join('payslips', 'payslips.id' , '=', 'payslip_deductions.payslip_id')
            ->join('payrolls', function ($query) {
                $query->on('payrolls.id', '=', 'payslips.payroll_id')
                    ->whereYear('payrolls.created_at', Carbon::now())
                    ->where('is_submitted', true);
            })->groupBy(
                'employee_benefit_types.id',
                'employee_benefit_types.name',
                'employee_benefit_types.description'
            )->get();

        return view('payroll.index', compact('totalPayrollOfheYear', 'lastMonthPayroll', 'employeeBenefitTypes'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Payroll  $payroll
     * @return \Illuminate\Http\Response
     */
    public function show(Payroll $payroll)
    {
        $isNotDeductedCount = $payroll->payslips()->whereHas('payslipDeductions', function ($query) {
            $query->where('is_deducted', false);
        })->count();

        return view('payroll.show', compact('payroll', 'isNotDeductedCount'));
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
        $companyDetail = CompanyDetail::where('type', CompanyDetailType::NAME)->first();

        if (!$companyDetail) {
            return redirect()->route('payrolls.show', $payroll->id)->withError("Company name not set! Please set company name on Company Details.");
        }

        try {
            DB::beginTransaction();

            $this->generatePayable($companyDetail, $payroll);
            $this->generateEmployeeBenefitTypePayable($payroll);
            $this->generatePayslipDeductionTypePayable($payroll);
            $this->loanPayment($payroll);

            $payroll->is_submitted = true;
            $payroll->save();

            DB::commit();
            
            return redirect()->route('payrolls.show', $payroll->id)->withStatus('Payroll was submitted!');
        } catch (\Throwable $th) {
            DB::rollBack();
            
            return redirect()->route('payrolls.show', $payroll->id)->withError('Something went wrong. Failed to submit payroll to payables.');
        }
    }

    private function generatePayslipDeductionTypePayable(Payroll $payroll)
    {
        $payslipDeductionTypes = PayslipDeductionType::selectRaw('
                payslip_deduction_types.id,
                payslip_deduction_types.name,
                SUM(payslip_deductions.amount) as total_amount
            ')->join('employee_deductions', 'employee_deductions.payslip_deduction_type_id', '=', 'payslip_deduction_types.id')
            ->join('payslip_deductions', function ($query) {
                $query->on('payslip_deductions.source_id', '=', 'employee_deductions.id')
                    ->where('payslip_deductions.source_type', EmployeeDeduction::class);
            })->join('payslips', 'payslips.id', '=', 'payslip_deductions.payslip_id')
            ->join('payrolls', function ($query) use ($payroll) {
                $query->on('payrolls.id', '=', 'payslips.payroll_id')
                ->where('payrolls.id', $payroll->id);
            })->groupBy(
                'payslip_deduction_types.id',
                'payslip_deduction_types.name',
            )->get();

        // dd($payslipDeductionTypes);

        foreach ($payslipDeductionTypes as $payslipDeductionType) {
            $payable = Payable::firstOrNew([
                'partner_type' => get_class($payslipDeductionType),
                'partner_id' => $payslipDeductionType->id,
            ]);

            $payable->balance = $payable->balance ?? 0;
            $payable->last_payment = $payable->last_payment ?? 0;
            $payable->last_payment_at = $payable->last_payment_at ?? null;
            $payable->save();

            $this->createPayableTransaction($payroll, $payable->id, $payslipDeductionType->total_amount, 'add', null, null, null);
        }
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

        $this->createPayableTransaction($source, $payable->id, $source->amount, 'add', null, null, null);
    }

    /**
     * Generate Payables for Employee Benefit Types.
     *
     * @param Payroll $payroll
     * @return void
     */
    private function generateEmployeeBenefitTypePayable(Payroll $payroll)
    {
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
    }

    /**
     * Generate disbursement and employee loan payment.
     *
     * @param Payroll $payroll
     * @return void
     */
    private function loanPayment(Payroll $payroll)
    {
        foreach ($payroll->payslips as $payslip) {
            if ($payslip->payslipEmployeeLoans->isEmpty()) {
                continue;
            }
            
            foreach ($payslip->payslipEmployeeLoans as $payslipEmployeeLoan) {
                $employeeLoan = $payslipEmployeeLoan->employeeLoan;
                $employee = $employeeLoan->employee;

                $payableTransaction = PayableTransaction::where('source_type', EmployeeLoan::class)
                    ->where('source_id', $employeeLoan->id)
                    ->first();

                $disbursement = new Disbursement();
                $disbursement->partner_type = get_class($employee);
                $disbursement->partner_id = $employee->id;
                $disbursement->user_id = Auth::user()->id;
                $disbursement->payable_transaction_id = $payableTransaction->id;
                $disbursement->mode_of_payment = ModeOfPayment::CASH;
                $disbursement->amount = $payslipEmployeeLoan->amount;
                $disbursement->save();

                $payableTransaction->balance -= $payslipEmployeeLoan->amount;
                $payableTransaction->save();

                $this->createPayableTransaction($disbursement, $payableTransaction->payable->id, $disbursement->amount, 'payment', null, null, $payableTransaction->id);
                
                $employeeLoanPayment = new EmployeeLoanPayment();
                $employeeLoanPayment->employee_loan_id = $employeeLoan->id;
                $employeeLoanPayment->payslip_id = $payslip->id;
                $employeeLoanPayment->amount = $disbursement->amount;
                $employeeLoanPayment->save();

                $employeeLoan->balance -= $employeeLoanPayment->amount;
                $employeeLoan->save();
            }
        }
    }

    public function payrollPrint(Payroll $payroll, Payslip $payslip)
    {
        $totalNetPay = $payslip->where('payroll_id', $payroll->id)->sum('amount');
        $totalDeductions = $payslip->where('payroll_id', $payroll->id)->sum('total_deductions');
        $totalGrossPay = $payslip->where('payroll_id', $payroll->id)->sum('gross_pay');

        $employeeBenefitTypes = EmployeeBenefitType::selectRaw("
                employee_benefit_types.id,
                employee_benefit_types.name,
                employee_benefit_types.description,
                SUM(employee_benefits.employee_share_amount) as total_employee_share_amount,
                SUM(employee_benefits.employer_share_amount) as total_employer_share_amount
            ")->join('employee_benefits', 'employee_benefits.employee_benefit_type_id', '=', 'employee_benefit_types.id')
            ->join('payslip_deductions', function($query) {
                $query->on('payslip_deductions.source_id', '=', 'employee_benefits.id')
                    ->where('source_type', EmployeeBenefit::class);
            })->join('payslips', 'payslips.id', '=' ,'payslip_deductions.payslip_id')
            ->join('payrolls', function ($query) use ($payroll) {
                $query->on('payrolls.id', '=', 'payslips.payroll_id')
                    ->where('payrolls.id', $payroll->id);
            })
            ->groupBy(
                'employee_benefit_types.id',
                'employee_benefit_types.name',
                'employee_benefit_types.description'
            )->get();

        $payslipDeductionTypes = PayslipDeductionType::selectRaw('SUM(employee_deductions.amount) as amount')
            ->selectRaw("
                payslip_deduction_types.id,
                payslip_deduction_types.name
            ")->join('employee_deductions', 'employee_deductions.payslip_deduction_type_id', '=', 'payslip_deduction_types.id')
            ->join('payslip_deductions', function($query) {
                $query->on('payslip_deductions.source_id', '=', 'employee_deductions.id')
                    ->where('source_type', EmployeeDeduction::class);
            })->join('payslips', 'payslips.id', '=' ,'payslip_deductions.payslip_id')
            ->join('payrolls', function ($query) use ($payroll) {
                $query->on('payrolls.id', '=', 'payslips.payroll_id')
                    ->where('payrolls.id', $payroll->id);
            })->groupBy(
                'payslip_deduction_types.id',
                'payslip_deduction_types.name'
            )->get();

        return view('payroll.print', compact('payroll', 'payslip', 'totalNetPay', 'totalDeductions', 'totalGrossPay', 'employeeBenefitTypes', 'payslipDeductionTypes'));
    }
}
