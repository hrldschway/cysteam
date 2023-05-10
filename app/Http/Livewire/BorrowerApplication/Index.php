<?php

namespace App\Http\Livewire\BorrowerApplication;

use App\Enums\BorrowerApplicationState;
use App\Enums\BorrowerPrefixType;
use App\Enums\LoanState;
use App\Models\Borrower;
use App\Models\BorrowerApplication;
use App\Models\CollectionGroup;
use App\Models\Customer;
use App\Traits\CustomWithPagination;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
	use LivewireAlert, CustomWithPagination;

	public $search;

	public $filterByState = 'All';

	public $filterByRequirementSubmitted = 'All';

	public $filterByRequirementReviewed = 'All';

	public $filterByRecommended = 'All';

	public $startDateRange;

	public $endDateRange;

    public $filterToggle;

	protected $paginationTheme  = 'bootstrap';

	protected $queryString = [
		'page' => ['except' => 1],
		'search' => ['except' => ''],
		'filterByState' => ['except' => 'All'],
		'filterByRequirementSubmitted' => ['except' => 'All'],
		'filterByRequirementReviewed' => ['except' => 'All'],
		'filterByRecommended' => ['except' => 'All'],
		'startDateRange' => ['except' => null],
		'endDateRange' => ['except' => null],
	];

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
			'refreshBorrowerApplications',
			'saveBorrowerApplicationRequestedAmount',
			'setBorrowerApplicationAttribute',
			'saveBorrowerApplicationState',
			'saveBorrowerApplicationApprovedAmount',
			'saveBorrowerApplicationReleaseDate'
		];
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
		$this->alert('info', 'Approved Amount', [
			'showConfirmButton' => true,
			'showCancelButton' => true,
			'position' => 'center',
			'toast' => false,
			'confirmButtonText' => 'Save',
			'onConfirmed' => 'saveBorrowerApplicationApprovedAmount',
			'reverseButtons' => true,
			'input' => 'text',
			'inputValue' => $approvedAmount = BorrowerApplication::select('approved_amount')
				->where('id', $borrowerApplicationId)->pluck('approved_amount')->first(),
			'inputValidator' => '(value) => new Promise((resolve) => ' .
				'  resolve(' .
				'    (/^[1-9]\d*(((,\d{3}){1})?(\.\d{0,2})?)$/.test(value) && value >= 0) ?' .
				'    undefined : "Please enter a valid amount."' .
				'  )' .
				')',
			'inputPlaceholder' => 'Enter amount.',
			'allowOutsideClick' => false,
			'timer' => null,
			'data' => ['borrowerApplicationId' => $borrowerApplicationId]
		]);
	}

    public function toggleFilters()
    {
        $this->filterToggle = !$this->filterToggle;
        if ($this->filterToggle) {
			$this->dispatchBrowserEvent('render-filter-inputs');
        }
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
		}
	}

	public function setBorrowerApplicationAttribute($data)
	{
		if ($borrowerApplication = BorrowerApplication::find(Arr::get($data, 'data.borrowerApplicationId'))) {
			$borrowerApplication->{Arr::get($data, 'data.attributeName')} = Arr::get($data, 'data.attributeValue');
			$borrowerApplication->save();
		}
	}

	public function saveBorrowerApplicationState($data)
	{
		if ($borrowerApplication = BorrowerApplication::find(Arr::get($data, 'data.borrowerApplicationId'))) {
			$borrowerApplication->state = Arr::get($data, 'value');
			$borrowerApplication->save();

			$borrowerApplication->loan->state = Arr::get($data, 'value');
			$borrowerApplication->loan->save();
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

			$borrowersCount = Borrower::whereHas('loans', function ($query) {
				$query->where('loan_number', '!=', null);
			})->where('borrower_prefix', $borrower->borrower_prefix)->count(); 

			$borrowerLoansCount = $borrower->loans()->where('loan_number', '!=', null)->count();

			if ($borrowerLoansCount == 0) {
				$borrower->borrower_no = $borrower->borrower_no . str_pad($borrowersCount + 1, 6, '0', STR_PAD_LEFT);
			}

			$borrower->save();

			if ($loan = $borrowerApplication->loan) {
				$loansCount = $borrower->loans()->count();
				$loanNo = 'LN' . str_pad($loansCount, 2, '0', STR_PAD_LEFT);
				$loan->loan_number = $loanNo . $borrower->borrower_no;
				$loan->state = LoanState::OPEN;
				$loan->save();
			}

			if ($loan->loan_number) {
				$customer = Customer::find($loan->borrower->customer->id);
				
				$collectionGroup = new CollectionGroup();
				$collectionGroup->customer_id = $customer->id;
				$collectionGroup->name = $loan->loan_number;
				$collectionGroup->save();
			}
		}
	}

	public function saveBorrowerApplicationReceiveDate(int $borrowerApplicationId, $receivedDate)
	{
		if ($borrowerApplication = BorrowerApplication::find($borrowerApplicationId)) {
			$borrowerApplication->received_date = Carbon::parse($receivedDate)->format('Y-m-d');
			$borrowerApplication->save();
		}
	}

	public function filteredBorrowerApplications()
	{
		$borrowerApplications = BorrowerApplication::searchBorrowerApplications($this->search)
			->when($this->filterByState != 'All', function ($query) {
				$query->where('state', $this->filterByState);
			})->when($this->filterByRequirementSubmitted != 'All', function ($query) {
				$query->when($this->filterByRequirementSubmitted == 'isSubmitted', function ($query) {
					$query->where('is_requirement_submitted', 1);
				});
				$query->when($this->filterByRequirementSubmitted == 'notSubmitted', function ($query) {
					$query->where('is_requirement_submitted', 0);
				});
			})->when($this->filterByRequirementReviewed != 'All', function ($query) {
				$query->when($this->filterByRequirementReviewed == 'isReviewed', function ($query) {
					$query->where('is_requirement_reviewed', 1);
				});
				$query->when($this->filterByRequirementReviewed == 'notReviewed', function ($query) {
					$query->where('is_requirement_reviewed', 0);
				});
			})->when($this->filterByRecommended != 'All', function ($query) {
				$query->when($this->filterByRecommended == 'isRecommended', function ($query) {
					$query->where('is_recommended', 1);
				});
				$query->when($this->filterByRecommended == 'notRecommended', function ($query) {
					$query->where('is_recommended', 0);
				});
			});
		if (checkIfValidDate($this->startDateRange) && checkIfValidDate($this->endDateRange)) {
			$borrowerApplications = $borrowerApplications
				->whereBetween('released_date', [$this->startDateRange, $this->endDateRange]);
		}

		return $borrowerApplications->latest()->paginate();
	}

	public function mount()
	{
		$this->filterToggle = false;
	}

	public function render()
	{
		$borrowerApplicationStates = BorrowerApplicationState::getValues();

		$borrowerApplications = $this->filteredBorrowerApplications();

		return view('livewire.borrower-application.index', compact('borrowerApplications', 'borrowerApplicationStates'));
	}
}
