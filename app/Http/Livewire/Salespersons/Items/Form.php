<?php

namespace App\Http\Livewire\Salespersons\Items;

use App\Models\Item;
use App\Models\SalespersonItem;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;
use App\Models\SyncFirestore;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $salespersonId;
    public $salespersonItem;
    public $itemPrice = null;
    public $selectedItem;
    public $selectedCustomerCategory;
    public $item_id;
    public $salesperson_customer_category_id;

    protected function rules()
    {
        return [
            'salespersonItem.id' => ['bail', 'nullable'],
            'item_id' => [
                'bail',
                'required',
                Rule::unique('salesperson_items')->where(function ($query) {
                    $query->where('item_id', $this->item_id)
                        ->where('salesperson_customer_category_id', $this->salesperson_customer_category_id)
						->where('deleted_at', '!=', null);
                })->ignore($this->salespersonItem->id, 'id'),
            ],
            'salesperson_customer_category_id' => ['bail', 'nullable'],
            'salespersonItem.price' => ['bail', 'required', 'numeric', 'gt:0'],
        ];
    }

    public function messages()
    {
        return [
            'item_id.unique' => 'A salesperson item with the same item ID and salesperson customer category already exists.'
        ];
    }

    public function updatedItemId($value)
    {
        if ($value != '') {
            $item = Item::find($value);
            $this->itemPrice = $item->price_with_tax;
        }
    }

    public function mount($salespersonId, $salespersonItemId = null)
    {
        $this->salespersonId = $salespersonId;
        $this->salespersonItem = SalespersonItem::findOrNew($salespersonItemId);
        if ($this->salespersonItem->id) {
            $this->item_id = $this->salespersonItem->item_id;
            $this->salesperson_customer_category_id = $this->salespersonItem->salesperson_customer_category_id;
            $this->itemPrice = $this->salespersonItem->item->price_with_tax;
            if ($this->salespersonItem->salespersonCustomerCategory) {
                $this->selectedCustomerCategory = $this->salespersonItem->salespersonCustomerCategory->name;
            }
        }
    }

    public function save()
    {
        $this->validate();
        
        $statusMessage = 'Salesperson item has been created.';
        if ($this->salespersonItem->id) {
            $statusMessage = 'Salesperson item has been updated.';
        }
        
        $this->salespersonItem->salesperson_id = $this->salespersonId;
        $this->salespersonItem->item_id = $this->item_id;
        $this->salespersonItem->salesperson_customer_category_id = 
        $this->salesperson_customer_category_id != '' ? $this->salesperson_customer_category_id : null;
        $this->salespersonItem->price = $this->salespersonItem->price;
        $this->salespersonItem->save();

		if ($this->salespersonItem) {
			$syncFirestore = new SyncFirestore();
			$syncFirestore->source_id = $this->salespersonItem->id;
			$syncFirestore->source_type = get_class($this->salespersonItem);
			$syncFirestore->event = 'create';
			$syncFirestore->is_sync = 0;
			$syncFirestore->save();
		}

        $this->closeModal();
        $this->emitTo('salespersons.items.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.salespersons.items.form');
    }
}
