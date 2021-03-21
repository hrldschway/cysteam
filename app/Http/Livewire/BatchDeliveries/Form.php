<?php

namespace App\Http\Livewire\BatchDeliveries;

use App\Models\BatchDelivery;
use App\Models\Delivery;
use Livewire\Component;
use Livewire\WithPagination;

class Form extends Component
{
    use WithPagination;
    
    public BatchDelivery $batchDelivery;
    public $selectedDeliveries = [];
    public $name;
    public $search;
    public $batchDeliveryId = 0;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    protected $rules = [
        'name' => 'required'
    ];

    public function updated($value)
    {
        $this->validateOnly($value);
    }

    public function saveBatchDelivery()
    {
        $this->validate();
        
        $isUpdate = $this->batchDelivery->id ? true : false;

        $this->batchDelivery->name = $this->name;

        $this->batchDelivery->save();

        $deliveries = Delivery::query()->whereIn('id', $this->selectedDeliveries)->get();

        if($isUpdate) {
            request()->session()->flash('status', 'The batch delivery was updated.');

            foreach ($deliveries as $delivery) {
                $delivery->batchDelivery()->disassociate($this->batchDelivery->id);
                $delivery->save();
            }
        } else {
            request()->session()->flash('status','The batch delivery was created.');

            foreach ($deliveries as $delivery) {
                $delivery->batch_delivery_id = $this->batchDelivery->id;
                $delivery->save();
            }
        }

        return redirect()->route('batchDeliveries.show', $this->batchDelivery->id);
    }
    
    public function mount($batchDeliveryId = null)
    {
        if(BatchDelivery::whereId($batchDeliveryId)->exists()) {
            $this->batchDeliveryId = $batchDeliveryId;
            $this->batchDelivery = BatchDelivery::find($batchDeliveryId);
            $this->name = $this->batchDelivery->name;
        } else {
            $this->batchDelivery = new BatchDelivery();
        }
    }

    public function render()
    {
        if ($this->batchDeliveryId != 0) {
            $deliveries = Delivery::where('batch_delivery_id', $this->batchDeliveryId)
                            ->searchDeliveries($this->search)->paginate();
        } else {
            $deliveries = Delivery::whereDoesntHave('batchDelivery')->where('is_delivered', '!=', 1)
                            ->searchDeliveries($this->search)->paginate();
        }

        return view('livewire.batch-deliveries.form', compact('deliveries'));
    }
}
