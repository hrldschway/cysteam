<?php

namespace App\Exports;

use App\Enums\CompanyDetailType;
use App\Enums\PayslipItemDtrState;
use App\Models\CompanyDetail;
use App\Models\EmployeeBenefit;
use App\Models\EmployeeBenefitType;
use App\Models\EmployeeDeduction;
use App\Models\Payroll;
use App\Models\Payslip;
use App\Models\PayslipDeduction;
use App\Models\PayslipDeductionType;
use App\Models\PayslipItem;
use Carbon\CarbonPeriod;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PayrollSummaryExport implements FromQuery, Responsable, WithColumnWidths, WithColumnFormatting, WithCustomStartCell, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    use Exportable;

    private $payroll;
    private $payslip;
    protected $payrollPayslipCount;
    protected $headingCount;

    public function __construct(Payroll $payroll, Payslip $payslip)
    {
        $this->payroll = $payroll;
        $this->payslip = $payslip;
        $this->fileName = $this->getExportFileName();
    }

    protected function getExportFileName()
    {
        return $this->getCompanyPayroll() . '.xlsx';
    }

    protected function getDatePeriodDays()
    {
        $datePeriod = CarbonPeriod::create($this->payroll->start_at, $this->payroll->end_at);

        return collect($datePeriod->toArray())->map(function ($day, $key) {
            return Str::upper($day->format('d-F-D'));
        })->toArray();
    }

    protected function getEmployeeBenefitTypeIds(): Collection
    {
        return EmployeeBenefitType::select('id', 'name')
            ->orderBy('name')->pluck('id');
    }

    protected function getEmployeeBenefitTypeNames(): Collection
    {
        return EmployeeBenefitType::select('name')->orderBy('name')
            ->pluck('name')->transform(function ($item) {
                return Str::upper($item);
            });
    }

    protected function getEmployeeBenefitAmounts(int $payslipId): Collection
    {
        $employeeBenefitAmounts = collect();
        foreach ($employeeBenefitTypeIds = $this->getEmployeeBenefitTypeIds() as $employeeBenefitTypeId) {
            $employeeBenefitAmounts->push(
                $employeeBenefitAmount = object_get(PayslipDeduction::select('amount')
                    ->where('source_type', EmployeeBenefit::class)->where('payslip_id', $payslipId)
                    ->whereHasMorph('source', [EmployeeBenefit::class], function ($query, $type) use ($employeeBenefitTypeId) {
                        switch ($type) {
                            case EmployeeBenefit::class:
                                $query->where('employee_benefit_type_id', $employeeBenefitTypeId);
                                break;
                        }
                    })->first(), 'amount')
            );
        }
        return $employeeBenefitAmounts;
    }

    protected function getEmployeeDeductionTypeIds(): Collection
    {
        return PayslipDeductionType::select('id', 'name')
            ->orderBy('name')->pluck('id');
    }

    protected function getEmployeeDeductionTypeNames(): Collection
    {
        return PayslipDeductionType::select('name')->orderBy('name')->pluck('name')
            ->transform(function ($item) {
                return Str::upper($item);
            });
    }

    protected function getEmployeeDeductionAmounts(int $payslipId): Collection
    {
        $employeeBenefitAmounts = collect();
        foreach ($employeeDeductionIds = $this->getEmployeeDeductionTypeIds() as $employeeDeductionTypeId) {
            $employeeBenefitAmounts->push(
                $employeeDeductionAmount = object_get(PayslipDeduction::select('amount')
                    ->where('source_type', EmployeeDeduction::class)->where('payslip_id', $payslipId)
                    ->whereHasMorph('source', [EmployeeDeduction::class], function ($query, $type) use ($employeeDeductionTypeId) {
                        switch ($type) {
                            case EmployeeDeduction::class:
                                $query->where('payslip_deduction_type_id', $employeeDeductionTypeId);
                                break;
                        }
                    })->first(), 'amount')
            );
        }
        return $employeeBenefitAmounts;
    }

    protected function getEmployeeUncategorizedDeductions(): Collection
    {
        return EmployeeDeduction::select('name')->whereNull('payslip_deduction_type_id')
            ->distinct('name')->orderBy('name')->pluck('name')->transform(function ($item) {
                return Str::upper($item);
            });;
    }

    protected function getEmployeeUncategorizedDeductionIds(): Collection
    {
        return EmployeeDeduction::select('id', 'name')
            ->whereNull('payslip_deduction_type_id')
            ->distinct('name')->orderBy('name')->pluck('id');
    }

    protected function getEmployeeUncategorizedDeductionAmounts(int $payslipId): Collection
    {
        $employeeUncategorizedDeductionAmounts = collect();
        foreach ($employeeUncategorizedDeductions = $this->getEmployeeUncategorizedDeductionIds() as $employeeUncategorizedDeductionId) {
            $employeeUncategorizedDeductionAmounts->push(
                $employeeDeductionAmount = object_get(PayslipDeduction::select('amount')
                    ->where('source_type', EmployeeDeduction::class)
                    ->where('source_id', $employeeUncategorizedDeductionId)
                    ->where('payslip_id', $payslipId)->first(), 'amount')
            );
        }
        return $employeeUncategorizedDeductionAmounts;
    }

    protected function getEmployeeDeductionHeadings(): array
    {
        return $employeeBenefitTypes = $this->getEmployeeBenefitTypeNames()
            ->merge($employeeDeductionTypes = $this->getEmployeeDeductionTypeNames())
            ->merge($employeeUncategorizedDeductions = $this->getEmployeeUncategorizedDeductions())
            ->toArray();
    }

    protected function getEmployeeDeductionPayslipAmounts(int $payslipId): array
    {
        return $employeeDeductionPayslipAmounts = $this->getEmployeeBenefitAmounts($payslipId)
            ->merge($employeeBenefitAmounts = $this->getEmployeeDeductionAmounts($payslipId))
            ->merge($employeeUncategorizedDeductionAmounts = $this->getEmployeeUncategorizedDeductionAmounts($payslipId))
            ->toArray();
    }

    protected function getNoOfDaysPresent(Payslip $payslip): ?int
    {
        return PayslipItem::where('dtr_state', PayslipItemDtrState::PRESENT)
            ->where('payslip_id', $payslip->id)->count();
    }

    protected function getSalaryRate(Payslip $payslip): ?float
    {
        return $payslip->employee->employeeJob->employeeRate->salary_rate ?? null;
    }

    protected function getRatePerHour(Payslip $payslip)
    {
        return $this->getSalaryRate($payslip) / 8;
    }

    protected function getPayslipRegularHours(Payslip $payslip): array
    {
        return PayslipItem::select('hours')->where('payslip_id', $payslip->id)
            ->orderBy('date_at')->pluck('hours')->toArray();
    }

    protected function getPayslipTotalRegularHours(Payslip $payslip): ?float
    {
        return $payslip->payslipItems()->selectRaw('sum(hours) as total_hours')
            ->pluck('total_hours')->first();
    }

    protected function getPayslipTotalOvertimeHours(Payslip $payslip): ?float
    {
        return $payslip->payslipItems()->selectRaw('sum(approved_overtime_hours) as total_overtime_hours')
            ->pluck('total_overtime_hours')->first();
    }

    protected function getPayslipTotalHours(Payslip $payslip): float
    {
        return $this->getPayslipTotalRegularHours($payslip) + $this->getPayslipTotalOvertimeHours($payslip);
    }

    protected function getPayslipTotalCashAdvance(Payslip $payslip): ?float
    {
        return $payslip->cashAdvanceTransactions()
            ->selectRaw('sum(cash_advance_transaction_payslip.amount) as total_amount')
            ->pluck('total_amount')->first();
    }

    protected function getPayrollDateRange()
    {
        $startDate = Carbon::parse($this->payroll->start_at)->format('F d-');
        $endDate = Carbon::parse($this->payroll->end_at)->format('d, Y');
        return Str::upper($startDate . $endDate);
    }

    protected function getCompanyPayroll()
    {
        $companyDetailName = object_get(CompanyDetail::select('content')
            ->where('type', CompanyDetailType::NAME)->first(), 'content');
        return Str::upper($companyDetailName . ' PAYROLL ' . $this->getPayrollDateRange());
    }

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
        $headings = array_merge(
            [
                'NO.',
                'EMPLOYEE NAME'
            ],
            $dates = $this->getDatePeriodDays(),
            [
                'NO. OF DAYS',
                'RATE',
                'RATE/HOUR',
                'REGULAR HOURS',
                'OT',
                'TOTAL HOURS',
                'GROSS AMOUNT',
                'CASH ADVANCE',
            ],
            $this->getEmployeeDeductionHeadings(),
            [
                'TOTAL DEDUCTION',
                'ALLOWANCE',
                'NET AMOUNT'
            ]
        );
        $this->headingCount = count($headings);
        return $headings;
    }

    /**
     * @var \App\Models\Payslip $payslip
     *
     * @return array
     */
    public function map($payslip): array
    {
        return array_merge(
            [
                $payslip->key,
                $payslip->employee->full_name,
            ],
            $hours = $this->getPayslipRegularHours($payslip),
            [
                $noOfPresent = $this->getNoOfDaysPresent($payslip),
                $salaryRate = $this->getSalaryRate($payslip),
                $ratePerHour = $this->getRatePerHour($payslip),
                $totalRegularHours = $this->getPayslipTotalRegularHours($payslip),
                $totalOvertimeHours = $this->getPayslipTotalOvertimeHours($payslip),
                $totalHours = $this->getPayslipTotalHours($payslip),
                $payslip->gross_pay,
                $totalCashAdvance = $this->getPayslipTotalCashAdvance($payslip),
            ],
            $this->getEmployeeDeductionPayslipAmounts($payslip->id),
            [
                $payslip->total_deductions,
                object_get($payslip->employee, 'total_allowance'),
                $payslip->amount,
            ]
        );
    }

    public function prepareRows($rows)
    {
        $this->payrollPayslipCount = $rows->count();
        return $rows->transform(function ($payslip, $key) {
            $payslip->key = ++$key;
            return $payslip;
        });
    }

    public function styles(Worksheet $sheet)
    {
        $totalDaysCount = count($this->getDatePeriodDays());
        $noOfDaysColumn = convertNumberToLetter($totalDaysCount + 3);
        $lastColumn = convertNumberToLetter($this->headingCount);
        $totalAmountRow = $this->payrollPayslipCount + 4;
        $grossAmountColumn = convertNumberToLetter($totalDaysCount + 9);
        $grossAmountRowRange = $grossAmountColumn . '4:' . $grossAmountColumn . ($this->payrollPayslipCount + 3);
        $cashAdvanceColumn = convertNumberToLetter($totalDaysCount + 10);
        $cashAdvanceRowRange = $cashAdvanceColumn . '4:' . $cashAdvanceColumn . ($this->payrollPayslipCount + 3);

        $sheet->mergeCells('A1:' . convertNumberToLetter($this->headingCount) . '1')
            ->setCellValue('A1', $companyPayroll = $this->getCompanyPayroll());
        $sheet->setCellValue('B' . $totalAmountRow, 'TOTAL AMOUNT');
        $sheet->setCellValue($grossAmountColumn . $totalAmountRow, '=SUM(' . $grossAmountRowRange . ')');
        $sheet->setCellValue($cashAdvanceColumn . $totalAmountRow, '=SUM(' . $cashAdvanceRowRange . ')');

        $headingAmountCount = $this->headingCount - ($totalDaysCount + 9);

        for ($i = 1; $i <= $headingAmountCount; $i++) {
            $employeeDeductionColumn = convertNumberToLetter(($totalDaysCount + 9) + $i);
            $employeeDeductionRowRange = $employeeDeductionColumn . '4:' . $employeeDeductionColumn . ($this->payrollPayslipCount + 3);
            $sheet->setCellValue($employeeDeductionColumn . $totalAmountRow, '=SUM(' . $employeeDeductionRowRange . ')');
        }

        return [
            'A:' . convertNumberToLetter($this->headingCount) => [
                'alignment' => ['horizontal' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                'font' => ['name' => 'Calibri', 'size' => 16]
            ],
            $noOfDaysColumn . ':' . $lastColumn => [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
            ],
            1 => [
                'font' => ['bold' => true, 'size' => 28],
            ],
            3 => [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'C6D9F0']],
                'font' => ['bold' => true],
            ],
            'B' . $totalAmountRow => [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'font' => ['bold' => true]
            ],
        ];
    }

    public function startCell(): string
    {
        return 'A3';
    }

    public function columnWidths(): array
    {
        $customColumns = [
            'A' => 7,
        ];
        $dateRangeColumns = collect();
        for ($i = 0; $i < count($this->getDatePeriodDays()); $i++) {
            $dateRangeColumns->put(convertNumberToLetter($i + 3), 15);
        }
        return array_merge($customColumns, $dateRangeColumns->toArray());
    }

    public function columnFormats(): array
    {
        $employeeDeductions = collect();
        for ($i = 0; $i < count($this->getEmployeeDeductionHeadings()) + 11; $i++) {
            $employeeDeductions->put(convertNumberToLetter($i + count($this->getDatePeriodDays()) + 3), NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
        }
        return $employeeDeductions->toArray();
    }
}
