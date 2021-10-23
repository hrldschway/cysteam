<?php

namespace App\Http\Livewire\Modifiers;

use App\Models\Modifier;
use Livewire\Component;

class Form extends Component
{
    public Modifier $modifier;

    protected function rules() {
        return [
            'modifier.name' => ['required']
        ];
    }

    protected function updated($propertyName) {
        $this->validateOnly($propertyName);
    }

    public function save() {
        $this->validate();

        $this->modifier->save();

        $message = 'The modifier was created.';
        if($this->modifier->id) {
            $message = 'The modifier was updated.';
        }

        request()->session()->flash('status', $message);

        return redirect()->route('modifiers.show', $this->modifier->id);
    }

    public function mount($modifierId = null) {
        $this->modifier = Modifier::firstOrNew(['id' => $modifierId]);
    }

    public function render()
    {
        return view('livewire.modifiers.form');
    }
}
