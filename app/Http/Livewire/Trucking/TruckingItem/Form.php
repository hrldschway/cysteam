<?php

namespace App\Http\Livewire\Trucking\TruckingItem;

use App\Models\TruckingItem;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Form extends Component
{
    use LivewireAlert;

    public $truckingItemId;

    public $endingInventory;

    public function rules()
    {
        return [
            'endingInventory' => ['nullable', 'numeric']
        ];
    }

    protected function getListeners()
    {
        return [
            'endTruckingItem'
        ];
    }

    protected function getTruckingItem()
    {
        return TruckingItem::find($this->truckingItemId);
    }

    public function endTruckingItem()
    {
        if ($truckingItem = $this->getTruckingItem()) {
            $truckingItem->ending_inventory = $this->endingInventory;
            $truckingItem->actual_quantity = ($truckingItem->quantity - $this->endingInventory);
            $truckingItem->is_ended = true;
            $truckingItem->save();

            $this->alert('success', 'Trucking Item Saved', [
                'position' => 'center',
                'timer' => '3000',
                'toast' => false,
                'text' => 'Trucking item ending inventory generated.',
                'confirmButtonText' => '3000',
            ]);
        }
    }

    public function confirmEndingTruckingItem()
    {
        $this->alert('info', 'Save Trucking Item', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'You will not be able to make changes after. Continue?',
            'showConfirmButton' => true,
            'onConfirmed' => 'endTruckingItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Save',
        ]);
    }

    public function render()
    {
        $truckingItem = $this->getTruckingItem();
        return view('livewire.trucking.trucking-item.form', compact('truckingItem'));
    }
}
