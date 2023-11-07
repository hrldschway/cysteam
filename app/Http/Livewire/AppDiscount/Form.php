<?php

namespace App\Http\Livewire\AppDiscount;

use App\Enums\DiscountType;
use App\Models\AppDiscount;
use BenSampo\Enum\Rules\EnumValue;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $appDiscount;

    protected function rules()
    {
        return [
            'appDiscount.name' => ['bail', 'required'],
            'appDiscount.discount' => ['bail', 'numeric', 'required', 'gt:0'],
            'appDiscount.is_percentage' => ['bail', 'boolean'],
            'appDiscount.type' => ['bail', 'required', new EnumValue(DiscountType::class)]
        ];
    }

    public function mount($appDiscountId = null)
    {
        $this->appDiscount = AppDiscount::findOrNew($appDiscountId);

        if (!$this->appDiscount->id) {
            $this->appDiscount->is_percentage = false;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->appDiscount->id
            ? 'The app discount was successfully updated.'
            : 'The app discount was successfully created.';

        $this->appDiscount->save();

        $this->closeModal();
        $this->emitTo('app-discount.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        $types = DiscountType::getValues();

        return view('livewire.app-discount.form', 
            compact('types'));
    }
}
