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

    public $sectionId, $name;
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
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset([
            'name',
            'sectionId',
            'isButtonEnabled',
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;    
    }

    public function openEditModal($sectionId)
    {
        $this->reset('isButtonEnabled');

        $section = Section::find($sectionId);
        $this->sectionId = $sectionId;

        $this->name = $section->name;

        $this->isModal = true;
    }
    
    public function confirm($sectionId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['sectionId' => $sectionId]);
    }

    public function confirmDelete($sectionId)
    {
        session()->flash('message', 'Section was deleted!');

        Section::find($sectionId)->delete();
    }
    
    public function store()
    {
        $validated = $this->validate();
        
        if (!$this->isButtonEnabled) {
            return;
        }

        Section::updateOrCreate(['id' => $this->sectionId], [
            'name' => $validated['name'],
        ]);

        session()->flash('message', $this->sectionId ? 'Section was updated.' : 'Section was created.');
        
        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();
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
