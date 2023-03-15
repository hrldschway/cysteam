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

    public $editMode;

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

            $this->editMode = false;

            $this->alert('success', 'Trucking Item Saved', [
                'position' => 'center',
                'timer' => '3000',
                'toast' => false,
                'text' => 'Trucking item ending inventory generated.',
                'confirmButtonText' => '3000',
            ]);
        }
    }

    public function enableEditTruckingItem()
    {
        $this->editMode = true;
        $this->endingInventory = TruckingItem::select('ending_inventory')
            ->where('id', $this->truckingItemId)
            ->pluck('ending_inventory')
            ->first();
    }

    public function mount()
    {
        $this->editMode = false;
    }

    public function render()
    {
        $truckingItem = $this->getTruckingItem();
        return view('livewire.trucking.trucking-item.form', compact('truckingItem'));
    }
}
