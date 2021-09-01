<?php

namespace App\Http\Livewire\Category;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($categoryId)
    {
        session()->flash('status', 'Category was deleted!');

        Category::find($categoryId)->delete();
    }

    public function confirm($categoryId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['categoryId' => $categoryId]);
    }

    public function render()
    {
        $categories = Category::searchCategories($this->search)->latest()->paginate(15);

        return view('livewire.category.index', compact('categories'));
    }
}
