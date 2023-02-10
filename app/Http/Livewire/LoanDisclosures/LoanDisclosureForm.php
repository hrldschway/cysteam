<?php

namespace App\Http\Livewire\LoanDisclosures;

use App\Enums\LoanDeductionType;
use App\Models\File;
use App\Models\Loan;
use App\Models\LoanDeduction;
use App\Traits\CustomWithPagination;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class LoanDisclosureForm extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $pageName = 'loanDeductionPage';

    protected $paginationTheme = 'bootstrap';

    public $loanId;

    public $loan;

    public $loanDeduction;

    public $loanDeductionTypes;

    public $typeFilter;

    public $showDescription = false;

    protected function rules()
    {
        return [
            'loan.disclosure_received_by' => ['bail', 'nullable'],
            'loanDeduction.amount' => ['bail', 'required'],
            'loanDeduction.description' => ['bail', 'required_if:loanDeduction.loan_deduction_type,' . LoanDeductionType::OTHERS],
            'loanDeduction.loan_deduction_type' => ['bail', 'required', new EnumValue(LoanDeductionType::class), function ($attr, $value, $fail) {
                if ($loanDeductionTypeExist = LoanDeduction::where('loan_id', $this->loanId)
                    ->where('loan_deduction_type', $value)->exists()
                ) {
                    $fail('The deduction type is already used. Select another or remove the existing deduction type first.');
                }
            }]
        ];
    }

    protected function messages()
    {
        return [
            'loanDeduction.amount.required' => 'Provide the deduction amount.',
            'loanDeduction.loan_deduction_type.required' => 'Select a deduction type.'
        ];
    }

    public function updatedLoanDeductionLoanDeductionType($value)
    {
        if ($value === LoanDeductionType::OTHERS) {
            $this->showDescription = true;
        } else {
            $this->showDescription = false;
        }
    }

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'removeLoanDeduction'
        ];
    }

    protected function getLoan()
    {
        return Loan::find($this->loanId);
    }

    protected function getLoanDeductions()
    {
        $loanDeductions = LoanDeduction::where('loan_id', $this->loanId);
        if (in_array($this->typeFilter, LoanDeductionType::getValues())) {
            $loanDeductions = $loanDeductions->where('loan_deduction_type', $this->typeFilter);
        }
        return $loanDeductions->orderByDesc('created_at')->paginate();
    }

    protected function getFiles(): Paginator
    {
        $files = File::where('file_id', $this->loanId)->where('file_type', Loan::class)
            ->where('source_type', LoanDeduction::class);
        return $files->paginate();
    }

    public function addLoanDeduction()
    {
        $this->validate();

        $this->loanDeduction['loan_id'] = $this->loanId;
        $loanDeduction = new LoanDeduction($this->loanDeduction);
        $loanDeduction->save();
        
        $this->showDescription = false;

        if ($loan = $this->getLoan()) {
            $loan->net_proceeds = $loan->amount - $loan->total_deduction_amount;
            $loan->save();
        }

        $this->reset('loanDeduction');
        $this->dispatchBrowserEvent('reset-loan-deduction-select');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The loan deduction has been created.',
        ]);
    }

    public function confirmDelete(LoanDeduction $loanDeduction)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'title' => 'Remove Loan Deduction?',
            'showConfirmButton' => true,
            'onConfirmed' => 'removeLoanDeduction',
            'reverseButtons' => true,
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'data' => ['loanDeduction' => $loanDeduction->id]
        ]);
    }

    public function removeLoanDeduction($data)
    {
        if ($loanDeduction = LoanDeduction::find(Arr::get($data, 'data.loanDeduction'))) {

            $loanDeduction->delete();
    
            $this->loan->net_proceeds = $this->loan->amount - $this->loan->total_deduction_amount;
            $this->loan->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The loan deduction has been removed.',
            ]);
        }
    }

    public function saveLoan()
    {
        $validatedData = $this->validate(
            ['loan.disclosure_received_by' => ['bail', 'required']],
            ['loan.disclosure_received_by.required' => 'Provide who will received the loan.']
        );
        $this->loan->fill($validatedData);
        $this->loan->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The loan receiver has been updated.',
        ]);
    }

    public function mount($loanId)
    {
        $this->loanId = $loanId;
        $this->loan = $this->getLoan();
        $this->loan->disclosure_received_by = $this->loan->disclosure_received_by;
        $this->loanDeductionTypes = LoanDeductionType::getValues();
    }

    public function render()
    {
        $loanDeductions = $this->getLoanDeductions();
        $loanFiles = $this->getFiles();

        return view('livewire.loan-disclosures.loan-disclosure-form', compact('loanDeductions', 'loanFiles'));
    }
}
