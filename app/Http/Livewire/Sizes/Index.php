<?php

namespace App\Http\Livewire\Sizes;

use App\Models\Size;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteSize'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Size $size)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Size',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSize',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['size' => $size->id]
        ]);
    }

    public function deleteSize($data)
    {
        if ($size = size::find(Arr::get($data, 'data.size'))) {
            $size->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The size has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $sizes = Size::searchSizes($this->search)
            ->orderByDesc('id')->paginate();
        
        return view('livewire.sizes.index', compact('sizes'));
    }
}
