<?php

namespace App\Http\Livewire\PrintableTemplates;

use App\Models\AmortizationSchedule;
use App\Models\Loan;
use App\Models\PrintableTemplate;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Preview extends ModalComponent
{
    use LivewireAlert;

    public $printableTemplate;
    public $loanId;
    public $content;

    public function mount($printableTemplateId, $loanId)
    {
        $this->printableTemplate = PrintableTemplate::find($printableTemplateId);
        $this->loanId = $loanId;

        $this->content = $this->getTheAssignedContent($this->printableTemplate, $this->loanId);
    }

    public function getTheAssignedContent($printableTemplate, $loanId)
    {
        $loan = Loan::find($loanId);
        $content = $printableTemplate->content;

        $firstDueDate = $loan->collectionTransactions()
            ->where('source_type', AmortizationSchedule::class)
            ->min('due_date_at');

        $maturityDate = $loan->collectionTransactions()
            ->where('source_type', AmortizationSchedule::class)
            ->max('due_date_at');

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

        return $content;
    }

    public static function modalMaxWidth(): string
    {
        return '5xl';
    }

    public function render()
    {
        return view('livewire.printable-templates.preview');
    }
}
