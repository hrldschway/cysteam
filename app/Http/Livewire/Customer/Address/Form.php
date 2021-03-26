<?php

namespace App\Http\Livewire\Customer\Address;

use App\Models\Customer;
use Livewire\Component;

class Form extends Component
{
    public $regions = [];
    public $provinces = [];
    public $municipalities = [];
    public $barangays = [];
    public $customer;

    public $selectedRegion = NULL;
    public $selectedProvince = NULL;
    public $selectedMunicipality = NULL;

    public function mount($customerId = null)
    {
        $storage = storage_path('json/philippine_provinces_cities_municipalities_and_barangays_2019v2.json');

        $array = json_decode(file_get_contents($storage), true);

        if (Customer::whereId($customerId)->exists()) {
            $this->customer = Customer::find($customerId);
            $this->selectedRegion = $this->customer->region;
            $this->selectedProvince = $this->customer->province;
            $this->selectedMunicipality = $this->customer->municipality;
            
            $this->regions = $array;

            $region = $this->regions[$this->customer->region];
            $this->provinces = $region['province_list'];

            $province = $this->provinces[$this->customer->province];
            $this->municipalities = $province['municipality_list'];
            
            $municipality = $this->municipalities[$this->customer->municipality];
            $this->barangays = $municipality['barangay_list'];
        } else {
            $this->regions = $array;
        }
    }

    public function render()
    {
        return view('livewire.customer.address.form');
    }

    public function updatedSelectedRegion($key)
    {
        $region = $this->regions[$key];
        $this->provinces = $region['province_list'];
        $this->selectedProvince = NULL;
    }

    public function updatedSelectedProvince($key)
    {
        $province = $this->provinces[$key];
        $this->municipalities = $province['municipality_list'];
        $this->selectedMunicipality = NULL;
    }

    public function updatedSelectedMunicipality($key)
    {
        $municipality = $this->municipalities[$key];
        $this->barangays = $municipality['barangay_list'];
    }
}
