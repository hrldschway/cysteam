<?php

namespace App\Http\Livewire\Salespersons\Items;

use App\Models\SalespersonItem;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use App\Models\SyncFirestore;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;
    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCustomerCategory' => ['except' => 'All']
    ];

    public $search;
    public $salespersonId;
    public $selectedCustomerCategory = 'All';

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteSalespersonItem'
        ];
    }

    public function mount($salespersonId)
    {
        $this->salespersonId = $salespersonId;
    }

    public function delete(SalespersonItem $salespersonItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'toast' => false,
            'title' => 'Delete Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSalespersonItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['salespersonItem' => $salespersonItem->id]
        ]);
    }

    public function deleteSalespersonItem($data)
    {
        if ($salespersonItem = SalespersonItem::find(Arr::get($data, 'data.salespersonItem'))) {

			if ($salespersonItem) {
				$syncFirestore = new SyncFirestore();
				$syncFirestore->source_id = $salespersonItem->id;
				$syncFirestore->source_type = get_class($salespersonItem);
				$syncFirestore->event = 'delete';
				$syncFirestore->is_sync = 0;
				$syncFirestore->save();
			}

            $salespersonItem->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The Salesperson item has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $salespersonItems = SalespersonItem::searchSalespersonItems($this->search)
            ->when($this->selectedCustomerCategory != 'All', function ($query) {
                $query->whereHas('salespersonCustomerCategory', function ($query) {
                    $query->where('id', $this->selectedCustomerCategory);
                });
            })
            ->where('salesperson_id', $this->salespersonId)
            ->latest()->paginate();

        return view('livewire.salespersons.items.index', compact('salespersonItems'));
    }
}
