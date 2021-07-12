<?php

namespace App\Http\Livewire\Customer\Address;

use App\Models\Barangay;
use App\Models\Customer;
use App\Models\Municipality;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Form extends Component
{
    public $municipalities;
    public $barangays;
    public $customer;
    public $customerId;
    public $selectedMunicipality = NULL;

    public function mount($customerId = null)
    {
        $this->municipalities = Municipality::all();
        $this->barangays = collect();

        $customer = DB::table('customers')->where('id', $customerId)->first();
        if ($customer) {
            if ($customer && !empty($customer->municipality_id)) {
                $this->selectedMunicipality = $customer->municipality_id;
            }   
            
            $this->municipalities = Municipality::all();
            $this->barangays = Barangay::where('municipality_id', $customer->municipality_id)->get();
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
