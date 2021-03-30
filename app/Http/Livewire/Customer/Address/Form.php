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

        // $storage = storage_path('json/philippine_provinces_cities_municipalities_and_barangays_2019v2.json');

        // $array = json_decode(file_get_contents($storage), true);

        if (Customer::whereId($customerId)->exists()) {
            $this->customer = Customer::find($customerId);
            $this->selectedMunicipality = $this->customer->municipality->id;
            $this->selectedBarangay = $this->customer->barangay->id;
            
            $this->municipalities = Municipality::all();
            $this->barangays = Barangay::all();

            // $region = $this->regions[$this->customer->region];
            // $this->provinces = $region['province_list'];

            // $province = $this->provinces[$this->customer->province];
            // $this->municipalities = $province['municipality_list'];
            
          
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

        // $this->barangays = Barangay::where('municipality_id', $municipality_id)->get();
        // $this->selectedBarangay = NULL;

        // $region = $this->regions[$key];
        // $this->provinces = $region['province_list'];
        // $this->selectedProvince = NULL;
    }

    // public function updatedSelectedBarangay($barangay)
    // {
    //     if (!is_null($barangay)) {
    //         $this->street = Street::where('barangay_id', $state)->get();
    //     }

    //     $province = $this->provinces[$key];
    //     $this->municipalities = $province['municipality_list'];
    //     $this->selectedMunicipality = NULL;
    // }

    // public function updatedSelectedMunicipality($key)
    // {
    //     $municipality = $this->municipalities[$key];
    //     $this->barangays = $municipality['barangay_list'];
    // }
}
