<?php

namespace App\Http\Livewire\Item\Manufacturers;

use App\Models\Item;
use App\Models\Manufacturer;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $item;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'detachManufacturer'
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function detach(Manufacturer $manufacturer)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Detach Item Manufacturer',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachManufacturer',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Detach',
            'reverseButtons' => true,
            'data' => ['manufacturer' => $manufacturer->id]
        ]);
    }

    public function detachManufacturer($data)
    {
        if ($manufacturer = Manufacturer::find(Arr::get($data, 'data.manufacturer'))) {

            $this->item->manufacturers()->detach($manufacturer);

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The item manufacturer was successfully detached.',
            ]);
        }
    }

    public function render()
    {
        $manufacturers = $this->item->manufacturers()
            ->searchManufacturers($this->search)
                ->orderByDesc('id')
                    ->paginate();

        return view('livewire.item.manufacturers.index', 
            compact('manufacturers'));
    }
}
