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

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($sectionId)
    {
        session()->flash('status', 'Section was deleted!');

        Section::find($sectionId)->delete();
    }

    public function confirm($sectionId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['sectionId' => $sectionId]);
    }

    public function render()
    {
        $sections = Section::searchSections($this->search)->latest()->paginate(15);

        return view('livewire.section.index', compact('sections'));
    }
}
