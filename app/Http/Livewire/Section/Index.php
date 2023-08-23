<?php

namespace App\Http\Livewire\Section;

use App\Models\Section;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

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
            'deleteSection'
        ];
    }
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Section $section)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Section',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSection',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['section' => $section->id]
        ]);
    }

    public function deleteSection($data)
    {
        if ($section = Section::find(Arr::get($data, 'data.section'))) {
            $section->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The section has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $sections = Section::searchSections($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.section.index', compact('sections'));
    }
}
