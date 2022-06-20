<?php

namespace App\Traits;

use App\Enums\PayslipAdjustmentType;
use App\Enums\PayslipItemDtrState;
use App\Enums\PayType;
use App\Models\EmployeeRate;
use App\Models\EmployeeSchedule;
use App\Models\Payroll;
use App\Models\PayrollHoliday;
use App\Models\Payslip;
use App\Models\PayslipItem;
use Carbon\Carbon;
use Carbon\CarbonPeriod;


trait PayslipItemTrait
{
    use PayslipDeductionTrait, PayslipAdjustmentTrait, EmployeeAllowanceTrait;

    /**
     * Generate Payslip Items for Payslip.
     *
     * @param Payslip $payslip
     * @return void
     */
    public function generatePayslipItems(Payslip $payslip)
    {
        $employee = $payslip->employee;
        $payroll = $payslip->payroll;

        $employeeSchedules = $employee->employeeSchedules()
            ->whereDate('start_at', '>=', $payroll->start_at)
            ->whereDate('end_at', '<=', $payroll->end_at)
            ->get();

        if ($employeeSchedules) {
            foreach ($employeeSchedules as $employeeSchedule) {
                $this->createPayslipItem($payslip, $employeeSchedule);
            }
        }
    }

    /**
     * Create Payslip Items.
     *
     * @param Payslip $payslip
     * @param EmployeeSchedule $employeeSchedule
     * @return void
     */
    public function createPayslipItem(Payslip $payslip, EmployeeSchedule $employeeSchedule)
    {
        $period = CarbonPeriod::create($employeeSchedule->start_at, $employeeSchedule->end_at);

        $this->generatePayslipDeductions($payslip);
        foreach ($period as $date) {
            $employee = $employeeSchedule->employee;
            $dateTimeRecords = $employee->dateTimeRecords()->whereDate('date_at', $date)->get();

            $payslipItem = PayslipItem::firstOrNew([
                'date_at' => $date->format('Y-m-d'),
                'employee_schedule_id' => $employeeSchedule->id,
                'payslip_id' => $payslip->id,
            ]);
            
            $payslipItem->is_approved = false;
            $payslipItem->dtr_state = PayslipItemDtrState::ABSENT;
            $payslipItem->save();

            if ($dateTimeRecords->isNotEmpty()) {
                $dtrStart = Carbon::parse($dateTimeRecords->first()->start_at);
                $dtrEnd = Carbon::parse($dateTimeRecords->last()->end_at);

                $totalHours = $dtrStart->diffInMinutes($dtrEnd) / 60;

                if (!$payslipItem->hours) {
                    $payslipItem->hours = $totalHours >= 8 ? 8 : $totalHours;
                }

                $payslipItem->start_at = $dateTimeRecords->first()->start_at;
                $payslipItem->end_at = $dateTimeRecords->last()->end_at;
                $payslipItem->dtr_state = PayslipItemDtrState::PRESENT;
                $payslipItem->save();

                $this->generatePayslipItemAmount($payslipItem);
            }
        }

        $payroll = $payslip->payroll;

        if ($payroll->payrollHolidays->isNotEmpty()) {
            foreach ($payroll->payrollHolidays as $payrollHoliday) {
                $this->attachHolidayToPayslipItem($payroll, $payrollHoliday);
            }
        }
    }

    /**
     * Check if Payslip Item date is on Employee Schedule
     *
     * @param Payslip $payslip
     * @param EmployeeSchedule $employeeSchedule
     * @return void
     */
    public function checkPayslipItems(Payslip $payslip, EmployeeSchedule $employeeSchedule)
    {
        $payslipItems = $payslip->payslipItems()->where('employee_schedule_id', $employeeSchedule->id)->get();

        foreach ($payslipItems as $payslipItem) {
            $startDate = Carbon::createFromFormat('Y-m-d', $employeeSchedule->start_at);
            $endDate = Carbon::createFromFormat('Y-m-d', $employeeSchedule->end_at);

            $date = Carbon::createFromFormat('Y-m-d', $payslipItem->date_at);

            $check = $date->between($startDate, $endDate);

            if (!$check) {
                $payslipItem->delete();
            }
        }
    }

    /**
     * Delete Payslip Items
     *
     * @param EmployeeSchedule $employeeSchedule
     * @return void
     */
    public function deletePayslipItems(EmployeeSchedule $employeeSchedule)
    {
        $payslipItems = $employeeSchedule->payslipItems;

        if ($payslipItems->isNotEmpty()) {
            foreach ($payslipItems as $payslipItem) {
                $payslipItem->delete();
            }
        }
    }

    /**
     * Generate Payslip Item Amount
     *
     * @param PayslipItem $payslipItem
     * @return void
     */
    public function generatePayslipItemAmount(PayslipItem $payslipItem)
    {
        $payslip = $payslipItem->payslip;
        $employee = $payslip->employee;

        if (!$employee->employeeJob) return;
        
        $employeeRate = $employee->employeeJob->employeeRate;
        
        if ($employeeRate->pay_type == PayType::DAILY) {
            $this->calculatePayment($employeeRate, $payslipItem);
        } elseif ($employeeRate->pay_type == PayType::HOURLY) {
            $this->calculatePayment($employeeRate, $payslipItem, true);
        }

        $payslip->amount = $payslip->payslipItems->sum('amount');
        $payslip->gross_pay = $payslip->amount;
        $payslip->save();

        if ($payslipItem->employee_shift_holiday_id) {
            $this->calculateHolidayRate($payslipItem);
        }

        if ($payslip->payslipDeductions->isNotEmpty()) {
            $this->deductPayslip($payslip);
        }

        if ($payslipItem->overtime) {
            $this->calculateOvertime($payslipItem);
        }

        if ($payslipItem->is_night_differential) {
            $this->computeNightDifferential($payslipItem);
        }


        if ($employee->employeeAllowances->isNotEmpty()) {
            foreach ($employee->employeeAllowances as $employeeAllowance) {
                $this->addAllowanceToPayslip($payslip, $employeeAllowance);
            }
        }

        if ($payslip->payslipAdjustments->isNotEmpty()) {
            $deductions = $payslip->payslipAdjustments()->where('payslip_adjustment_type', PayslipAdjustmentType::CREDIT)->sum('amount');

            $payslip->update([
                'total_deductions' => $payslip->total_deductions - $deductions
            ]);

            foreach ($payslip->payslipAdjustments as $payslipAdjustment) {
                $this->adjustPayslip($payslipAdjustment);
            }
        }

        if ($payslip->payslipEmployeeLoans->isNotEmpty()) {
            $this->deductLoans($payslip);
        }
    }

    /**
     * Calculate Payslip Item Amount
     *
     * @param EmployeeRate $employeeRate
     * @param PayslipItem $payslipItem
     * @param boolean $isHourly
     * @return void
     */
    private function calculatePayment(EmployeeRate $employeeRate, PayslipItem $payslipItem, $isHourly = false)
    {
        $startTime = $payslipItem->employeeSchedule->employeeShift->time_start;

        if ($payslipItem->dtr_state == PayslipItemDtrState::PRESENT || $payslipItem->dtr_state == PayslipItemDtrState::PAID_LEAVE) {
            $hours = round($payslipItem->hours, 2);

            $salaryRate = $employeeRate->salary_rate;

            if ($payslipItem->start_at > $startTime && !$isHourly) {
                $scheduleStart = Carbon::parse($payslipItem->employeeSchedule->employeeShift->time_start);
                $dtrStart = Carbon::parse($payslipItem->start_at);

                $scheduleStartTime = explode(":", $scheduleStart->toTimeString());
                $dtrStartDate = explode("-", $payslipItem->date_at);

                $schedule = Carbon::create($dtrStartDate[0], $dtrStartDate[1], $dtrStartDate[2], $scheduleStartTime[0], $scheduleStartTime[1]);

                $diff = $schedule->diff($dtrStart)->format('%H:%I');

                $time = explode(":", $diff);
                $totalLateHours = $time[0] + ($time[1]/60);
                
                $perHour = $salaryRate / 8;
                $salaryRate = $salaryRate - ($perHour * round($totalLateHours, 2));
            }
            
            $payslipItem->amount = $isHourly
                ? $salaryRate * ($hours ?? 8)
                : $salaryRate;
        } elseif ($payslipItem->dtr_state == PayslipItemDtrState::HALF_DAY) {
            $payslipItem->amount =  $employeeRate->salary_rate / 2;
        } else {
            $payslipItem->amount = 0;
        }
        
        $payslipItem->save();
    }

    /**
     * Calculate Holiday Rate and add to Payslip Item Amount.
     *
     * @param PayslipItem $payslipItem
     * @return void
     */
    public function calculateHolidayRate(PayslipItem $payslipItem)
    {
        $holidayRate = $payslipItem->employeeShiftHoliday->rate;
        $rate = $holidayRate / 100;

        $payslipItemAmount = $payslipItem->amount;
        $amount = $payslipItemAmount * $rate;
        $holidayPayment = $amount - $payslipItemAmount;

        $payslipItem->amount = $amount;
        $payslipItem->save();

        $payslip = $payslipItem->payslip;
        $payslip->amount += $holidayPayment;
        $payslip->gross_pay += $holidayPayment;
        $payslip->save();
    }

    /**
     * Attach Holiday to Payslip Item.
     *
     * @param Payroll $payroll
     * @param PayrollHoliday $payrollHoliday
     * @param boolean $isDetach
     * @return void
     */
    public function attachHolidayToPayslipItem(Payroll $payroll, PayrollHoliday $payrollHoliday, $isDetach = false)
    {
        if ($payroll->payslips->isNotEmpty()) {
            foreach ($payroll->payslips as $payslip) {
                $employee = $payslip->employee;

                if ($employee->dateTimeRecords->contains('date_at', $payrollHoliday->date)) {
                    $payslipItem = $payslip->payslipItems()->where('date_at', $payrollHoliday->date)->first();
    
                    $payslipItem->employee_shift_holiday_id = null;

                    if (!$isDetach) {
                        $payslipItem->employee_shift_holiday_id = $payrollHoliday->employeeShiftHoliday->id;
                    }

                    $payslipItem->is_approved = false;
                    $payslipItem->save();
    
                    $this->generatePayslipItemAmount($payslipItem);
                }
            }
        }
    }

    public function calculateOvertime(PayslipItem $payslipItem)
    {
        if (!$payslipItem->overtime) {
            return;
        }

        $overtime = $payslipItem->overtime;
        $employeeRate = $payslipItem->payslip->employee->employeeJob->employeeRate;
        $salaryRate = $payslipItem->amount;
        
        $endTime = explode(":", $payslipItem->employeeSchedule->employeeShift->time_end);

        $scheduleEndDate = explode("-", Carbon::parse($payslipItem->end_at)->format("Y-m-d"));
        $scheduleEnd = Carbon::create($scheduleEndDate[0], $scheduleEndDate[1], $scheduleEndDate[2], $endTime[0], $endTime[1]);

        if ($payslipItem->end_at > $scheduleEnd || $payslipItem->overtime) {
            $dtrEnd = Carbon::parse($payslipItem->end_at);
            $totalOvertimeHours = $scheduleEnd->diffInMinutes($dtrEnd) / 60;

            if ($payslipItem->overtime) {
                if ($payslipItem->hours > $totalOvertimeHours) {
                    $totalOvertimeHours = $payslipItem->hours - 8;
                }

                if ($payslipItem->approved_overtime_hours) {
                    $totalOvertimeHours = $payslipItem->approved_overtime_hours;
                }
            }
            
            $perHour = $salaryRate / 8;

            if ($employeeRate->pay_type == PayType::HOURLY) {
                $perHour = $employeeRate->salary_rate;
            }

            $overtimeRate = $perHour * ($overtime->rate / 100);
            $overtimePayment = round($totalOvertimeHours, 2) * $overtimeRate;

            $payslipItem->amount = $payslipItem->amount + $overtimePayment;
            $payslipItem->save();

            $payslip = $payslipItem->payslip;
            $payslip->amount += $overtimePayment;
            $payslip->gross_pay += $overtimePayment;
            $payslip->save();
        }
    }

    /**
     * Compute night differential.
     *
     * @param PayslipItem $payslipItem
     * @return void
     */
    public function computeNightDifferential(PayslipItem $payslipItem)
    {
        if (!$payslipItem->is_night_differential) {
            return;
        }

        $payslip = $payslipItem->payslip;

        $startDate = explode("-", $payslipItem->date_at);
        $startNight = Carbon::create($startDate[0], $startDate[1], $startDate[2], 22, 0);

        $dtrStart = $payslipItem->start_at;
        $dtrEnd = $payslipItem->end_at;

        $normalHours = Carbon::parse($dtrStart)->diffInMinutes($startNight) / 60;
        $nightDifferenceHours = $this->night_difference(strtotime($dtrStart), strtotime($dtrEnd));
        $nightHours = $nightDifferenceHours;
        $totalHours = $normalHours + $nightHours;

        if ($normalHours > 0 && $totalHours > 8) {
            $nightHours = $totalHours - 8;
            
            if ($normalHours < 8) {
                $nightHours = 8 - $normalHours;
            }
        }

        $employee = $payslipItem->payslip->employee;
        $employeeRate = $employee->employeeJob->employeeRate;

        $salaryRate = $employeeRate->salary_rate / 8;

        if ($employeeRate->pay_type == PayType::HOURLY) {
            $salaryRate = $employeeRate->salary_rate;
        }

        if ($payslipItem->employeeShiftHoliday) {
            $holidayRate = $payslipItem->employeeShiftHoliday->rate / 100;
            $salaryRate = $salaryRate * $holidayRate;
        }

        $nightDifferential = ($salaryRate * $nightHours) * (10 / 100);

        $payslipItem->amount = $payslipItem->amount + $nightDifferential;
        $payslipItem->save();

        if ($payslipItem->overtime && $nightDifferenceHours <= 8) {

            $nightOverTimeHours = $nightDifferenceHours - $nightHours;

            $overtimeRate = $salaryRate * ($payslipItem->overtime->rate / 100);
            $nightDifferentialOverTime = ($overtimeRate * $nightOverTimeHours) * (10 / 100);

            $payslipItem->amount = $payslipItem->amount + $nightDifferentialOverTime;
            $payslipItem->save();

            $payslip->amount += $nightDifferentialOverTime;
            $payslip->gross_pay += $nightDifferentialOverTime;

            $nightHours = $nightDifferenceHours;
        }

        $payslip->amount += $nightDifferential;
        $payslip->gross_pay += $nightDifferential;
        $payslip->save();
    }

    function night_difference($start_work,$end_work)
    {
        $START_NIGHT_HOUR = 22;
        $START_NIGHT_MINUTE = 00;
        $START_NIGHT_SECOND = 00;
        $END_NIGHT_HOUR = 06;
        $END_NIGHT_MINUTE = 00;
        $END_NIGHT_SECOND = 00;

        $start_night = mktime($START_NIGHT_HOUR, $START_NIGHT_MINUTE, $START_NIGHT_SECOND, date('m', $start_work), date('d', $start_work), date('Y', $start_work));
        $end_night   = mktime($END_NIGHT_HOUR, $END_NIGHT_MINUTE, $END_NIGHT_SECOND, date('m', $start_work), date('d', $start_work) + 1, date('Y', $start_work));

        if ($start_work >= $start_night && $start_work <= $end_night) {
            if ($end_work >= $end_night) {
                return ($end_night - $start_work) / 3600;
            } else {
                return ($end_work - $start_work) / 3600;
            }
        } elseif ($end_work >= $start_night && $end_work <= $end_night) {
            if ($start_work <= $start_night) {
                return ($end_work - $start_night) / 3600;
            } else {
                return ($end_work - $start_work) / 3600;
            }
        }
        else {
            if($start_work < $start_night && $end_work > $end_night) {
                return ($end_night - $start_night) / 3600;
            }
            return 0;
        }
    }

    /**
     * Deduct loans from payslip.
     *
     * @param Payslip $payslip
     * @return void
     */
    public function deductLoans(Payslip $payslip)
    {
        foreach ($payslip->payslipEmployeeLoans as $payslipEmployeeLoan) {
            $payslipEmployeeLoan->is_deducted = true;
            $payslipEmployeeLoan->save();
        }

        $totalPayslipEmployeeLoans = $payslip->payslipEmployeeLoans()->where('is_deducted', true)->sum('amount');

        $payslip->update([
            'amount' => $payslip->amount - $totalPayslipEmployeeLoans,
            'total_deductions' => $payslip->deductions_total + $totalPayslipEmployeeLoans
        ]);
        
        $payroll = $payslip->payroll;
        $payroll->update([
            'amount' => $payroll->payslips->sum('amount'),
        ]);
    }
}