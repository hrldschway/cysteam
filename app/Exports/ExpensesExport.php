<?php

namespace App\Exports;

use App\Models\Expense;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing as WorksheetDrawing;


class ExpensesExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize, WithDrawings, WithCustomStartCell
{
    use Exportable;

    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'expenses.xlsx';

    /**
     * Prepare the supplier model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Expense::when($this->request->start && $this->request->end, function($query) {
            $query->whereDate('expense_at', '>=', $this->request->start)
                ->whereDate('expense_at', '<=', $this->request->end);
        })->when($this->request->sortBy == 'desc' || $this->request->sortBy == 'asc', function ($query) {
            $query->orderBy('expense_at', $this->request->sortBy);
        });
    }

    public function drawings()
    {
        $drawing = new WorksheetDrawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        if (file_exists(public_path(env('BUSINESS_LOGO')))) {
            $drawing->setPath( public_path(env('BUSINESS_LOGO')) );
        } else {
            $drawing->setPath(public_path('/images/logo/SD/CYSTEAM-official.png'));
        }
        $drawing->setHeight(60);
        $drawing->setCoordinates('A2');

        return $drawing;
    }

    public function startCell(): string
    {
        return 'A5';
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'User',
            'Employee',
            'Trucking',
            'Supplier',
            'Particulars',
            'Reference',
            'Amount',
            'Date Created',
            'Expense Date'
        ];
    }

    /**
     * @var \App\Models\Expense $expense
     *
     * @return array
     */
    public function map($expense): array
    {
        return [
            $expense->user->name,
            // $expense->employee->first_name . ' ' . $expense->employee->last_name,
            $expense->employee ? $expense->employee->first_name . ' ' . $expense->employee->last_name : null, 
            $expense->trucking ? $expense->trucking->name : '',
            $expense->supplier ? $expense->supplier->name : $expense->payee,
            $expense->particulars,
            $expense->reference,
            $expense->amount,
            Carbon::parse($expense->created_at)->format('F j, Y'),
            Carbon::parse($expense->expense_at)->format('F j, Y')
        ];
    }
}
