<?php

namespace App\Http\Livewire\Brands;

use App\Models\Brand;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $brand;

    protected function rules()
    {
        return [
            'brand.name' => ['bail', 'required']
        ];
    }

    public function mount($brandId = null)
    {
        $this->brand = Brand::findOrNew($brandId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->brand->id ?
        'The brand was successfully updated.' :
        'The brand was successfully created.';

        $this->brand->save();

        $this->closeModal();
        $this->emitTo('brands.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.brands.form');
    }
}
