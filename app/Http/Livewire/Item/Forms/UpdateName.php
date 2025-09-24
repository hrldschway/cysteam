<?php

namespace App\Http\Livewire\Item\Forms;

use App\Enums\ItemHistoryType;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Models\Item;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class UpdateName extends ModalComponent
{
    use LivewireAlert;

    public $item;
    public $previousName;

    protected function rules()
    {
        return [
            'item.name' => ['required', Rule::unique('items', 'name')->ignore($this->item->id)],
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::find($itemId);
        $this->previousName = $this->item->name;
    }

    public function update()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $this->item->save();
            event(new ItemHistoryWasGenerated(ItemHistoryType::NAME(), $this->item->id, $this->previousName, $this->item->name, auth()->user()->id));

            DB::commit();
            
            $this->closeModal();
            $this->emitTo('item.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The item name was successfully updated.',
            ]);

        } catch (\Throwable $th) {
            DB::rollback();
            
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => null, 
                'confirmButtonText' => 'Okay',
                'showConfirmButton' => true,
                'toast' => false,
                'text' => 'Something went wrong when updating the item name.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.item.forms.update-name');
    }
}
