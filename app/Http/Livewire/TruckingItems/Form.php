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

    public function rules()
    {
        return [
            'selectedSizes.*.total' => ['nullable', 'numeric', 'min:0'],
            'quantityByPiece' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    protected function calculateTotalQuantity()
    {
        $totalQuantity = 0;

        foreach($this->selectedSizes as $selectedSize) {
            $size = Size::find($selectedSize['id']);
            $totalQuantity += $size->quantity * $selectedSize['total'];
        }

        $totalQuantity += floatval($this->quantityByPiece);

        $this->totalQuantity = $totalQuantity;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSelectedItem($value)
    {
        $item = Item::findOrFail($value);

        $this->sizes = $item->sizes()->orderBy('name')->get();
    }

    public function updatedQuantityByPiece()
    {
        $this->calculateTotalQuantity();
    }

    public function addSelectedSize($size)
    {
        $doesExists = array_key_exists($size, $this->selectedSizes);
        
        if($doesExists) {
            $this->selectedSizes[$size]['total'] += 1;
        } else {
            $this->selectedSizes[$size] = [
                'id' => $size,
                'total' => 1,
            ];
        }

        $this->calculateTotalQuantity();
    }

    public function decreaseSelectedSize($size)
    {
        if($size == 'piece') {
            if($this->quantityByPiece > 1) {
                $this->quantityByPiece--;
            }
        } else {
            if($this->selectedSizes[$size]['total'] > 1) {
                $this->selectedSizes[$size]['total'] -= 1;
            }
        }

        $this->calculateTotalQuantity();
    }

    public function increaseSelectedSize($size)
    {
        if($size == 'piece') {
            $this->quantityByPiece++;
        } else {
            $this->selectedSizes[$size]['total'] += 1;
        }

        $this->calculateTotalQuantity();
    }

    public function manualSelectedSize($totalValue, $size)
    {
        if($size == 'piece') {
            $this->quantityByPiece = $totalValue;
        } else {
            $totalValue = floatval($totalValue);

            $this->selectedSizes[$size]['total'] = $totalValue;
    
            if($totalValue <= 0) {
                $this->selectedSizes[$size]['total'] = 1;
            }
        }

        $this->calculateTotalQuantity();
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

            $this->generateGeneralInventory($truckingItem, GeneralInventoryType::getValue('CREDIT'));
        });

        $messageStatus = 'The trucking item was created.';
        if($this->truckingItemId) {
            $messageStatus = 'The trucking item was updated.';
        }

        return redirect()->route('truckings.show', $this->truckingId)->withStatus($messageStatus);
    }

    public function detachSize($size)
    {
        unset($this->selectedSizes[$size]);

        $this->calculateTotalQuantity();
    }

    public function mount($truckingId, $truckingItemId = null)
    {
        $this->truckingId = $truckingId;

        $this->truckingItemId = $truckingItemId;
    }

    public function render()
    {
        $trucking = Trucking::findOrFail($this->truckingId);

        $truckingItem = null;

        if($this->truckingItemId) {
            $truckingItem = TruckingItem::where('id', $this->truckingItemId)
                ->where('trucking_id', $trucking->id)->first();
        }

        $items = Item::whereHas('inventories', function ($query) {
                $query->where('quantity', '!=', 0);
            })->orderBy('name')->get();

        return view('livewire.trucking-items.form', compact(
                'items', 'trucking', 'truckingItem'
            ));
    }
}
