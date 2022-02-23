<?php

namespace App\Traits;

use App\Models\Payslip;
use App\Models\PayslipDeduction;
use Illuminate\Database\Eloquent\Model;

trait PayslipDeductionTrait
{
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
        $payslipDeduction->save();
    }
}