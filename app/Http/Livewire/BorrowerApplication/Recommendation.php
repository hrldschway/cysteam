<?php

namespace App\Http\Livewire\BorrowerApplication;

use App\Enums\BorrowerApplicationState;
use App\Models\BorrowerApplication;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Recommendation extends ModalComponent
{
    use LivewireAlert;

    public $borrowerApplicationId;
    public bool $viewMode;
    public $isRecommended;
    public $suggestedAmount, $recommendationAmount, $recommendationMessage;

    protected function rules()
    {
        return [
            'isRecommended' => ['bail', 'required', 'boolean'],
            'recommendationAmount' => ['bail', 'required_if:isRecommended,' . 1, 'nullable', 'numeric', 'gt:0'],
            'recommendationMessage' => ['bail', 'required_if:isRecommended,' . 1],
        ];
    }

    protected function messages()
    {
        return [
            'recommendationAmount.required_if' => 'Fill out the recommended amount.',
            'recommendationAmount.gt' => 'Please enter a valid amount.',
            'recommendationMessage.required_if' => 'Fill out the recommendation message.'
        ];
    }

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function getListeners()
    {
        return [
            'setRecommendationMessage',
            'refreshRecommendation'
        ];
    }

    public function refreshRecommendation()
    {
        $this->emitTo('borrower-application.index', 'refreshBorrowerApplications');
        $refresh;
    }

    public function updatedIsRecommended($value)
    {
        $this->dispatchBrowserEvent('recommendation-message-textarea');
    }

    public function setRecommendationMessage($data)
    {
        $this->recommendationMessage = Arr::get($data, 'recommendationMessage');
    }

    public function editRecommendation()
    {
        $this->viewMode = false;
        if ($borrowerApplication = BorrowerApplication::find($this->borrowerApplicationId)) {
            $this->recommendationAmount = $borrowerApplication->recommended_amount;
            $this->dispatchBrowserEvent('recommendation-message-textarea', ['recommendationMessage' => $borrowerApplication->recommendation_message]);
        }
    }

    public function saveRecommendation()
    {
        $this->validate();
        if ($borrowerApplication = BorrowerApplication::find($this->borrowerApplicationId)) {
            $borrowerApplication->is_recommended = $this->isRecommended;
            $borrowerApplication->recommended_amount = $this->recommendationAmount;
            $borrowerApplication->recommendation_message = $this->recommendationMessage;
            if ($borrowerApplication->state == BorrowerApplicationState::IN_PROGRESS) {
                $borrowerApplication->state = BorrowerApplicationState::FOR_APPROVAL;
            }
            $borrowerApplication->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Recommendation has been created.',
            ]);

            $this->closeModal();
            $this->refreshRecommendation();
        }
    }

    public function mount($borrowerApplicationId, $viewMode = false)
    {
        $this->borrowerApplicationId = $borrowerApplicationId;
        $this->viewMode = $viewMode;
        if ($borrowerApplication = BorrowerApplication::find($borrowerApplicationId)) {
            $this->isRecommended = $borrowerApplication->is_recommended;
            $this->recommendationMessage = $borrowerApplication->recommendation_message;
            $this->suggestedAmount = $borrowerApplication->requested_amount;
        }
    }

    public function render()
    {
        return view('livewire.borrower-application.recommendation');
    }
}
