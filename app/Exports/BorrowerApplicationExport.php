<?php

namespace App\Exports;

use App\Models\BorrowerApplication;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BorrowerApplicationExport implements FromCollection, ShouldAutoSize, WithHeadings, WithColumnFormatting, WithCustomStartCell, WithStyles
{
    use Exportable;

    public function startCell(): string
    {
        return 'A3';
    }

    public function headings(): array
    {
        return [
            'BORROWER',
            'REQUESTED AMOUNT',
            'REQUIREMENT SUBMITTED',
            'REQUIREMENT REVIEWED',
            'RECOMMENDED',
            'STATE',
            'APPROVED AMOUNT',
            'RELEASED DATE',
            'RECEIVED DATE'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:I1')->setCellValue('A1', 'Borrower Applications');
        $sheet->mergeCells('A2:I2')->setCellValue('A2', null);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('B3:I3')->getAlignment()->setHorizontal(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('F')->getAlignment()->setHorizontal(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('H:I')->getAlignment()->setHorizontal(Alignment::VERTICAL_CENTER);
    }

    public function collection()
    {
        $borrowerApplications = BorrowerApplication::with('loan.borrower.customer:id,personnel_name');
        return collect($borrowerApplications->get()->map(function ($borrowerApplication) {
            return [
                $borrowerApplication->personnel_name,
                $borrowerApplication->requested_amount,
                $borrowerApplication->is_requirement_submitted,
                $borrowerApplication->is_requirement_reviewed,
                $borrowerApplication->is_recommended,
                $borrowerApplication->state,
                $borrowerApplication->approved_amount,
                Carbon::parse($borrowerApplication->released_date)->format('F j, Y'),
                Carbon::parse($borrowerApplication->received_date)->format('F j, Y'),
            ];
        })->all());
    }
}
