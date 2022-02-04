<?php

namespace App\Http\Livewire;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class Toggle extends Component
{
    public Model $model;
    public string $field;
    public bool $isEnabled;

    public function updating($name, $value)
    {
        $this->model->setAttribute($this->field, $value)->save();
    }

    public function mount()
    {
        $this->isEnabled = (bool) $this->model->getAttribute($this->field);
    }

    public function render()
    {
        return view('livewire.toggle');
    }
}
