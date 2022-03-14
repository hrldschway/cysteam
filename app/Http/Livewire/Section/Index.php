<?php

namespace App\Http\Livewire\Section;

use App\Models\Section;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $sectionId;

    public $name;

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
        $this->sectionId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        Section::updateOrCreate(['id' => $this->sectionId], [
            'name' => $this->name,
        ]);

        session()->flash('message', $this->sectionId ? 'Section was updated.' : 'Section was created.');

        $this->resetForm();
        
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

    public function openEditModal($sectionId)
    {
        $section = Section::find($sectionId);
        $this->sectionId = $sectionId;

        $this->name = $section->name;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($sectionId)
    {
        session()->flash('message', 'Section was deleted!');

        Section::find($sectionId)->delete();
    }

    public function confirm($sectionId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['sectionId' => $sectionId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $sections = Section::searchSections($this->search)->latest()->paginate(15);

        return view('livewire.section.index', compact('sections'));
    }
}
