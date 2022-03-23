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

    public $isModal = false;

    public $categoryId;

    public $name;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->categoryId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        Category::updateOrCreate(['id' => $this->categoryId], [
            'name' => $this->name,
        ]);

        session()->flash('message', $this->categoryId ? 'Category was updated.' : 'Category was created.');

        $this->resetForm();

        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($categoryId)
    {
        $categorie = Category::find($categoryId);
        $this->categoryId = $categoryId;

        $this->name = $categorie->name;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($categoryId)
    {
        session()->flash('message', 'Category was deleted!');

        Category::find($categoryId)->delete();
    }

    public function confirm($categoryId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['categoryId' => $categoryId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $categories = Category::searchCategories($this->search)->latest()->paginate(15);

        return view('livewire.category.index', compact('categories'));
    }
}
