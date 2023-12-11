<?php

namespace App\Http\Livewire\Warehouse;

use App\Models\Warehouse;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteWarehouse'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Warehouse $warehouse)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Warehouse',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteWarehouse',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['warehouse' => $warehouse->id]
        ]);
    }

    public function deleteWarehouse($data)
    {
        if ($warehouse = Warehouse::find(Arr::get($data, 'data.warehouse'))) {
            $warehouse->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The warehouse has been deleted.',
            ]);
        }
    }
    
    public function render()
    {
        $warehouses = Warehouse::searchWarehouses($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.warehouse.index', 
            compact('warehouses'));
    }
}
