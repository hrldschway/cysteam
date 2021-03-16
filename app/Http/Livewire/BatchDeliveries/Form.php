<?php

namespace App\Http\Livewire\BatchDeliveries;

use App\Models\BatchDelivery;
use App\Models\Delivery;
use Livewire\Component;
use Livewire\WithPagination;

class Form extends Component
{
    use WithPagination;

    public $selectedDeliveries = [];

    public BatchDelivery $batchDelivery;

    public function rules()
    {
        return [
            'batchDelivery.name' => ['required']
        ];
    }

    public function updated($value)
    {
        $this->validateOnly($value);
    }

    public function save()
    {
        $this->validate();
        
        $isUpdate = $this->batchDelivery->id ? true : false;

        $this->batchDelivery->save();

        request()->session()->flash('status','The batch delivery was created.');

        if($isUpdate) {
            request()->session()->flash('status', 'The batch delivery was updated.');
        }

        return redirect()->route('deliveries.index');
    }

    // public function createBatchDelivery()
    // {
    //     $deliveries = Delivery::query()->whereIn('id', $this->selectedDeliveries)->get();
    //     dd($deliveries);
    // }

    public function confirm()
    {
        $this->dispatchBrowserEvent('swal:confirm');
    }

    public function mount($batchDeliveryId = null)
    {
        if(BatchDelivery::whereId($batchDeliveryId)->exists()) {
            $this->batchDelivery = BatchDelivery::find($batchDeliveryId);
        } else {
            $this->batchDelivery = new BatchDelivery();
        }
    }
    
    public function render()
    {
        $deliveries = Delivery::whereDoesntHave('batchDelivery')->where('is_delivered', '!=', 1)->paginate();

        return view('livewire.batch-deliveries.form', compact('deliveries'));
    }
}
