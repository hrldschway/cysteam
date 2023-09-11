<?php

namespace App\Http\Livewire\Sizes;

use App\Enums\UnitOfMeasurement;
use App\Models\Size;
use BenSampo\Enum\Rules\EnumValue;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $size;
    
    protected function rules()
    {
        return [
            'size.name' => ['bail', 'required'],
            'size.unit_of_measurement' => ['bail', 'required', new EnumValue(UnitOfMeasurement::class)],
            'size.quantity' => ['bail', 'required', 'numeric', 'gt:0'],
            'size.width' => ['bail', 'nullable', 'numeric'],
            'size.height' => ['bail', 'nullable', 'numeric'],
            'size.length' => ['bail', 'nullable', 'numeric'],
            'size.weight' => ['bail', 'nullable', 'numeric'],
        ];
    }

    public function mount($sizeId = null)
    {
        $this->size = Size::findOrNew($sizeId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->size->id ?
        'The size was successfully updated.' :
        'The size was successfully created.';

        $this->size->save();

        $this->closeModal();
        $this->emitTo('sizes.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }


    public function render()
    {
        $unitOfMeasurements = UnitOfMeasurement::getValues();

        return view('livewire.sizes.form', 
            compact('unitOfMeasurements'));
    }
}
