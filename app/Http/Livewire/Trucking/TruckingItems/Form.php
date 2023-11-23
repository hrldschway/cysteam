<?php

namespace App\Http\Livewire\Trucking\TruckingItems;

use App\Models\Item;
use App\Models\Size;
use App\Models\Trucking;
use App\Models\TruckingItem;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;
use AttributeAccessor;
use Illuminate\Support\Facades\DB;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $truckingId;
    public $truckingItemId;
    public $selectedItem;
    public $sizes = [];
    public $selectedSizes = [];
    public $quantityByPiece = 0;
    public $totalQuantity = 0;
    public $allowedTotalQuantity = 0;
    public $selectedSizeMessage;

    public function rules()
    {
        return [
            'selectedItem' => ['bail', 'required', 'exists:items,id'],
            'selectedSizes.*.total' => ['nullable', 'numeric', 'min:0'],
            'quantityByPiece' => ['nullable', 'numeric', 'min:0'],
            'totalQuantity' => ['nullable', 'numeric', 'min:0.1', 'max:' . $this->allowedTotalQuantity]
        ];
    }

    protected function calculateTotalSizeQuantity()
    {
        $totalSizeQuantity = 0;
        foreach($this->selectedSizes as $selectedSize) {
            $currentSize = Size::findOrFail($selectedSize['id']);
            $totalSizeQuantity += $currentSize->quantity * $selectedSize['total'];
        }

        return $totalSizeQuantity;
    }

    protected function checkTotalQuantity($totalQuantity, $size = 'piece')
    {
        if($totalQuantity > $this->allowedTotalQuantity) {
            $totalSizeQuantity = $this->calculateTotalSizeQuantity();
            if($size != 'piece') {
                $currentSize = Size::findOrFail($size);
                $this->selectedSizes[$size]['total']--;
                $totalSizeQuantity = $this->calculateTotalSizeQuantity();
                $this->selectedSizeMessage = 'Cannot add a ' . strtolower($currentSize->name) . ' anymore.';
            } else {
                if(($totalSizeQuantity + $this->quantityByPiece) > $this->allowedTotalQuantity) {
                    $this->quantityByPiece = $this->allowedTotalQuantity - $totalSizeQuantity;
                    $this->selectedSizeMessage = 'Cannot add a piece anymore.';
                }
            }
            $this->totalQuantity = round($totalSizeQuantity + $this->quantityByPiece, 3);
        } else {
            $this->reset('selectedSizeMessage');
            $this->totalQuantity = AttributeAccessor::format_quantity($totalQuantity);
        }
    }
    
    protected function calculateTotalQuantity($size = 'piece')
    {
        $totalQuantity = 0;

        foreach($this->selectedSizes as $selectedSize) {
            $currentSize = Size::find($selectedSize['id']);
            $totalQuantity += $currentSize->quantity * $selectedSize['total'];
        }

        $totalQuantity += floatval($this->quantityByPiece);

        $this->checkTotalQuantity($totalQuantity, $size);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSelectedItem($value)
    {
        $item = Item::findOrFail($value);

        $this->allowedTotalQuantity = round($item->inventories->sum('quantity'), 3);

        $this->sizes = $item->sizes()->orderBy('name')->get();
    }

    public function updatedQuantityByPiece()
    {
        $this->calculateTotalQuantity();
    }

    public function addSelectedSize($size)
    {
        $this->calculateTotalQuantity($size);

        $currentSize = Size::findOrFail($size);

        $totalQuantity = $this->totalQuantity + ($currentSize->quantity);

        $doesExists = array_key_exists($size, $this->selectedSizes);
        
        if($this->allowedTotalQuantity >= $totalQuantity) {
            if($doesExists) {
                $this->selectedSizes[$size]['total'] += 1;
            } else {
                $this->selectedSizes[$size] = [
                    'id' => $size,
                    'total' => 1,
                ];
            }
        } else {
            $this->selectedSizeMessage = 'Cannot add a ' . strtolower($currentSize->name) . ' anymore.';
        }

        $this->calculateTotalQuantity($size);
    }

    public function decreaseSelectedSize($size)
    {
        if($size == 'piece') {
            if($this->quantityByPiece > 0 && $this->totalQuantity > 0) {
                $this->quantityByPiece--;
            }
        } else {
            if($this->selectedSizes[$size]['total'] > 0) {
                $this->selectedSizes[$size]['total']--;
            }
        }

        $this->calculateTotalQuantity($size);
    }

    public function increaseSelectedSize($size)
    {
        if($size == 'piece') {
            $this->quantityByPiece++;
        } else {
            $this->selectedSizes[$size]['total'] += 1;
        }

        $this->calculateTotalQuantity($size);
    }

    public function manualSelectedSize($totalValue, $size)
    {
        if($size == 'piece') {
            if($totalValue >  0 && $this->totalQuantity > 0) {
                $this->quantityByPiece = $totalValue;
            } else {
                $this->quantityByPiece = 1;
            }
        } else {
            $totalValue = floatval($totalValue);

            $this->selectedSizes[$size]['total'] = $totalValue;

            if($totalValue <= 0) {
                $this->selectedSizes[$size]['total'] = 0;
            }
        }

        $this->calculateTotalQuantity($size);
    }

    public function saveTruckingItem()
    {
        DB::transaction(function () {
            $item = Item::findOrFail($this->selectedItem);
            $truckingItem = TruckingItem::whereId($this->truckingItemId)->first();
            if(!$truckingItem) {
                $truckingItem = new TruckingItem();
            }
            $truckingItem->trucking_id = $this->truckingId;
            $truckingItem->item_id = $this->selectedItem;
            $truckingItem->quantity = $this->totalQuantity;
            $truckingItem->price = ($item->price * $this->totalQuantity);
            $truckingItem->save();

            foreach($this->selectedSizes as $selectedSize) {
                $currentSize = Size::find($selectedSize['id']);
                $attachedSize = $truckingItem->sizes()->where('sizes.id', $currentSize->id)->first();
                if($attachedSize) {
                    $attachedSize->pivot->total = $selectedSize['total'];
                    $attachedSize->pivot->save();
                } else {
                    $truckingItem->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
                }
            }
            
            $detachedSizes = $truckingItem->sizes()
                ->whereNotIn('sizes.id', array_keys($this->selectedSizes))->get();

            foreach($detachedSizes as $detachSize) {
                $truckingItem->sizes()->detach($detachSize);
            }
        });
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->truckingItemId ? 
        'The trucking item was successfully updated.' :
        'The trucking item was successfully added.';
        
        $this->saveTruckingItem();

        $this->closeModal();
        $this->emitTo('trucking.trucking-items.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function detachSize($size)
    {
        unset($this->selectedSizes[$size]);

        $this->calculateTotalQuantity($size);
    }

    public function mount($truckingId, $truckingItemId = null)
    {
        $this->truckingId = $truckingId;

        $this->truckingItemId = $truckingItemId;

        if($truckingItemId) {
            $truckingItem = TruckingItem::findOrFail($truckingItemId);

            if($truckingItem->inventories->isNotEmpty()) {
                session()->flash('The trucking has already been finalized.');
                return redirect()->route('truckings.show', $this->truckingId);
            }

            $this->selectedItem = $truckingItem->item_id;

            $this->totalQuantity = $truckingItem->quantity;

            $this->allowedTotalQuantity = $truckingItem->inventories->sum('pivot.quantity') 
                + $truckingItem->item->inventories->sum('quantity');

            $this->sizes = $truckingItem->item->sizes()->orderBy('name')->get();

            foreach($truckingItem->sizes as $size) {
                $this->selectedSizes[$size->id] = [
                    'id' => $size->id,
                    'total' => round($size->pivot->total, 3),
                ];
            }

            $this->quantityByPiece = $truckingItem->piece_quantity;
        }
    }

    public function render()
    {
        $trucking = Trucking::findOrFail($this->truckingId);

        $truckingItem = null;

        if($this->truckingItemId) {
            $truckingItem = TruckingItem::where('id', $this->truckingItemId)
                ->where('trucking_id', $trucking->id)->first();
        }

        $truckingItems = $trucking->truckingItems->pluck('item_id');

        return view('livewire.trucking.trucking-items.form', 
            compact('trucking', 'truckingItem'));
    }
}
