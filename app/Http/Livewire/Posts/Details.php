<?php

namespace App\Http\Livewire\Posts;

use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Details extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $post;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePost',
            'deleteFile',
            'publishPost',
            'unpublishPost'
        ];
    }

    public function mount($postId)
    {
        $this->post = Post::find($postId);
    }

    public function confirmDeleteFile(Post $post)
    {
        $this->alert('warning', 'Remove Post Photo', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Are you sure you want to do this. Continue?',
            'confirmButtonText' => 'Remove',
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'deleteFile',
            'onDismissed' => '',
            'data' => ['postId' => $post->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($post = Post::find(Arr::get($data, 'data.postId'))) {
            $post->media = null;
            if ($post->file) {
                $post->file->delete();
            }
            $post->save();

            $this->emitTo('posts.details', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The evacuation photo has been removed.',
            ]);
        }
    }

    public function publish(Post $post)
    {
        $this->alert('warning', 'Publish Post', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'text' => 'Are you sure you want to do this?',
            'confirmButtonText' => 'Yes',
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'publishPost',
            'onDismissed' => '',
            'data' => ['postId' => $post->id]
        ]);
    }

    public function publishPost($data)
    {
        if ($post = Post::find(Arr::get($data, 'data.postId'))) {
            $post->is_published = true;
            $post->published_at = Carbon::parse(now())->format('Y-m-d H:i:s');
            $post->save();

            $this->emitTo('posts.details', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The post was successfully unpublished.',
            ]);
        }
    }

    public function unpublish(Post $post)
    {
        $this->alert('warning', 'Unpublish Post', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'text' => 'Are you sure you want to do this?',
            'confirmButtonText' => 'Yes',
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'unpublishPost',
            'onDismissed' => '',
            'data' => ['postId' => $post->id]
        ]);
    }

    public function unpublishPost($data)
    {
        if ($post = Post::find(Arr::get($data, 'data.postId'))) {
            $post->is_published = false;
            $post->published_at = null;
            $post->save();

            $this->emitTo('posts.details', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The post was successfully unpublished.',
            ]);
        }
    }

    public function delete(Post $post)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Post',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePost',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['post' => $post->id]
        ]);
    }

    public function deletePost($data)
    {
        if ($post = Post::find(Arr::get($data, 'data.post'))) {
            $post->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The post has been deleted.',
            ]);

            return redirect()->route('posts.index');
        }
    }

    public function render()
    {
        $readers = $this->post->readByUsers()
            ->where('user_id', '!=', $this->post->posted_by)
            ->orderBy('post_user.read_at', 'desc')
            ->paginate(15);

        return view('livewire.posts.details', 
            compact('readers'));
    }
}
