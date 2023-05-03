<?php

namespace App\Http\Livewire\Loans\Amortizations;

use App\Enums\CollectionTransactionType;
use App\Models\AmortizationSchedule;
use App\Models\Borrower;
use App\Models\Customer;
use App\Models\Loan;
use App\Traits\CollectionTrait;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class ManualAmortizationForm extends ModalComponent
{
    use CollectionTrait;
    use LivewireAlert;

    public $amortizationScheduleId, $loanId;

    public $amortization, $months;

    public function rules()
    {
        return [
            'amortization.year' => ['required', 'date_format:Y'],
            'amortization.month' => ['required', 'date_format:M'],
            'amortization.due_date' => ['required', 'date_format:m/d/Y'],
            'amortization.principal_amount' => ['required', 'numeric', 'gt:0'],
            'amortization.interest' => ['nullable', 'numeric', 'gte:0'],
            'amortization.vat' => ['nullable', 'numeric', 'gte:0'],
            'amortization.running_balance' => ['nullable', 'numeric', 'gte:0']
        ];
    }

    public function getListeners()
    {
        return [
            'saveManualAmortization'
        ];
    }

    protected function getMonths(): array
    {
        return [
            'Jan' => 'January',
            'Feb' => 'February',
            'Mar' => 'March',
            'Apr' => 'April',
            'May' => 'May',
            'Jun' => 'June',
            'Jul' => 'July',
            'Aug' => 'August',
            'Sep' => 'September',
            'Oct' => 'October',
            'Nov' => 'November',
            'Dec' => 'December'
        ];
    }

    public function confirmSaveManualAmortization()
    {
        $this->validate();
        $customerName = Customer::select('name')
            ->where(
                'id',
                Borrower::select('customer_id')
                    ->where(
                        'id',
                        Loan::select('borrower_id')
                            ->where('id', $this->loanId)
                            ->pluck('borrower_id')
                            ->first()
                    )
                    ->pluck('customer_id')
                    ->first()
            )
            ->pluck('name')
            ->first();
        $this->alert('info', 'Save Amortization Schedule?', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'This will also create an entry to the statement of account of ' . $customerName  . '.',
            'showConfirmButton' => true,
            'onConfirmed' => 'saveManualAmortization',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Save',
        ]);
    }

    public function saveManualAmortization()
    {
        $this->amortization->loan_id = $this->loanId;
        $this->amortization->month = Str::upper($this->amortization->month);
        $this->amortization->due_date = Carbon::parse($this->amortization->due_date)
            ->format('Y-m-d');
        $this->amortization->principal_amount = (float) object_get($this->amortization, 'principal_amount', 0);
        $this->amortization->interest = (float) object_get($this->amortization, 'interest', 0);
        $this->amortization->vat = (float) object_get($this->amortization, 'vat', 0);
        $this->amortization->total_payment = (float) ($this->amortization->principal_amount
            + $this->amortization->interest + $this->amortization->vat);
        $this->amortization->is_manual = true;
        $this->amortization->save();

        if ($this->amortization->id) {
            $this->collectionTransaction(
                $this->amortization,
                $this->amortization->loan->borrower->customer,
                CollectionTransactionType::ADD(),
                floatVal($this->amortization->total_payment)
            );
        }

        $this->closeModal();
        $this->emitTo('loans.amortizations.manual-amortization-index', 'refreshLoanAmortizations');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => '1500',
            'toast' => false,
            'text' => 'Amortization schedule has been created.',
        ]);
    }

    public function mount($loanId, ?int $amortizationScheduleId = null)
    {
        $this->loanId = $loanId;
        $this->amortizationScheduleId = $amortizationScheduleId;
        if ($amortizationSchedule = AmortizationSchedule::find($amortizationScheduleId)) {
            $this->amortization = $amortizationSchedule;
        } else {
            $this->amortization = new AmortizationSchedule([
                'year' => Carbon::today()->format('Y'),
                'month' => Carbon::today()->format('M')
            ]);
        }
        $this->months = $this->getMonths();
    }

    public function render()
    {
        return view('livewire.loans.amortizations.manual-amortization-form');
    }
}
