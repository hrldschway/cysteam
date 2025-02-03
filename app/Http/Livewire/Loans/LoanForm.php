<?php

namespace App\Http\Livewire\Loans;

use App\Enums\RepaymentFrequencyEnum;
use App\Models\Borrower;
use App\Traits\CreatesLoan;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class LoanForm extends ModalComponent
{
  use CreatesLoan, LivewireAlert;

  public $borrowerId, $amount;

  public $interest, $interestMethod, $vatPercentage, $firstDueDate, $terms, $termsType, $repaymentFrequency;

  protected function rules()
  {
    return [
      'amount' => ['bail', 'required', 'numeric', 'gt:0'],
      'interest' => ['bail', 'required', 'numeric'],
      'vatPercentage' => ['bail', 'nullable', 'numeric'],
      'firstDueDate' => ['bail', 'required', 'date'],
      'terms' => ['bail', 'required', 'numeric'],
      'termsType' => ['bail', 'required'],
      'repaymentFrequency' => ['bail', 'required']
    ];
  }

  protected function getMessages()
  {
    return [
      'amount.required' => 'Enter amount to loan.',
      'amount.numeric' => 'Enter a valid amount.',
      'amount.gt' => 'Enter a valid amount.'
    ];
  }

  /**
   * Supported: 'sm', 'md', 'lg', 'xl', '2xl', '3xl', '4xl', '5xl', '6xl', '7xl'
   */
  public static function modalMaxWidth(): string
  {
    return '3xl';
  }

  public function save()
  {
    $this->validate();

    $borrower = Borrower::find($this->borrowerId);
    $this->createFullyPaidLoan(
      $borrower,
      $this->amount,
      $this->interest,
      $this->vatPercentage,
      $this->interestMethod,
      $this->firstDueDate,
      $this->terms,
      $this->termsType,
      RepaymentFrequencyEnum::fromValue($this->repaymentFrequency),
    );

    $this->emitTo('loans.loan-index', 'refresh');
    $this->closeModal();
    $this->alert('success', '', [
      'position' => 'center',
      'timer' => 3000,
      'toast' => false,
      'text' => 'Loan has been created.',
    ]);
  }

  public function mount($borrowerId)
  {
    $this->borrowerId = $borrowerId;
  }

  public function render()
  {
    return view('livewire.loans.loan-form');
  }
}
