<?php

namespace App\Http\Livewire\Customer\Address;

use App\Models\Barangay;
use App\Models\Customer;
use App\Models\Municipality;
use Livewire\Component;

class Form extends Component
{
    public $municipalities;
    public $barangays;
    public $customer; 

    public $selectedMunicipality = NULL;
    public $selectedBarangay = NULL;

    public function mount($customerId = null)
    {
        $this->municipalities = Municipality::all();
        $this->barangays = collect();

        if (Customer::whereId($customerId)->exists()) {
            $this->customer = Customer::find($customerId);
            if($this->customer->municipality)
            {
                $this->selectedMunicipality = $this->customer->municipality->id;
                $this->selectedBarangay = $this->customer->barangay->id;
            }
       
            
            $this->municipalities = Municipality::all();
            $this->barangays = Barangay::all();
            
        } else {
            $this->municipalities = Municipality::all();
            $this->barangays = collect();
        }
    }

    public function render()
    {
        return view('livewire.customer.address.form');
    }

    public function updatedSelectedMunicipality($municipalityId)
    {
        if(!is_null($municipalityId))
        {
            $this->barangays = Barangay::where('municipality_id', $municipalityId)->get();
        }
    }
}
