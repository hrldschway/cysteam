<?php

namespace App\Exports;

use App\Enums\PayslipItemDtrState;
use App\Models\EmployeeBenefit;
use App\Models\Payroll;
use App\Models\Payslip;
use App\Models\PayslipItem;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PayrollSummaryExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private $payroll;
    private $payslip;

    public function __construct(Payroll $payroll, Payslip $payslip)
    {
        $this->payroll = $payroll;
        $this->payslip = $payslip;
    }

    private $fileName = 'Payroll Summary.xlsx';

    public function query()
    {
        return Payslip::query()->where('payroll_id', $this->payroll->id)->orderBy('created_at');
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        $start_date = $this->payroll->start_at;

        $end_date = $this->payroll->end_at;

        $period = CarbonPeriod::create($start_date, $end_date);
        
        $dates = $period->toArray();

        $deductions = $this->payslip->payslipDeductions;

        switch ($deductions->source) {
            case EmployeeBenefit::class:
                $title = ' (' . $deductions->name . ')';
                break;
        }

        $deductions = $deductions->toArray();

        return array_merge(
            [
                'NO.',
                'Employee Name'
            ],
                $dates,
            [
                'NO. of Days',
                'Rate',
                'Rate/Hour',
                'Regular Hours',
                'OT',
                'Total Hours',
                'Gross Amount',
                'Cash Advance',
            ],
            [
                $deductions,
            ],
            [
                'Total Deduction',
                'Allowance',
                'Net Amount'
            ]
        );  
    }

    /**
     * @var \App\Models\Payslip $payslip
     *
     * @return array
     */
    public function map($payslip): array
    {
        $noOfPresent = PayslipItem::where('dtr_state', PayslipItemDtrState::PRESENT)
            ->where('payslip_id', $payslip->id)->count();

        $payslipItems = PayslipItem::where('payslip_id', $payslip->id);

        $hours = $payslipItems->pluck('hours');

        $regularHours = $payslipItems->sum('hours');

        $overtimeHours = $payslipItems->sum('approved_overtime_hours');

        $totalHours = $regularHours + $overtimeHours;

        $salaryRate = $payslip->employee->employeeJob->employeeRate->salary_rate;

        $ratePerHour = $salaryRate/8;

        $totalCashAdvance = $payslip->cashAdvanceTransactions()->selectRaw('sum(cash_advance_transaction_payslip.amount) as total_amount')->pluck('total_amount')->first();

        return array_merge(
            [
                $payslip->count(),
                $payslip->employee->full_name,
            ],
                $hours->toArray(),
            [
                $noOfPresent,
                $salaryRate ? $salaryRate : '0',
                $ratePerHour ? $ratePerHour : '0', 
                $regularHours ? $regularHours : '0',
                $overtimeHours ? $overtimeHours : '0',
                $totalHours ? $totalHours : '0',
                $payslip->gross_pay ? $payslip->gross_pay : '0',
                $totalCashAdvance ? $totalCashAdvance : '0',
                $payslip->total_deductions ? $payslip->total_deductions : '0',
                $payslip->employee->total_allowance ? $payslip->employee->total_allowance : '0',
                $payslip->amount,
            ]
        );
    }
}
