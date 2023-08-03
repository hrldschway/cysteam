<?php

namespace App\Http\Livewire\Merchandisers\Customers;

use App\Models\Merchandiser;
use App\Models\MerchandiserCustomer;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $customer_id;
    public $merchandiser;

    protected function rules()
    {
        return [
            'customer_id' => ['bail', 'required', 'exists:customers,id']
        ];
    }

    public function mount($merchandiserId)
    {
        $this->merchandiser = Merchandiser::find($merchandiserId);
    }

    public function create()
    {
        $this->validate();

        $merchandiserCustomer = new MerchandiserCustomer();
        $merchandiserCustomer->merchandiser_id = $this->merchandiser->id;
        $merchandiserCustomer->customer_id = $this->customer_id;
        $merchandiserCustomer->save();
        
        $this->closeModal();
        $this->emitTo('merchandisers.customers.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The merchandiser customer was successfully created.',
        ]);
    }

    public function render()
    {
        return view('livewire.merchandisers.customers.form');
    }
}
