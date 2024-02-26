<?php

namespace App\Http\Livewire\Comments;

use App\Models\Comment;
use Livewire\Component;

class Index extends Component
{
    public $modelId;
    public $modelType;
    public $commentMessage = '';

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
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
    }

    public function removeComment($commentId)
    {
        $comment = Comment::find($commentId);
        $comment->delete();
    }

    public function render()
    {
        $comments = Comment::where('commentable_type', $this->modelType)
            ->where('commentable_id', $this->modelId)->orderBy('id')->get();

        return view('livewire.comments.index', compact('comments'));
    }
}
