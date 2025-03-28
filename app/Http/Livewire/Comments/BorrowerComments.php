<?php

namespace App\Http\Livewire\Comments;

use App\Models\Comment;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class BorrowerComments extends Component
{
    use LivewireAlert;

    public $modelId;
    public $modelType;
    public $commentMessage = '';
    public $commentTab = 'textarea';

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'removeComment'
        ];
    }

    public function changeTab($value)
    {
        $this->commentTab = $value;
        $this->dispatchBrowserEvent('render-summernote');
    }

    public function mount($modelId, $modelType)
    {
        $this->modelId = $modelId;
        $this->modelType = $modelType;
    }

    public function saveComment()
    {
        $comment = new Comment();
        $comment->comment = $this->commentMessage;
        $comment->commentable_type = $this->modelType;
        $comment->commentable_id = $this->modelId;
        $comment->user_id = auth()->user()->id;
        $comment->save();

        $this->commentMessage = '';
        $this->commentTab = 'textarea';
    }

    public function remove(Comment $comment)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Remove Your Comment',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'removeComment',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['comment' => $comment->id]
        ]);
    }

    public function removeComment($data)
    {
        if ($comment = Comment::find(Arr::get($data, 'data.comment'))) {
            $comment->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Your comment was successfully removed.',
            ]);
        }
    }

    public function render()
    {
        $comments = Comment::where('commentable_type', $this->modelType)
            ->where('commentable_id', $this->modelId)->orderBy('id')->get();

        return view('livewire.comments.borrower-comments', 
            compact('comments'));
    }
}
