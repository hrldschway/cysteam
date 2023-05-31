<?php

namespace App\Http\Livewire\Salespersons\Items;

use App\Models\Salesperson;
use App\Models\SalespersonItem;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class CopyItemsForm extends ModalComponent
{
    use LivewireAlert;

    public $salespersonId;
    public $otherSalespersonId;
    public $otherCustomerCategoryId;

    public function mount($salespersonId)
    {
        $this->salespersonId = $salespersonId;
    }

    public function copy()
    {
        $salesperson = Salesperson::find($this->salespersonId);
        $otherSalesperson = Salesperson::find($this->otherSalespersonId);
        
        $copiedCount = 0;
        
        foreach ($otherSalesperson->salespersonItems as $otherSalespersonItem) {
            $shouldCopy = true;
            
            if ($this->otherCustomerCategoryId && $otherSalespersonItem->salesperson_customer_category_id != $this->otherCustomerCategoryId) {
                $shouldCopy = false;
            }
            
            if ($shouldCopy && !$salesperson->salespersonItems()
                ->where('item_id', $otherSalespersonItem->item_id)
                ->where('salesperson_customer_category_id', $otherSalespersonItem->salesperson_customer_category_id)
                ->exists()) {
                
                $newSalespersonItem = new SalespersonItem([
                    'salesperson_id' => $salesperson->id,
                    'item_id' => $otherSalespersonItem->item_id,
                    'salesperson_customer_category_id' => $otherSalespersonItem->salesperson_customer_category_id,
                    'price' => $otherSalespersonItem->price,
                ]);
                
                $newSalespersonItem->save();
                $copiedCount++;
            }
        }
        
        $this->closeModal();
        $this->emitTo('salespersons.items.index', 'refresh');
        
        if ($copiedCount > 0) {
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Items were successfully copied from ' . $otherSalesperson->user->name,
            ]);
        } else if ($otherSalesperson->salespersonItems->isNotEmpty()) {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'showConfirmButton' => true,
                'confirmButtonText' => 'Ok',
                'text' => 'All items from ' . $otherSalesperson->user->name . ' already exist in the salesperson items.',
            ]);
        } else {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'showConfirmButton' => true,
                'confirmButtonText' => 'Ok',
                'text' => 'There are no existing items from ' . $otherSalesperson->user->name,
            ]);
        }
    }

    public function render()
    {
        return view('livewire.salespersons.items.copy-items-form');
    }
}
