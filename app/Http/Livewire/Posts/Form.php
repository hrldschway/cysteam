<?php

namespace App\Http\Livewire\Posts;

use App\Enums\PostType;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $post;

    protected function rules()
    {
        return [
            'post.title' => ['bail', 'required'],
            'post.type' => ['bail', 'required'],
            'post.content' => ['bail', 'required']
        ];
    }

    public function mount($postId = null)
    {
        $this->post = Post::findOrNew($postId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->post->id ? 
            'The post was successfully updated.' :
            'The post was successfully created.';

        $this->post->posted_by = Auth::user()->id;
        $this->post->save();

        $this->closeModal();
        $this->emitTo('posts.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

        return redirect()->route('posts.show', $this->post->id);
    }

    public function render()
    {
        $postTypes = PostType::getValues();

        return view('livewire.posts.form', 
            compact('postTypes')
        );
    }
}
