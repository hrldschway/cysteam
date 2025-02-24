<?php

namespace App\Http\Livewire\Posts;

use App\Models\Post;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $posts = Post::searchPosts($this->search)
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->paginate(4);

        return view('livewire.posts.index', compact('posts'));
    }
}
