<?php

namespace App\Http\Livewire\InventoryWithdrawalItems;

use App\Models\Size;
use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalItem;
use App\Models\Item;
use App\Models\SupplierItem;
use Livewire\Component;
use AttributeAccessor;

class Form extends Component
{
    public $inventoryWithdrawalId;

    public $inventoryWithdrawalItemId;

    public $selectedItem = null;

    public $price = 0;

    public $priceWithTax = 0;

    public $cost = 0;

    public $quantityByPiece = 0;

    public $totalQuantity = 0;

    public $allowedTotalQuantity = 0;

    public $sizes = [];

    public $selectedSizes = [];

    public $errorMessage = null;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'cost' => ['required'],
            'price' => ['required']
        ];
    }

    protected function getAllowedTotalQuantity()
    {
        $item = Item::where('id', $this->selectedItem)->first();

        return object_get($item, 'total_inventory', 0);
    }

    protected function calculateTotalQuantity()
    {
        $totalQuantity = 0;
        foreach($this->selectedSizes as $selectedSize) {
            $size = Size::find($selectedSize['id']);
            $totalQuantity += $size->quantity * $selectedSize['total'];
        }
        $totalQuantity += floatval($this->quantityByPiece);
        $this->totalQuantity = AttributeAccessor::format_quantity($totalQuantity);

        $this->checkTotalQuantity();
    }

    protected function checkTotalQuantity()
    {
        $this->reset('errorMessage');
    }

    public function updated($value)
    {
        $this->validateOnly($value);
    }

    public function updatedSelectedItem($value)
    {
        $item = Item::find($value);
        $supplierItem = SupplierItem::where('item_id', $value)->first();
        $inventoryWithdrawal = InventoryWithdrawal::find($this->inventoryWithdrawalId);

        if($item) {
            $this->cost = $supplierItem->discounted_price;
            $this->price = $item->price;
            $this->priceWithTax = $item->price_with_tax;
            $this->reset('selectedSizes');

            foreach($item->sizes as $size) {
                $this->selectedSizes[$size->id] = [
                    'id' => $size->id,
                    'total' => 0,
                ];
            }

            $this->allowedTotalQuantity = $this->getAllowedTotalQuantity();

        } else {
            $this->reset(['price', 'priceWithTax', 'cost', 'sizes', 'totalQuantity']);
        }
    }

    public function updatedQuantityByPiece()
    {
        $this->calculateTotalQuantity();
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
            if($totalValue > 0 && $this->totalQuantity > 0) {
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

        $this->calculateTotalQuantity();
    }

    public function detachSize($size)
    {
        unset($this->selectedSizes[$size]);

        $this->calculateTotalQuantity();
    }

    public function saveInventoryWitdrawalItem()
    {
        if($this->errorMessage) {
            return;
        }

        $inventoryWithdrawalItem = InventoryWithdrawalItem::find($this->inventoryWithdrawalItemId);
        !$inventoryWithdrawalItem && $inventoryWithdrawalItem = new InventoryWithdrawalItem();
        $inventoryWithdrawalItem->inventory_withdrawal_id = $this->inventoryWithdrawalId;
        $this->selectedItem && $inventoryWithdrawalItem->item_id = $this->selectedItem;
        $inventoryWithdrawalItem->quantity = $this->totalQuantity;
        $inventoryWithdrawalItem->cost = $this->cost;
        $inventoryWithdrawalItem->amount = $this->cost * $this->totalQuantity;
        $inventoryWithdrawalItem->price = $this->priceWithTax;
        $inventoryWithdrawalItem->sales = $this->priceWithTax * $this->totalQuantity;
        $inventoryWithdrawalItem->save();

        $inventoryWithdrawal = $inventoryWithdrawalItem->inventoryWithdrawal;
        $inventoryWithdrawal->total_amount = $inventoryWithdrawal->inventoryWithdrawalItems->sum('amount');
        $inventoryWithdrawal->total_sales = $inventoryWithdrawal->inventoryWithdrawalItems->sum('sales');
        $inventoryWithdrawal->save();

        foreach($this->selectedSizes as $selectedSize) {
            $currentSize = Size::find($selectedSize['id']);
            $attachedSize = $inventoryWithdrawalItem->sizes()->where('sizes.id', $currentSize->id)->first();
            if($selectedSize['total'] > 0) {
                if($attachedSize) {
                    $attachedSize->pivot->total = $selectedSize['total'];
                    $attachedSize->pivot->save();
                } else {
                    $inventoryWithdrawalItem->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
                }
            } elseif($selectedSize['total'] === 0) {
                $inventoryWithdrawalItem->sizes()->detach($currentSize);
            }
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->isButtonEnabled) {
            $this->saveInventoryWitdrawalItem();
            $this->isButtonEnabled = false;
        }

        request()->session()->flash('status','The inventory withdrawal item was created.');

        if($this->inventoryWithdrawalItemId) {
            request()->session()->flash('status', 'The inventory withdrawal item was updated.');
        }

        return redirect()->route('inventoryWithdrawals.show', $this->inventoryWithdrawalId);
    }

    public function mount($inventoryWithdrawalId, $inventoryWithdrawalItemId = null)
    {
        $this->inventoryWithdrawalId = $inventoryWithdrawalId;
        $this->inventoryWithdrawalItemId = $inventoryWithdrawalItemId;

        $inventoryWithdrawal = InventoryWithdrawal::find($this->inventoryWithdrawalId);

        if($this->inventoryWithdrawalItemId) {
            $inventoryWithdrawalItem = InventoryWithdrawalItem::find($this->inventoryWithdrawalItemId);
            $this->selectedItem = $inventoryWithdrawalItem->item_id;
            $this->cost = $inventoryWithdrawalItem->cost;
            $this->price = $inventoryWithdrawalItem->price;
            $this->priceWithTax = $inventoryWithdrawalItem->price_with_tax;
            $this->quantityByPiece = $inventoryWithdrawalItem->quantity_by_piece;
            $this->totalQuantity = $inventoryWithdrawalItem->quantity;

            foreach($inventoryWithdrawalItem->item->sizes as $size) {
                $currentSize = $inventoryWithdrawalItem->sizes()->where('sizes.id', $size->id)->first();
                $this->selectedSizes[$size->id] = [
                    'id' => $size->id,
                    'total' => round($currentSize ? object_get($currentSize->pivot, 'total', 0) : 0, 3),
                ];
            }

            $this->allowedTotalQuantity = $this->getAllowedTotalQuantity();
        }
    }
    
    public function render()
    {
        $inventoryWithdrawal = InventoryWithdrawal::find($this->inventoryWithdrawalId);

        $inventoryWithdrawalItem = InventoryWithdrawalItem::find($this->inventoryWithdrawalItemId);

        !$inventoryWithdrawalItem && $inventoryWithdrawalItem = new InventoryWithdrawalItem();

        return view('livewire.inventory-withdrawal-items.form', compact('inventoryWithdrawal', 'inventoryWithdrawalItem'));
    }
}
