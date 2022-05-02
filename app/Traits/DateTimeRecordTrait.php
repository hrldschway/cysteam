<?php

namespace App\Traits;

use App\Enums\PayslipItemDtrState;
use App\Models\Employee;
use App\Models\PayslipItem;
use Carbon\Carbon;

trait DateTimeRecordTrait
{  
    use PayslipItemTrait;

    public function updatePayslipItem(Employee $employee, $dateAt, PayslipItem $payslipItem, $isDelete = false)
    {
        if ($isDelete) {
            $payslipItem->employee_shift_holiday_id = null;
            $payslipItem->overtime_id = null;
            $payslipItem->start_at = null;
            $payslipItem->end_at = null;
            $payslipItem->hours = null;
            $payslipItem->approved_overtime_hours = null;
            $payslipItem->amount = null;
            $payslipItem->is_night_differential = false;
            $payslipItem->dtr_state = PayslipItemDtrState::ABSENT;
            $payslipItem->is_approved = false;
            $payslipItem->save();

            return;
        }

        $dateTimeRecords = $employee->dateTimeRecords()->whereDate('date_at', $dateAt)->get();
        
        $dtrStart = Carbon::parse($dateTimeRecords->first()->start_at);
        $dtrEnd = Carbon::parse($dateTimeRecords->last()->end_at);

        $totalHours = $dtrStart->diffInMinutes($dtrEnd) / 60;
        
        $payslipItem->start_at = $dateTimeRecords->isNotEmpty() ? $dateTimeRecords->first()->start_at : null;
        $payslipItem->end_at = $dateTimeRecords->isNotEmpty() ? $dateTimeRecords->last()->end_at : null;
        $payslipItem->hours = $dateTimeRecords->isNotEmpty() ? $totalHours : null;

        if ($payslipItem->hours > 8) $payslipItem->hours = 8;

        $payslipItem->dtr_state = PayslipItemDtrState::PRESENT;
        $payslipItem->is_approved = false;
        $payslipItem->save();

        $this->generatePayslipItemAmount($payslipItem);

        $payroll = $payslipItem->payslip->payroll;

        if ($payroll->payrollHolidays->isNotEmpty()) {
            foreach ($payroll->payrollHolidays as $payrollHoliday) {
                $this->attachHolidayToPayslipItem($payroll, $payrollHoliday);
            }
        }
    }
}