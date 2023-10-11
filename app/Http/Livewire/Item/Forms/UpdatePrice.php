<?php

namespace App\Http\Livewire\Item\Forms;

use App\Enums\ItemHistoryType;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Models\Item;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class UpdatePrice extends ModalComponent
{
    use LivewireAlert;

    public $itemId;
    public $price;
    public $price_with_tax;

    protected function rules()
    {
        return [
            'price' => ['required', 'numeric', 'gt:0']
        ];
    }

    public function mount($itemId)
    {
        $this->itemId = $itemId;
        $item = Item::find($itemId);
        $this->price = $item->price;
        $this->price_with_tax = $item->price_with_tax;
    }

    public function update()
    {
        $this->validate();

        $item = Item::find($this->itemId);
        $previousPrice = object_get($item, 'price_with_tax', 0);
        $item->price = $this->price;
        $item->save();

        event(new ItemHistoryWasGenerated(ItemHistoryType::PRICE(), $item->id, $previousPrice, $item->price_with_tax, auth()->user()->id));
        
        $this->closeModal();
        $this->emitTo('item.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The item price was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.item.forms.update-price');
    }
}
