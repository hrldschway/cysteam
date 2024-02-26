<?php

namespace App\Http\Livewire\PurchaseRequests;

use App\Enums\PurchaseRequestState;
use App\Models\Comment;
use App\Models\PurchaseRequest;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class RejectionComment extends ModalComponent
{
    use LivewireAlert;

    public $purchaseRequest;
    public $rejectionComment;

    protected function rules()
    {
        return [
            'rejectionComment' => ['bail', 'required']
        ];
    }

    public function mount($purchaseRequestId)
    {
        $this->purchaseRequest = PurchaseRequest::find($purchaseRequestId);
    }

    public function reject()
    {
        $this->validate();

        $purchaseRequest = $this->purchaseRequest;
        $purchaseRequest->state = PurchaseRequestState::getValue('REJECTED');
        $purchaseRequest->save();

        $comment = new Comment();
        $comment->comment = $this->rejectionComment;
        $comment->user_id = auth()->user()->id;
        $comment->commentable_id = $purchaseRequest->id;
        $comment->commentable_type = get_class($purchaseRequest);
        $comment->save();

        $this->closeModal();
        $this->emitTo('purchase-requests.details', 'refresh');
        $this->emitTo('purchase-requests.details', 'refresh');
        $this->emitTo('comments.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The purchase request was successfully rejected.',
        ]);
    }

    public function render()
    {
        return view('livewire.purchase-requests.rejection-comment');
    }
}
