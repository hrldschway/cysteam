<?php

namespace App\Http\Controllers;

use App\Models\AmortizationSchedule;
use App\Models\Loan;
use App\Models\PrintableTemplate;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon\Carbon;
use Illuminate\Support\Str;

class PrintableTemplateController extends Controller
{
    public function print(PrintableTemplate $printableTemplate, Loan $loan)
    {
        $firstDueDate = $loan->collectionTransactions()
            ->where('source_type', AmortizationSchedule::class)
            ->min('due_date_at');

        $maturityDate = $loan->collectionTransactions()
            ->where('source_type', AmortizationSchedule::class)
            ->max('due_date_at');
            
        $content = $printableTemplate->content;
        $content = str_replace('$name', $loan->borrower->name, $content);
        $content = str_replace('$loanNumber', $loan->loan_number, $content);
        $content = str_replace('$loanAmount', 'PHP ' . number_format($loan->amount, 2), $content);
        $content = str_replace('$date', Carbon::parse(now())->format('F j, Y'), $content);
        $content = str_replace('$firstDueDate', Carbon::parse($firstDueDate)->format('F j, Y'), $content);
        $content = str_replace('$maturityDate', Carbon::parse($maturityDate)->format('F j, Y'), $content);
        $content = str_replace('$company', $loan->borrower->company, $content);
        $content = str_replace('$businessName', companyDetails('name'), $content);
        $content = str_replace('$address', $loan->borrower->address, $content);
        $content = str_replace('$manager', companyDetails('manager'), $content);
        $content = str_replace('$amount', convertNumberToWords($loan->amount) . ' (' . 'PHP' . number_format($loan->amount, 2) . ')', $content);

        $originalString = $printableTemplate->name;
        $slug = Str::slug($originalString);
        $pdf = PDF::loadView('pdf.printable-template-print', compact('printableTemplate', 'content'))
            ->setPaper($printableTemplate->paper_size, $printableTemplate->orientation);

        return $pdf->stream($slug . '.pdf');
    }
}
