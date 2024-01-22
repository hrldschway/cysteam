<?php

namespace App\Http\Livewire\InventoryAdjustments;

use App\Enums\AdjustmentType;
use App\Enums\TransactionType;
use App\Models\InventoryAdjustment;
use App\Services\InventoryAdjustmentService;
use App\Traits\GeneralInventorable;
use BenSampo\Enum\Rules\EnumValue;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert, GeneralInventorable;

    public $inventoryAdjustment;

    protected function rules()
    {
        return [
            'inventoryAdjustment.date' => ['bail', 'required', 'date'],
            'inventoryAdjustment.item_id' => ['bail', 'required'],
            'inventoryAdjustment.adjustment_type' => ['bail', 'required', new EnumValue(AdjustmentType::class)],
            'inventoryAdjustment.transaction_type' => ['bail', 'required', new EnumValue(TransactionType::class)],
            'inventoryAdjustment.quantity' => ['bail', 'numeric', 'required', 'gt:0'],
            'inventoryAdjustment.reason' => ['bail', 'required'],
            'inventoryAdjustment.is_subtracted' => ['bail', 'boolean'],
        ];
    }

    public function mount($inventoryAdjustment = null)
    {
        $this->inventoryAdjustment = InventoryAdjustment::findOrNew($inventoryAdjustment);
        $this->inventoryAdjustment->is_subtracted = true;
    }

    public function save(InventoryAdjustmentService $inventoryAdjustmentService)
    {
        $this->validate();

        try {
            DB::beginTransaction();
                $inventoryAdjustmentService->saveInventoryAdjustment($attributes = [
                    'item_id' => $this->inventoryAdjustment->item_id,
                    'date' => Carbon::parse($this->inventoryAdjustment->date)->format('Y-m-d'),
                    'adjustment_type' => $this->inventoryAdjustment->adjustment_type,
                    'transaction_type'   => $this->inventoryAdjustment->transaction_type,
                    'quantity' => $this->inventoryAdjustment->quantity,
                    'reason'  => $this->inventoryAdjustment->reason,
                    'is_subtracted'     => $this->inventoryAdjustment->is_subtracted,
                    'user_id'     => auth()->user()->id
                ]);
            DB::commit();

            $this->closeModal();
            $this->emitTo('inventory-adjustments.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The inventory adjustment was successfully created.',
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }

    public function render()
    {
        $adjustmentTypes = AdjustmentType::getValues();
        $transactionTypes = TransactionType::getValues();

        return view('livewire.inventory-adjustments.form', 
            compact(
                'adjustmentTypes', 
                'transactionTypes'
            )
        );
    }
}
