<?php

namespace App\Http\Livewire\Manufacturer;

use App\Models\Manufacturer;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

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
            'deleteManufacturer'
        ];
    }
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Manufacturer $manufacturer)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Manufacturer',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteManufacturer',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['manufacturer' => $manufacturer->id]
        ]);
    }

    public function deleteManufacturer($data)
    {
        if ($manufacturer = Manufacturer::find(Arr::get($data, 'data.manufacturer'))) {
            $manufacturer->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The manufacturer has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $manufacturers = Manufacturer::searchManufacturers($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.manufacturer.index', compact('manufacturers'));
    }
}
