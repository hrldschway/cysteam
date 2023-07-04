<?php

namespace App\Http\Livewire\Pricings;

use App\Models\Pricing;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $pricing;

    protected function rules()
    {
        return [
            'pricing.name' => ['bail', 'required'],
            'pricing.description' => ['bail', 'nullable'],
            'pricing.discount_rate' => ['bail', 'nullable', 'numeric', 'between:0,100'],
            'pricing.is_percentage' => ['bail', 'boolean'],
            'pricing.sales_discount' => ['bail', 'nullable', 'numeric', 'between:0,100'],
            'pricing.fixed_discount' => ['bail', 'nullable', 'numeric', 'min:0', function($attribute, $value, $onFailure) {
                return Str::contains($value, '-') ? $onFailure('Enter a valid fixed discount.') : null;
            }]
        ];
    }

    public function mount($pricingId = null)
    {
        $this->pricing = Pricing::findOrNew($pricingId);
        $this->pricing->is_percentage = $this->pricing->id ? $this->pricing->is_percentage : true;
    }

    public function updatedPricingIsPercentage($value)
    {
        if ($value == true) {
            $this->pricing->fixed_discount = null;
        } else {
            $this->pricing->sales_discount = null;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->pricing->id ? 
        'The pricing was successfully updated.' : 
        'The pricing was successfully created.';
        
        $this->pricing->save();

        $this->closeModal();
        $this->emitTo('pricings.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.pricings.form');
    }
}
