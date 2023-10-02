<?php

namespace App\Http\Livewire\Variant;

use App\Models\Variant;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteVariant'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Variant $variant)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Variant',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteVariant',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['variant' => $variant->id]
        ]);
    }

    public function deleteVariant($data)
    {
        if ($variant = Variant::find(Arr::get($data, 'data.variant'))) {
            $variant->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The variant has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $variants = Variant::where('name', 'LIKE', '%' . $this->search . '%')
            ->orWhere('acronym', 'LIKE', '%' . $this->search . '%')
            ->orderByDesc('id')->paginate();

        return view('livewire.variant.index', compact('variants'));
    }
}
