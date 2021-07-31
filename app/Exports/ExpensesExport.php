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

class ExpensesExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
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
        return Expense::when($this->request->filter == 'today', function ($query) {
            $query->whereDate('created_at', Carbon::today());
        })->when($this->request->filter == 'range', function ($query) {
            $query->whereDate('created_at', '>=' , $this->request->start)
                ->whereDate('created_at', '<=' , $this->request->end);
        })->when($this->request->sortBy == 'desc' || $this->request->sortBy == 'asc', function ($query) {
            $query->orderBy('created_at', $this->request->sortBy);
        });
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
            'Date Created'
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
            $expense->employee->first_name . ' ' . $expense->employee->last_name,
            $expense->trucking ? $expense->trucking->name : '',
            $expense->supplier ? $expense->supplier->name : $expense->payee,
            $expense->particulars,
            $expense->reference,
            $expense->amount,
            Carbon::parse($expense->created_at)->format('F j, Y')
        ];
    }
}
