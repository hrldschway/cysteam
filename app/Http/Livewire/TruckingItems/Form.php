<?php

namespace App\Http\Livewire\TruckingItems;

use App\Enums\CostingMethod;
use App\Enums\GeneralInventoryType;
use App\Models\Item;
use App\Models\Size;
use App\Models\Trucking;
use App\Models\TruckingItem;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Form extends Component
{
    use GeneralInventorable;

    public $truckingId;

    public $truckingItemId;

    public $selectedItem;

    public $sizes = [];

    public $selectedSizes = [];

    public $quantityByPiece;

    public $totalQuantity;

    public $allowedTotalQuantity = 0;

    public $selectedSizeMessage;

    public function rules()
    {
        return [
            'selectedSizes.*.total' => ['nullable', 'numeric', 'min:0'],
            'quantityByPiece' => ['nullable', 'numeric', 'min:0'],
            'totalQuantity' => ['nullable', 'numeric', 'min:1', 'max:' . $this->allowedTotalQuantity]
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

            $this->totalQuantity = $totalSizeQuantity + $this->quantityByPiece;
        } else {
            $this->totalQuantity = $totalQuantity;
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

        $this->allowedTotalQuantity = $item->inventories->sum('quantity');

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
            if($this->quantityByPiece > 1) {
                $this->quantityByPiece--;
            }
        } else {
            if($this->selectedSizes[$size]['total'] > 1) {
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
            $this->selectedSizes[$size]['total']++;
        }

        $this->calculateTotalQuantity($size);
    }

    public function manualSelectedSize($totalValue, $size)
    {
        if($size == 'piece') {
            if($totalValue > 1) {
                $this->quantityByPiece = $totalValue;
            } else {
                $this->quantityByPiece = 1;
            }
        } else {
            $totalValue = floatval($totalValue);

            $this->selectedSizes[$size]['total'] = $totalValue;
    
            if($totalValue <= 0) {
                $this->selectedSizes[$size]['total'] = 1;
            }
        }

        $this->calculateTotalQuantity($size);
    }

    public function submit()
    {
        $this->validate();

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

            if($this->truckingItemId) {
                if ($truckingItem->item->costing_method == CostingMethod::FIFO) {
                    $inventories = $truckingItem->inventories->sortBy('purchase_date');
                } else {
                    $inventories = $truckingItem->inventories->sortByDesc('purchase_date');
                }

                $currentTruckingItemQuantity = $truckingItem->quantity;
                foreach($truckingItem->inventories as $inventory) {
                    if($inventory->pivot->quantity <= $currentTruckingItemQuantity) {
                        $inventory->quantity = ($inventory->quantity + $inventory->pivot->quantity);
                        $currentTruckingItemQuantity -= $inventory->pivot->quantity;
                        $inventory->pivot->quantity = 0;
                    } else {
                        $inventory->quantity = ($inventory->pivot->quantity - $currentTruckingItemQuantity);
                        $inventory->pivot->quantity = $currentTruckingItemQuantity;
                    }
                    $inventory->save();
                    $inventory->pivot->save();
                }
            } else {
                if ($truckingItem->item->costing_method == CostingMethod::FIFO) {
                    $inventories = $truckingItem->item->inventories->sortBy('purchase_date');
                } else {
                    $inventories = $truckingItem->item->inventories->sortByDesc('purchase_date');
                }
    
                $quantity = $truckingItem->quantity;
                foreach ($inventories as $inventory) {
                    if ($inventory->quantity >= $quantity) {
                        $pivotQty = $quantity;
                        $removeQuantity = $inventory->quantity - $quantity;
                        $quantity = 0;
                    } else {
                        $pivotQty = $inventory->quantity;
                        $removeQuantity = 0;
                        $quantity = $quantity - $inventory->quantity;
                    }
    
                    if ($pivotQty > 0) {
                        $truckingItem->inventories()->attach($inventory, ["quantity" => $pivotQty]);
                    }
                    
                    $inventory->quantity = $removeQuantity;
                    $inventory->save();
    
                    if ($quantity === 0) {
                        continue;
                    }
                }
            }
            $this->generateGeneralInventory($truckingItem, GeneralInventoryType::getValue('CREDIT'));
        });

        $messageStatus = 'The trucking item was created.';
        if($this->truckingItemId) {
            $messageStatus = 'The trucking item was updated.';
        }

        session()->flash('status', $messageStatus);

        return redirect()->route('truckings.show', $this->truckingId);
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

            $this->selectedItem = $truckingItem->item_id;

            $this->totalQuantity = $truckingItem->quantity;

            $this->allowedTotalQuantity = $truckingItem->inventories->sum('pivot.quantity') 
                + $truckingItem->item->inventories->sum('quantity');

            $this->sizes = $truckingItem->item->sizes()->orderBy('name')->get();

            foreach($truckingItem->sizes as $size) {
                $this->selectedSizes[$size->id] = [
                    'id' => $size->id,
                    'total' => $size->pivot->total,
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

        $items = Item::when($this->truckingItemId, function($query) {
                $query->whereDoesntHave('truckingItems', function($query) {
                    $query->whereId($this->truckingItemId);
                });
            })->whereHas('inventories', function ($query) {
                $query->where('quantity', '>', 0);
            })->orderBy('name')->get();

        return view('livewire.trucking-items.form', compact(
                'items', 'trucking', 'truckingItem'
            ));
    }
}
