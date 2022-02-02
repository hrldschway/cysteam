<?php

namespace App\Http\Livewire\Section;

use App\Models\Section;
use Livewire\Component;
use Livewire\WithPagination;

class SectionItems extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $sectionId;

    public function mount($sectionId)
    {
        $this->sectionId = $sectionId;
    }

    public function render()
    {
        $section = Section::find($this->sectionId);

        $items = $section->items($this->search)->latest()->paginate(15);

        return view('livewire.section.section-items', compact('section', 'items'));
    }
}
