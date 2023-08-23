<?php

namespace App\Http\Livewire\Category;

use App\Models\Category;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteCategory'
        ];
    }
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Category $category)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Category',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCategory',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['category' => $category->id]
        ]);
    }

    public function deleteCategory($data)
    {
        if ($category = Category::find(Arr::get($data, 'data.category'))) {
            $category->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The category has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $categories = Category::searchCategories($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.category.index', compact('categories'));
    }
}
