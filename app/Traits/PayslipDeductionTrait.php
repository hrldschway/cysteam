<?php

namespace App\Traits;

use App\Models\Payslip;
use App\Models\PayslipDeduction;
use Illuminate\Database\Eloquent\Model;

trait PayslipDeductionTrait
{
    use PayslipItemTrait;
    
    /**
     * Store Payslip Deduction to storage.
     *
     * @param Payslip $payslip
     * @param Model $model
     * @return void
     */
    public function addPayslipDeduction(Payslip $payslip, Model $model)
    {
        $payslipDeduction = PayslipDeduction::firstOrNew([
            'payslip_id' => $payslip->id,
            'source_id' => $model->id,
            'source_type' => get_class($model)
        ]);

        $payslipDeduction->amount = $model->employee_share_amount;
        $payslipDeduction->is_deducted = false;
        $payslipDeduction->save();
    }

    /**
     * Deduct Payslip.
     *
     * @param Payslip $payslip
     * @return void
     */
    public function deductPayslip(Payslip $payslip)
    {
        foreach ($payslip->payslipDeductions as $payslipDeduction) {
            $payslipDeduction->update([
                'is_deducted' => true,
            ]);
        }

        $deductions = $payslip->deductions;
        $salary = $payslip->amount;

        $payslip->update([
            'amount' => $salary - $deductions,
            'total_deductions' => $payslip->deductions_total,
        ]);
        
        $payroll = $payslip->payroll;
        $payroll->update([
            'amount' => $payroll->payslips->sum('amount'),
        ]);
    }

    /**
     * Generate Payslip Deductions.
     *
     * @param Payslip $payslip
     * @return void
     */
    public function generatePayslipDeductions(Payslip $payslip)
    {
        $employee = $payslip->employee;

        if ($employee->employeeBenefits->isEmpty()) {
            return;
        }

        foreach ($employee->employeeBenefits as $employeeBenefit) {
            $this->addPayslipDeduction($payslip, $employeeBenefit);
        }

        foreach ($payslip->payslipItems as $payslipItem) {
            $this->generatePayslipItemAmount($payslipItem);
        }
    }
}