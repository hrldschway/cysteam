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
            'recommendationAmount' => ['bail', 'nullable', 'numeric'],
            'recommendationMessage' => ['bail', 'required'],
        ];
    }

    protected function messages()
    {
        return [
            'recommendationAmount.numeric' => 'Fill out the recommended amount.',
            'recommendationMessage.required' => 'Fill out the recommendation message.'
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

    public function setRecommendationMessage($data)
    {
        $this->recommendationMessage = Arr::get($data, 'recommendationMessage');
    }

    public function editRecommendation()
    {
        $this->viewMode = false;
        $this->dispatchBrowserEvent('render-recommendation-message-textarea');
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

            $this->emitTo('borrower-application.details', 'refresh');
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
        $this->isRecommended = true;
        if ($borrowerApplication = BorrowerApplication::find($borrowerApplicationId)) {
            if ($borrowerApplication->recommended_amount != null) {
                $this->recommendationAmount = $borrowerApplication->recommended_amount;
            } else {
                $this->recommendationAmount = $borrowerApplication->requested_amount;
            }
            $this->recommendationMessage = $borrowerApplication->recommendation_message;
            $this->suggestedAmount = $borrowerApplication->requested_amount;
        }
    }

    public function render()
    {
        return view('livewire.borrower-application.recommendation');
    }
}
