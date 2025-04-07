<?php

namespace App\Http\Livewire\BorrowerApplication;

use App\Enums\BorrowerApplicationState;
use App\Enums\LoanState;
use App\Models\BorrowerApplication;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Details extends Component
{
  use LivewireAlert;

  public $loan;
  public $borrowerApplication;
  public $borrower;

  protected function rules()
  {
    return [
      'requested_amount' => ['bail', 'required', 'numeric'],
      'is_requirement_submitted' => ['bail', 'required'],
      'is_requirement_reviewed' => ['bail', 'required'],
      'is_recommended' => ['bail', 'required'],
      'recommended_amount' => ['bail', 'required', 'numeric'],
      'recommendation_message' => ['bail', 'required'],
      'state' => ['bail', 'required'],
      'approved_amount' => ['bail', 'required', 'numeric'],
      'released_date' => ['bail', 'required'],
      'received_date' => ['bail', 'required']
    ];
  }

  protected function getListeners()
  {
    return [
      'refresh' => '$refresh',
      'refreshBorrowerApplications',
      'saveBorrowerApplicationRequestedAmount',
      'setBorrowerApplicationAttribute',
      'saveBorrowerApplicationState',
      'saveBorrowerApplicationApprovedAmount',
      'saveBorrowerApplicationReleaseDate'
    ];
  }

  public function mount($loanId, $borrowerApplicationId)
  {
    $this->loan = Loan::find($loanId);
    $this->borrowerApplication = BorrowerApplication::find($borrowerApplicationId);
    $this->borrower = $this->loan->borrower;
  }

  public function validateBorrowerApplicationReleaseDate($attributes = [])
  {
    $validator = Validator::make($attributes, [
      'releasedDate' => ['required']
    ], [
      'releasedDate.required' => 'Fill out the release date.'
    ]);
    return $validator->errors()->first();
  }

  public function refreshBorrowerApplications()
  {
    $this->render();
  }

  public function openRequestedAmount(int $borrowerApplicationId)
  {
    $this->alert('info', 'Requested Amount', [
      'showConfirmButton' => true,
      'showCancelButton' => true,
      'position' => 'center',
      'toast' => false,
      'confirmButtonText' => 'Save',
      'onConfirmed' => 'saveBorrowerApplicationRequestedAmount',
      'reverseButtons' => true,
      'input' => 'text',
      'inputValue' => $requestedAmount = BorrowerApplication::select('requested_amount')
        ->where('id', $borrowerApplicationId)->pluck('requested_amount')->first(),
      'inputValidator' => '(value) => new Promise((resolve) => ' .
        '  resolve(' .
        '    (/^[1-9]\d*(((,\d{3}){1})?(\.\d{0,2})?)$/.test(value) && value > 0) ?' .
        '    undefined : "Please enter a valid amount."' .
        '  )' .
        ')',
      'inputPlaceholder' => 'Enter requested amount.',
      'allowOutsideClick' => false,
      'timer' => null,
      'data' => ['borrowerApplicationId' => $borrowerApplicationId]
    ]);
  }

  public function openRequirementSubmitted(int $borrowerApplicationId)
  {
    $this->alert('info', 'Are Requirements Submitted?', [
      'showConfirmButton' => true,
      'showCancelButton' => true,
      'position' => 'center',
      'toast' => false,
      'confirmButtonText' => 'Yes',
      'onConfirmed' => 'setBorrowerApplicationAttribute',
      'reverseButtons' => true,
      'allowOutsideClick' => false,
      'timer' => null,
      'data' => [
        'borrowerApplicationId' => $borrowerApplicationId,
        'attributeName' => 'is_requirement_submitted',
        'attributeValue' => true
      ]
    ]);
  }

  public function openRequirementReviewed(int $borrowerApplicationId)
  {
    $this->alert('info', 'Are Requirements Reviewed?', [
      'showConfirmButton' => true,
      'showCancelButton' => true,
      'position' => 'center',
      'toast' => false,
      'confirmButtonText' => 'Yes',
      'onConfirmed' => 'setBorrowerApplicationAttribute',
      'reverseButtons' => true,
      'allowOutsideClick' => false,
      'timer' => null,
      'data' => [
        'borrowerApplicationId' => $borrowerApplicationId,
        'attributeName' => 'is_requirement_reviewed',
        'attributeValue' => true
      ]
    ]);
  }

  public function openState(int $borrowerApplicationId)
  {
    $this->alert('info', 'Select State', [
      'showConfirmButton' => true,
      'showCancelButton' => true,
      'position' => 'center',
      'toast' => false,
      'confirmButtonText' => 'Save',
      'onConfirmed' => 'saveBorrowerApplicationState',
      'input' => 'select',
      'reverseButtons' => true,
      'inputOptions' => [
        BorrowerApplicationState::APPROVED => BorrowerApplicationState::APPROVED,
        BorrowerApplicationState::REJECTED => BorrowerApplicationState::REJECTED
      ],
      'inputValidator' => '(value) => new Promise((resolve) => ' .
        '  resolve(' .
        '    value ?' .
        '    undefined : "Please select a state."' .
        '  )' .
        ')',
      'inputPlaceholder' => 'Select state.',
      'allowOutsideClick' => false,
      'timer' => null,
      'data' => ['borrowerApplicationId' => $borrowerApplicationId]
    ]);
  }

  public function openApprovedAmount(int $borrowerApplicationId)
	{
		// Retrieve the application in a single query
		$application = BorrowerApplication::select('recommended_amount', 'approved_amount')
			->find($borrowerApplicationId);

		if (!$application) {
			$this->alert('error', 'Error', ['text' => 'Application not found.']);
			return;
		}

		$recommendedAmount = $application->recommended_amount;
		$approvedAmount = $application->approved_amount;

		$this->alert('info', 'Approved Amount', [
			'text' => 'Recommended Amount: ' . money($recommendedAmount, 'PHP'),
			'showConfirmButton' => true,
			'showCancelButton' => true,
			'position' => 'center',
			'toast' => false,
			'confirmButtonText' => 'Save',
			'onConfirmed' => 'saveBorrowerApplicationApprovedAmount',
			'reverseButtons' => true,
			'input' => 'text',
			'inputValue' => $approvedAmount ?? $recommendedAmount,
			'inputValidator' => <<<JS
			(value) => new Promise((resolve) => {
				const validFormat = /^[1-9]\d*(\.\d{0,2})?$/.test(value);
				const numericValue = parseFloat(value.replace(/,/g, ''));
				if (!validFormat || isNaN(numericValue) || numericValue < 0 || numericValue > $recommendedAmount) {
					resolve("Please enter a valid amount that does not exceed the recommended amount.");
				} else {
					resolve();
				}
			})
			JS,
			'inputPlaceholder' => 'Enter amount.',
			'allowOutsideClick' => false,
			'timer' => null,
			'data' => ['borrowerApplicationId' => $borrowerApplicationId]
		]);
	}

  public function openReleaseDate(int $borrowerApplicationId)
  {
    $borrowerApplication = BorrowerApplication::select('id', 'received_date', 'released_date')
      ->where('id', $borrowerApplicationId)->first();
    $this->dispatchBrowserEvent('release-date-input-field', compact('borrowerApplication'));
  }

  public function openReceiveDate(int $borrowerApplicationId)
  {
    $borrowerApplication = BorrowerApplication::select('id', 'received_date', 'released_date')
      ->where('id', $borrowerApplicationId)->first();
    $this->dispatchBrowserEvent('receive-date-input-field', compact('borrowerApplication'));
  }

  public function saveBorrowerApplicationRequestedAmount($data)
  {
    if ($borrowerApplication = BorrowerApplication::find(Arr::get($data, 'data.borrowerApplicationId'))) {
      $borrowerApplication->requested_amount = Str::replace(',', '', Arr::get($data, 'value'));
      $borrowerApplication->save();

      $this->emitTo('borrower-application.details', 'refresh');
    }
  }

  public function setBorrowerApplicationAttribute($data)
  {
    if ($borrowerApplication = BorrowerApplication::find(Arr::get($data, 'data.borrowerApplicationId'))) {
      $borrowerApplication->{Arr::get($data, 'data.attributeName')} = Arr::get($data, 'data.attributeValue');
      $borrowerApplication->save();

      $this->emitTo('borrower-application.details', 'refresh');
    }
  }

  public function saveBorrowerApplicationState($data)
  {
    if ($borrowerApplication = BorrowerApplication::find(Arr::get($data, 'data.borrowerApplicationId'))) {
      $borrowerApplication->state = Arr::get($data, 'value');
      $borrowerApplication->save();

      $borrowerApplication->loan->state = Arr::get($data, 'value');
      $borrowerApplication->loan->save();

      $this->emitTo('borrower-application.details', 'refresh');
    }
  }

  public function saveBorrowerApplicationApprovedAmount($data)
  {
    if ($borrowerApplication = BorrowerApplication::find(Arr::get($data, 'data.borrowerApplicationId'))) {
      $borrowerApplication->approved_amount = Str::replace(',', '', Arr::get($data, 'value'));
      $borrowerApplication->save();

      if ($loan = $borrowerApplication->loan) {
        $loan->amount = Str::replace(',', '', Arr::get($data, 'value'));
        $loan->save();

        $this->emitTo('borrower-application.details', 'refresh');
      }
    }
  }

  public function saveBorrowerApplicationReleaseDate(int $borrowerApplicationId, $releasedDate)
  {
    if ($borrowerApplication = BorrowerApplication::find($borrowerApplicationId)) {
      $editMode = $borrowerApplication->released_date ? true : false;
      $borrowerApplication->released_date = Carbon::parse($releasedDate)->format('Y-m-d');
      $borrowerApplication->save();

      $borrower = $borrowerApplication->loan->borrower;

      if ($loan = $borrowerApplication->loan) {
        $loansCount = $borrower->loans()->count();
        $loanNo = 'LN' . str_pad($loansCount, 2, '0', STR_PAD_LEFT);
        $loan->loan_number = $loanNo . $borrower->borrower_no;
        if (!in_array($loan->state, [LoanState::FULLY_PAID, LoanState::CANCELLED])) {
          $loan->state = LoanState::OPEN;
        }
        $loan->save();

        $this->emitTo('borrower-application.details', 'refresh');
      }
    }
  }

  public function saveBorrowerApplicationReceiveDate(int $borrowerApplicationId, $receivedDate)
  {
    if ($borrowerApplication = BorrowerApplication::find($borrowerApplicationId)) {
      $borrowerApplication->received_date = Carbon::parse($receivedDate)->format('Y-m-d');
      $borrowerApplication->save();

      $this->emitTo('borrower-application.details', 'refresh');
    }
  }

  public function render()
  {
    return view('livewire.borrower-application.details');
  }
}
