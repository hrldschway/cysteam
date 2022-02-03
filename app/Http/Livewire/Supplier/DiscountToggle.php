<?php

namespace App\Http\Livewire\Supplier;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class DiscountToggle extends Component
{
    public Model $model;
    public string $field;
    public $hasStock;

    public function mount()
    {
        $this->hasStock = (bool) $this->model->getAttribute($this->field);
    }

    public function render()
    {
        // dd($this->hasStock);
        return view('livewire.supplier.discount-toggle');
    }

    public function updating($value)
    {
        dd('wtf');
        dd($this->model);
        $this->model->setAttribute($this->field, $value)->save();
    }
}
