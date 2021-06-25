<?php

namespace App\Exports;

use App\Models\Cart;
use App\Models\Expense;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ExpensesExport implements FromQuery, Responsable, WithHeadings, WithMapping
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
                $query->whereDate('date_expense', Carbon::today());
            })->when($this->request->filter == 'range', function ($query) {
                $query->whereDate('date_expense', '>=' , $this->request->start)
                ->whereDate('date_expense', '<=' , $this->request->end);
            })->orderByDesc('created_at');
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
            'Trucking',
            'Type Of Expense',
            'Expense Category',
            'Particular',
            'Payee',
            'Reference',
            'Amount',
            'Tax Amount',
            'Withholding Tax',
            'Tin Number',
            'Date Expense'
        ];
    }

    /**
     * @var \App\Models\Expense $expense
     *
     * @return array
     */
    public function map($expense): array
    {
        if ($expense->trucking) {
            return [
                $expense->user->name,
                $expense->trucking->name,
                $expense->type_of_expense,
                $expense->expense_category,
                $expense->particulars,
                $expense->payee,
                $expense->reference,
                $expense->amount,
                $expense->tax_amount,
                $expense->withholding_tax,
                $expense->tin_number,
                $expense->date_expense
            ];
        } else {
            return [
                $expense->user->name,
                $expense->trucking_id,
                $expense->type_of_expense,
                $expense->expense_category,
                $expense->particulars,
                $expense->payee,
                $expense->reference,
                $expense->amount,
                $expense->tax_amount,
                $expense->withholding_tax,
                $expense->tin_number,
                $expense->date_expense
            ];
        }
    }
}
