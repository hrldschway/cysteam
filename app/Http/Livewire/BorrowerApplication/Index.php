<?php

namespace App\Http\Livewire\BorrowerApplication;

use App\Enums\BorrowerApplicationState;
use App\Enums\LoanState;
use App\Models\BorrowerApplication;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
	use WithPagination;

	public $search;

	public $filterByState = 'All';

	public $filterByRequirementSubmitted = 'All';

	public $filterByRequirementReviewed = 'All';

	public $filterByRecommended = 'All';

    public $startDateRange;

    public $endDateRange;

	public $borrowerApplicationId;

	public $requested_amount, $is_requirement_submitted,
		$is_requirement_reviewed, $is_recommended, $recommended_amount, 
		$recommendation_message, $state, $approved_amount, $released_date, $received_date;

	public $requestedAmountModal = false;

	public $requirementSubmittedModal = false;

	public $requirementReviewedModal = false;

	public $recommendedModal = false;

	public $recommendationMessageModal = false;

	public $recommendationMessage = '';

	public $stateModal = false;

	public $approvedAmountModal = false;

	public $releasedDateModal = false;

	public $receivedDateModal = false;

	public $suggestedAmount = 0;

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

	public function validateMultiple($fields){
		$validated = [];
		foreach($fields as $field){
			$validatedData = $this->validateOnly($field);
			$validated[ key($validatedData) ] = current($validatedData);
		}
		return $validated;
	}


	// Requested Amount
	public function openRequestedAmount($borrowerApplicationId)
	{
		$this->borrowerApplicationId = $borrowerApplicationId;
		$this->requestedAmountModal = true;
	}

	public function closeRequestedAmount()
	{
		$this->requestedAmountModal = false;
	}

	public function saveRequestedAmount()
	{
		$this->validateOnly('requested_amount');

		$borrowerApplication = BorrowerApplication::find($this->borrowerApplicationId);

		BorrowerApplication::updateOrCreate(['id' => $borrowerApplication->id], [
			'loan_id' => $borrowerApplication->loan_id,
			'state' => BorrowerApplicationState::IN_PROGRESS,
			'requested_amount' => $this->requested_amount,
			'released_date' => null,
			'received_date' => null
		]);

		$this->closeRequestedAmount();
	}


	// Requirement Subbmited
	public function openRequirementSubmittedModal($borrowerApplicationId)
	{
		$this->borrowerApplicationId = $borrowerApplicationId;
		$this->requirementSubmittedModal = true;
	}

	public function closeRequirementSubmittedModal()
	{
		$this->requirementSubmittedModal = false;
	}

	public function saveRequirementSubmitted()
	{
		$this->validateOnly('is_requirement_submitted');

		$borrowerApplication = BorrowerApplication::find($this->borrowerApplicationId);

		BorrowerApplication::updateOrCreate(['id' => $borrowerApplication->id], [
			'loan_id' => $borrowerApplication->loan_id,
			'requested_amount' => $borrowerApplication->requested_amount,
			'is_requirement_submitted' => $this->is_requirement_submitted,
			'state' => $borrowerApplication->state,
			'released_date' => null,
			'received_date' => null
		]);

		$this->closeRequirementSubmittedModal();
	}


	// Requirement Reviewed
	public function openRequirementReviewedModal($borrowerApplicationId)
	{
		$this->borrowerApplicationId = $borrowerApplicationId;
		$this->requirementReviewedModal = true;
	}

	public function closeRequirementReviewedModal()
	{
		$this->requirementReviewedModal = false;
	}

	public function saveRequirementReviewed()
	{
		$this->validateOnly('is_requirement_reviewed');

		$borrowerApplication = BorrowerApplication::find($this->borrowerApplicationId);

		BorrowerApplication::updateOrCreate(['id' => $borrowerApplication->id], [
			'loan_id' => $borrowerApplication->loan_id,
			'requested_amount' => $borrowerApplication->requested_amount,
			'is_requirement_submitted' => $borrowerApplication->is_requirement_submitted,
			'is_requirement_reviewed' => $this->is_requirement_reviewed,
			'state' => $borrowerApplication->state,
			'released_date' => null,
			'received_date' => null
		]);

		$this->closeRequirementReviewedModal();
	}


	// Recommended
	public function openRecommendedModal($borrowerApplicationId)
	{
		$this->borrowerApplicationId = $borrowerApplicationId;
		$borrowerApplication = BorrowerApplication::find($this->borrowerApplicationId);
		$this->suggestedAmount = $borrowerApplication->requested_amount;
		
		$this->recommendedModal = true;
	}

	public function closeRecommendedModal()
	{
		$this->recommendedModal = false;
	}

	public function saveRecommended()
	{
		$this->validateMultiple(['recommended_amount', 'recommendation_message']);

		$borrowerApplication = BorrowerApplication::find($this->borrowerApplicationId);

		BorrowerApplication::updateOrCreate(['id' => $borrowerApplication->id], [
			'loan_id' => $borrowerApplication->loan_id,
			'requested_amount' => $borrowerApplication->requested_amount,
			'is_requirement_submitted' => $borrowerApplication->is_requirement_submitted,
			'is_requirement_reviewed' => $borrowerApplication->is_requirement_reviewed,
			'is_recommended' => $this->is_recommended,
			'recommended_amount' => $this->recommended_amount,
			'recommendation_message' => $this->recommendation_message,
			'state' => BorrowerApplicationState::FOR_APPROVAL,
			'released_date' => null,
			'received_date' => null
		]);

		$this->closeRecommendedModal();
	}

	public function openRecommendationMessage($borrowerApplicationId)
	{
		$borrowerApplication = BorrowerApplication::find($borrowerApplicationId);
		$this->recommendationMessage = $borrowerApplication->recommendation_message;
		$this->recommendationMessageModal = true;
	}

	public function closeRecommendationModal()
	{
		$this->recommendationMessageModal = false;
	}


	// State
	public function openStateModal($borrowerApplicationId)
	{
		$this->borrowerApplicationId = $borrowerApplicationId;
		$this->stateModal = true;
	}

	public function closeStateModal()
	{
		$this->stateModal = false;
	}

	public function saveState()
	{
		$this->validateOnly('state');

		$borrowerApplication = BorrowerApplication::find($this->borrowerApplicationId);

		BorrowerApplication::updateOrCreate(['id' => $borrowerApplication->id], [
			'loan_id' => $borrowerApplication->loan_id,
			'requested_amount' => $borrowerApplication->requested_amount,
			'is_requirement_submitted' => $borrowerApplication->is_requirement_submitted,
			'is_requirement_reviewed' => $borrowerApplication->is_requirement_reviewed,
			'is_recommended' => $borrowerApplication->is_recommended,
			'recommended_amount' => $borrowerApplication->recommended_amount,
			'recommendation_message' => $borrowerApplication->recommendation_message,
			'state' => $this->state,
			'released_date' => null,
			'received_date' => null
		]);

		$borrowerApplication->loan->state = $this->state;
		$borrowerApplication->loan->save();

		$this->closeStateModal();
	}


	// Approved Amount
	public function openApprovedAmountModal($borrowerApplicationId)
	{
		$this->borrowerApplicationId = $borrowerApplicationId;
		$this->approvedAmountModal = true;
	}

	public function closeApprovedAmountModal()
	{
		$this->approvedAmountModal = false;
	}

	public function saveApprovedAmount()
	{
		$this->validateOnly('approved_amount');

		$borrowerApplication = BorrowerApplication::find($this->borrowerApplicationId);

		BorrowerApplication::updateOrCreate(['id' => $borrowerApplication->id], [
			'loan_id' => $borrowerApplication->loan_id,
			'requested_amount' => $borrowerApplication->requested_amount,
			'is_requirement_submitted' => $borrowerApplication->is_requirement_submitted,
			'is_requirement_reviewed' => $borrowerApplication->is_requirement_reviewed,
			'is_recommended' => $borrowerApplication->is_recommended,
			'recommended_amount' => $borrowerApplication->recommended_amount,
			'recommendation_message' => $borrowerApplication->recommendation_message,
			'state' => $borrowerApplication->state,
			'approved_amount' => $this->approved_amount,
			'released_date' => null,
			'received_date' => null
		]);

		$this->closeApprovedAmountModal();
	}


	// Released Date
	public function openReleasedDateModal($borrowerApplicationId)
	{
		$this->borrowerApplicationId = $borrowerApplicationId;
		$this->releasedDateModal = true;
	}

	public function closeReleasedDateModal()
	{
		$this->releasedDateModal = false;
	}

	public function saveReleasedDate()
	{
		$this->validateOnly('released_date');

		$borrowerApplication = BorrowerApplication::find($this->borrowerApplicationId);

		BorrowerApplication::updateOrCreate(['id' => $borrowerApplication->id], [
			'loan_id' => $borrowerApplication->loan_id,
			'requested_amount' => $borrowerApplication->requested_amount,
			'is_requirement_submitted' => $borrowerApplication->is_requirement_submitted,
			'is_requirement_reviewed' => $borrowerApplication->is_requirement_reviewed,
			'is_recommended' => $borrowerApplication->is_recommended,
			'recommended_amount' => $borrowerApplication->recommended_amount,
			'recommendation_message' => $borrowerApplication->recommendation_message,
			'state' => $borrowerApplication->state,
			'approved_amount' => $borrowerApplication->approved_amount,
			'released_date' => $this->released_date,
			'received_date' => null
		]);

		$borrowerApplication->loan->state = LoanState::OPEN;
		$borrowerApplication->loan->save();

		$this->closeReleasedDateModal();
	}


	// Received Date
	public function openReceivedDateModal($borrowerApplicationId)
	{
		$this->borrowerApplicationId = $borrowerApplicationId;
		$this->receivedDateModal = true;
	}

	public function closeReceivedDateModal()
	{
		$this->receivedDateModal = false;
	}

	public function saveReceivedDate()
	{
		$this->validateOnly('received_date');

		$borrowerApplication = BorrowerApplication::find($this->borrowerApplicationId);

		BorrowerApplication::updateOrCreate(['id' => $borrowerApplication->id], [
			'loan_id' => $borrowerApplication->loan_id,
			'requested_amount' => $borrowerApplication->requested_amount,
			'is_requirement_submitted' => $borrowerApplication->is_requirement_submitted,
			'is_requirement_reviewed' => $borrowerApplication->is_requirement_reviewed,
			'is_recommended' => $borrowerApplication->is_recommended,
			'recommended_amount' => $borrowerApplication->recommended_amount,
			'recommendation_message' => $borrowerApplication->recommendation_message,
			'state' => $borrowerApplication->state,
			'approved_amount' => $borrowerApplication->approved_amount,
			'released_date' => $borrowerApplication->released_date,
			'received_date' => $this->received_date
		]);

		$this->closeReceivedDateModal();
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

	public function render()
	{
		$borrowerApplicationStates = BorrowerApplicationState::getValues();

		$borrowerApplications = $this->filteredBorrowerApplications();

		return view('livewire.borrower-application.index', compact('borrowerApplications', 'borrowerApplicationStates'));
	}
}
