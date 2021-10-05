<?php

namespace App\Http\Livewire\ItemVariant;

use App\Enums\ItemType;
use App\Models\Item;
use App\Models\ItemVariant;
use App\Models\Variant;
use Livewire\Component;

class Form extends Component
{
    public Item $item;

    public ItemVariant $itemVariant;

    public function rules()
    {
        return [
            'itemVariant.variant_id' => [
                'required', 'exists:variants,id',
                function ($attribute, $value, $fail) {
                    $isAttached = false;
                    if (!$this->itemVariant->id) {
                        $isAttached = ItemVariant::where('item_id', $this->item->id)
                            ->where('variant_id', $value)->exists();
                    }
                    if ($isAttached) {
                        $fail('The variant is already selected. Please select another.');
                    }
                },
            ],
            'itemVariant.quantity' => ['required', 'numeric'],
            'itemVariant.price' => ['nullable', 'numeric'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        $this->validate();
        $variant = Variant::find($this->itemVariant->variant_id);
        $this->itemVariant->price = $this->itemVariant->price ? $this->itemVariant->price : $variant->price;
        $this->itemVariant->item_id = $this->item->id;
        $this->itemVariant->save();

        $message = 'The item variant was created.';
        if ($this->itemVariant->id) {
            $message = 'The item variant was updated.';
        }

        request()->session()->flash('status', $message);

        return redirect()->route('items.show', $this->item->id);
    }

    public function mount($itemId, $itemVariantId = null)
    {
        $this->item = Item::find($itemId);
        if($this->item->item_type !== ItemType::SERVICES) {
            request()->session()->flash('error', 'Please select a service type item.');
            return redirect()->route('items.show', $this->item->id);
        }
        $this->itemVariant = ItemVariant::firstOrNew(['id' => $itemVariantId]);
    }

    public function render()
    {
        return view('livewire.item-variant.form');
    }
}
