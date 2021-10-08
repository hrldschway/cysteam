<?php

namespace App\Http\Livewire\Variant;

use App\Models\Variant;
use Livewire\Component;

class Form extends Component
{
    public Variant $variant;

    protected function rules() {
        return [
            'variant.name' => ['required', 'unique:variants,name,' . $this->variant->id],
            'variant.price' => ['nullable', 'numeric'],
            'variant.acronym' => ['nullable'],
        ];
    }

    public function updated($propertyName) {
        $this->validateOnly($propertyName);
    }

    public function save() {
        $this->validate();

        $this->variant->save();

        $message = 'The variant was created.';
        if($this->variant->id) {
            $message = 'The variant was updated.';
        }

        request()->session()->flash('status', $message);

        return redirect()->route('variants.index');
    }

    public function mount($variantId = null) {
        $this->variant = Variant::firstOrNew(['id' => $variantId]);
    }

    public function render()
    {
        return view('livewire.variant.form');
    }
}
