<?php

namespace App\Http\Livewire\ServiceCharge;

use App\Models\ServiceCharge;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $serviceCharge;

    protected function rules()
    {
        return [
            'serviceCharge.name' => ['bail', 'required'],
            'serviceCharge.rate' => ['bail', 'numeric', 'required'],
            'serviceCharge.is_default' => ['bail', 'boolean', function ($attr, $value, $fail) {
                if (
                    $value && $hasDefaultServiceCharge = ServiceCharge::where('is_default', true)
                    ->where('id', '!=', $this->serviceCharge->id)->exists()
                ) {
                    $fail('You already have a default service charge.');
                }
            }]
        ];
    }

    public function mount($serviceChargeId = null)
    {
        $this->serviceCharge = ServiceCharge::findOrNew($serviceChargeId);
        if (!$this->serviceCharge->id) {
            $this->serviceCharge->is_default = false;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->serviceCharge->id
            ? 'The service charge was successfully updated.'
            : 'The service charge was successfully created.';
            
        $this->serviceCharge->save();

        $this->closeModal();
        $this->emitTo('service-charge.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.service-charge.form');
    }
}
