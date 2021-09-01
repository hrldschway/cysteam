<?php

namespace App\Http\Livewire\Category;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryItems extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $categoryId;

    public function mount($categoryId)
    {
        $this->categoryId = $categoryId;
    }

    public function render(Category $category)
    {
        $category = Category::find($this->categoryId);

        $items = $category->items($this->search)->latest()->paginate(15);

        return view('livewire.category.category-items', compact('category', 'items'));
    }
}
