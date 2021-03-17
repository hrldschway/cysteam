<?php

namespace App\Http\Livewire\BatchDeliveries;

use App\Models\BatchDelivery;
use App\Models\Delivery;
use Livewire\Component;

class Show extends Component
{
    public $batchDeliveryId;
    public $deliveryId;
    public $carts = [];

    public function mount($batchDeliveryId)
    {
        $this->batchDeliveryId = $batchDeliveryId;
    }

    public function render()
    {
        $batchDelivery = BatchDelivery::find($this->batchDeliveryId);

        $deliveries = $batchDelivery->deliveries;

        return view('livewire.batch-deliveries.show', compact('batchDelivery', 'deliveries'));
    }

    public function delivery($deliveryId)
    {
        $delivery = Delivery::find($deliveryId);

        $this->carts = $delivery->carts;
    }
}
