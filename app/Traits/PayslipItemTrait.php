<?php

namespace App\Traits;

use App\Models\EmployeeSchedule;
use App\Models\Payslip;
use App\Models\PayslipItem;
use Carbon\CarbonPeriod;

trait PayslipItemTrait
{
    public function generatePayslipItems(Payslip $payslip)
    {
        $employee = $payslip->employee;
        $payroll = $payslip->payroll;

        $employeeSchedules = $employee->employeeSchedules()
            ->whereDate('start_at', '>=', $payroll->start_at)
            ->whereDate('end_at', '<=', $payroll->end_at)
            ->get();

        foreach ($employeeSchedules as $employeeSchedule) {
            $this->createPayslipItem($payslip, $employeeSchedule);
        }
    }

    public function createPayslipItem(Payslip $payslip, EmployeeSchedule $employeeSchedule)
    {
        $period = CarbonPeriod::create($employeeSchedule->start_at, $employeeSchedule->end_at);

        foreach ($period as $date) {
            $employee = $employeeSchedule->employee;
            $dtr = $employee->dateTimeRecords()->whereDate('start_at', $date)->get();

            $payslipItem = new PayslipItem();
            $payslipItem->payslip_id = $payslip->id;
            $payslipItem->employee_schedule_id = $employeeSchedule->id;
            $payslipItem->date_at = $date->format('Y-m-d');

            if ($dtr->isNotEmpty()) {
                $payslipItem->start_at = date("H:i:s",strtotime($dtr->first()->start_at));
                $payslipItem->end_at = date("H:i:s",strtotime($dtr->last()->end_at));
                $payslipItem->save();
            }

            $payslipItem->save();
        }
    }

    public function deletePayslipItems(EmployeeSchedule $employeeSchedule)
    {
        $payslipItems = PayslipItem::whereDate('date_at', '>=', $employeeSchedule->start_at)
            ->whereDate('date_at', '<=', $employeeSchedule->end_at)
            ->get();

        if ($payslipItems->isNotEmpty()) {
            foreach ($payslipItems as $payslipItem) {
                $payslipItem->delete();
            }
        }
    }
}