<?php

namespace App\Http\Livewire\BatchDeliveries;

use App\Models\BatchDelivery;
use App\Models\Delivery;
use Livewire\Component;
use Livewire\WithPagination;

class Form extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'name' => 'required'
    ];

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $selectedDeliveries = [];
    public $name;
    public $search;

    public function createBatchDelivery()
    {
        $batchDelivery = new BatchDelivery($this->validate());
        $batchDelivery->save();

        $deliveries = Delivery::query()->whereIn('id', $this->selectedDeliveries)->get();
        
        foreach ($deliveries as $delivery) {
            $delivery->batch_delivery_id = $batchDelivery->id;
            $delivery->save();
        }

        return redirect()->route('deliveries.index');
    }

    public function confirm()
    {
        $this->dispatchBrowserEvent('swal:confirm');
    }
    
    public function render()
    {
        $deliveries = Delivery::whereDoesntHave('batchDelivery')->where('is_delivered', '!=', 1)
                                ->searchDeliveries($this->search)->paginate();

        return view('livewire.batch-deliveries.form', compact('deliveries'));
    }
}
