<?php

namespace App\Http\Livewire\InventoryCountDiscrepancies;

use App\Enums\TransactionType;
use App\Helpers\AttributeAccessorHelper;
use App\Models\InventoryCountDiscrepancy;
use App\Models\Item;
use App\Models\Size;
use App\Traits\GeneralInventorable;
use App\Traits\InventoryCountDiscrepancyTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    use InventoryCountDiscrepancyTrait, GeneralInventorable;

    public $inventoryCountDiscrepancyId;
    public $selectedItem;
    public $selectedTransactionType;
    public $selectedItemInventoryQuantity = 0;
    public $actualInventoryQuantity = 0;
    public $latestInventoryCountDiscrepancyDate;
    public $date;
    public $selectedSizes = [];
    public $quantityByPiece = 0;

    protected function rules()
    {
        return [
            'selectedItem' => ['required', 'exists:items,id'],
            'date' => [
                'required', 'date', 'after:' . $this->latestInventoryCountDiscrepancyDate,
                'before_or_equal:' . date('m/d/Y')
            ],
            'actualInventoryQuantity' => ['required', 'numeric']
        ];
    }

    protected function messages()
    {
        $startDate = Carbon::parse($this->latestInventoryCountDiscrepancyDate)
            ->addDay()->format('F j, Y');

        $endDate = Carbon::now()->format('F j, Y');

        if (Carbon::parse($startDate)->diffInDays($endDate) > 1) {
            $dateErrorMessage = 'between ' . $startDate . ' to ' . $endDate . '.';
        } else {
            $dateErrorMessage = 'of ' . $startDate . '.';
        }

        return [
            'selectedItem.required' => 'Please select an item.',
            'selectedItem.exists'   => 'Please select a valid item.',
            'date.after' => 'The date must be a date ' . $dateErrorMessage,
            'date.before_or_equal' => 'The date must be a date ' . $dateErrorMessage,
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedQuantityByPiece()
    {
        $this->calculateTotalQuantity();
    }

    public static function modalMaxWidth(): string
    {
        return '5xl';
    }

    public function updatedSelectedItem($value)
    {
        $item = Item::find($value);

        $item && $this->selectedItemInventoryQuantity = $item->inventories()->selectRaw('SUM(quantity) as quantity')->sum('quantity');

        $latestInventoryCountDiscrepancy = $item->inventoryCountDiscrepancies()->latest()->first();

        $this->latestInventoryCountDiscrepancyDate = Carbon::yesterday()->format('m/d/Y');

        if ($latestInventoryCountDiscrepancy) {
            $this->latestInventoryCountDiscrepancyDate = Carbon::parse($latestInventoryCountDiscrepancy->date)
                ->format('m/d/Y');
        }

        foreach ($item->sizes as $size) {
            $this->selectedSizes[$size->id] = [
                'id' => $size->id,
                'total' => 0,
            ];
        }
    }

    protected function calculateTotalQuantity()
    {
        $totalQuantity = 0;
        foreach ($this->selectedSizes as $selectedSize) {
            $size = Size::find($selectedSize['id']);
            $totalQuantity += $size->quantity * $selectedSize['total'];
        }
        $totalQuantity += floatval($this->quantityByPiece);
        $this->actualInventoryQuantity = AttributeAccessorHelper::format_quantity($totalQuantity);
    }

    public function decreaseSelectedSize($size)
    {
        if ($size == 'piece') {
            if ($this->quantityByPiece > 0 && $this->actualInventoryQuantity > 0) {
                $this->quantityByPiece--;
            }
        } else {
            if ($this->selectedSizes[$size]['total'] > 0) {
                $this->selectedSizes[$size]['total']--;
            }
        }

        $this->calculateTotalQuantity();
    }

    public function increaseSelectedSize($size)
    {
        if ($size == 'piece') {
            $this->quantityByPiece++;
        } else {
            $this->selectedSizes[$size]['total'] += 1;
        }

        $this->calculateTotalQuantity();
    }

    public function manualSelectedSize($totalValue, $size)
    {
        if ($size == 'piece') {
            if ($totalValue > 0 && $this->actualInventoryQuantity > 0) {
                $this->quantityByPiece = $totalValue;
            } else {
                $this->quantityByPiece = 1;
            }
        } else {
            $totalValue = floatval($totalValue);

            $this->selectedSizes[$size]['total'] = $totalValue;

            if ($totalValue <= 0) {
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

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $item = Item::find($this->selectedItem);

            $discrepancyQuantity = ($this->actualInventoryQuantity - $this->selectedItemInventoryQuantity);

            $inventoryCountDiscrepancy = new InventoryCountDiscrepancy();
            $inventoryCountDiscrepancy->item_id = $item->id;
            $inventoryCountDiscrepancy->quantity = $this->selectedItemInventoryQuantity;
            $inventoryCountDiscrepancy->actual_inventory = $this->actualInventoryQuantity;
            $inventoryCountDiscrepancy->discrepancy = $discrepancyQuantity;
            $inventoryCountDiscrepancy->date = Carbon::parse($this->date)->format('Y-m-d');
            $inventoryCountDiscrepancy->save();

            foreach ($this->selectedSizes as $selectedSize) {
                $currentSize = Size::find($selectedSize['id']);
                $attachedSize = $inventoryCountDiscrepancy->sizes()->where('sizes.id', $currentSize->id)->first();
                if ($selectedSize['total'] > 0) {
                    if ($attachedSize) {
                        $attachedSize->pivot->total = $selectedSize['total'];
                        $attachedSize->pivot->save();
                    } else {
                        $inventoryCountDiscrepancy->sizes()->attach($currentSize, ['total' => $selectedSize['total']]);
                    }
                } elseif ($selectedSize['total'] === 0) {
                    $inventoryCountDiscrepancy->sizes()->detach($currentSize);
                }
            }

            $this->adjustInventoryQuantities($item, $inventoryCountDiscrepancy);
            DB::commit();
            $this->closeModal();
            $this->emitTo('inventory-count-discrepancies.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The inventory count discrepancy for item '
                    . $item->name . ($item->brand ? ' (' . object_get($item->brand, 'name', null) . ')' : null)
                    . ' for today was created.'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }

    public function mount()
    {
        $this->latestInventoryCountDiscrepancyDate = Carbon::yesterday()->format('m/d/Y');
        $this->date = Carbon::now()->format('m/d/Y');
        $this->selectedTransactionType = TransactionType::FOR_CHARGING;
    }

    public function render()
    {
        $transactionTypes = TransactionType::getValues();
        return view('livewire.inventory-count-discrepancies.form', compact('transactionTypes'));
    }
}
