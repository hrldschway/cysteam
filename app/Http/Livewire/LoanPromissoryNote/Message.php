<?php

namespace App\Http\Livewire\LoanPromissoryNote;

use Livewire\Component;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Message extends ModalComponent
{
    use LivewireAlert;

    public $loanPromissoryNoteId;
    public bool $viewMode;
    public $loanId, $message;

    protected function rules()
    {
        return [
            'message' => ['bail', 'required'],
        ];
    }

    protected function messages()
    {
        return [
            'message.required' => 'Fill out the recommendation message.'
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
            $this->recommendationAmount = $borrowerApplication->recommended_amount;
            $this->recommendationMessage = $borrowerApplication->recommendation_message;
            $this->suggestedAmount = $borrowerApplication->requested_amount;
        }
    }
    public function render()
    {
        return view('livewire.loan-promissory-note.message');
    }
}
