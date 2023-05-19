<?php

namespace App\Http\Livewire\Salespersons\CustomerCategories;

use App\Models\SalespersonCustomerCategory;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $customerCategory;

    protected function rules()
    {
        return [
            'customerCategory.id' => ['bail', 'nullable'],
            'customerCategory.name' => ['bail', 'required']
        ];
    }

    public function mount($customerCategoryId = null)
    {
        $this->customerCategory = SalespersonCustomerCategory::findOrNew($customerCategoryId);
    }

    public function save()
    {
        $this->validate();
        
        $statusMessage = 'Customer category has been created.';
        if ($this->customerCategory->id) {
            $statusMessage = 'Customer category has been updated.';
        }
        
        $this->customerCategory->name = $this->customerCategory->name;
        $this->customerCategory->save();

        $this->closeModal();
        $this->emitTo('salespersons.customer-categories.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.salespersons.customer-categories.form');
    }
}
