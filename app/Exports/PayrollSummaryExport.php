<?php

namespace App\Exports;

use App\Enums\PayslipItemDtrState;
use App\Models\Payroll;
use App\Models\Payslip;
use App\Models\PayslipItem;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Responsable;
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
        // $start = Carbon::createFromFormat('Y-m-d', substr($this->payroll->start_at, 0, 10));
        // $end = Carbon::createFromFormat('Y-m-d', substr($this->payroll->end_at, 0, 10));

        foreach($this->payroll as $payroll){
             $this->payroll->start_at;
             $this->payroll->end_at;

             $date = $payroll->whereBetween('created_at', [$this->payroll->start_at, $this->payroll->end_at])->get();
        }

        return [
            'NO.',
            'Employee Name',
            $date,
            'NO. of Days',
            'Rate',
            'Rate/Hour',
            'Regular Hours',
            'OT',
            'Total Hours',
            'Gross Amount',
            'Cash Advance',
            'Total Deduction',
            'Allowance', 
            'Net Amount'
        ];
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

        $regularHours = $payslipItems->sum('hours');

        $overtimeHours = $payslipItems->sum('approved_overtime_hours');

        $totalHours = $regularHours + $overtimeHours;

        $totalCashAdvance = $payslip->cashAdvanceTransactions()->selectRaw('sum(cash_advance_transaction_payslip.amount) as total_amount')->pluck('total_amount')->first();

        return [
            $payslip->count(),
            $payslip->employee->full_name,
            '',
            $noOfPresent,
            $payslip->employee->employeeJob->employeeRate->salary_rate,
            $payslip->employee->employeeJob->employeeRate->salary_rate/8,
            $regularHours,
            $overtimeHours,
            $totalHours,
            $payslip->gross_pay,
            $totalCashAdvance,
            $payslip->total_deductions,
            $payslip->employee->total_allowance,
            $payslip->amount
        ];
    }
}
