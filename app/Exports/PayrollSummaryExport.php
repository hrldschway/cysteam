<?php

namespace App\Exports;

use App\Enums\PayslipItemDtrState;
use App\Models\Payroll;
use App\Models\Payslip;
use App\Models\PayslipItem;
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
        // $paylsips = Payslip::where('payroll_id', $this->payroll->id)->get();
        // foreach($paylsips as $payslip) {
        //     $payslip->payslipItem->date_at;
        // } 

        //  $date = $payslip->payslipItems()->date_at;

        return [
            'NO.',
            'Employee Name',
            'date',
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

        return [
            $payslip->count(),
            $payslip->employee->full_name,
            '',
            $noOfPresent,
            $payslip->employee->employeeJob->employeeRate->salary_rate,
            $payslip->employee->employeeJob->employeeRate->salary_rate/8,
        ];
    }
}
