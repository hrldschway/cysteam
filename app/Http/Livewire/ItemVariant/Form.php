<?php

namespace App\Http\Livewire\ItemVariant;

use App\Enums\ItemType;
use App\Models\Item;
use App\Models\ItemVariant;
use App\Models\Variant;
use Livewire\Component;

class Form extends Component
{
    public $itemId;

    public ItemVariant $itemVariant;

    public function rules()
    {
        return [
            'itemVariant.variant_id' => [
                'required', 'exists:variants,id',
                function ($attribute, $value, $fail) {
                    $isAttached = false;
                    if (!$this->itemVariant->id) {
                        $isAttached = ItemVariant::where('item_id', $this->itemId)
                            ->where('variant_id', $value)->exists();
                    }
                    if ($isAttached) {
                        $fail('The variant is already selected. Please select another.');
                    }
                },
            ],
            'itemVariant.price' => ['nullable', 'numeric'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function getItem()
    {
        return Item::find($this->itemId);
    }

    public function save()
    {
        $this->validate();

        $item = $this->getItem();
        $variant = Variant::find($this->itemVariant->variant_id);
        $message = 'The item variant was created.';
        if ($this->itemVariant->id) {
            $message = 'The item variant was updated.';
        }
        $this->itemVariant->price = $this->itemVariant->price ? $this->itemVariant->price : $variant->price;
        $this->itemVariant->item_id = $item->id;
        $this->itemVariant->save();

        request()->session()->flash('status', $message);

        return redirect()->route('items.show', $item->id);
    }

    public function mount($itemId, $itemVariantId = null)
    {
        $this->itemId = $itemId;
        $this->itemVariant = ItemVariant::firstOrNew(['id' => $itemVariantId]);
    }

    public function render()
    {
        $item = $this->getItem();

        return view('livewire.item-variant.form', compact('item'));
    }
}
