<?php

namespace App\Http\Livewire\CompanyDetails;

use Livewire\Component;

class Form extends Component
{
    public $companyDetail;

    public $selectedType;

    public function mount()
    {
        $this->selectedType = ucwords(str_replace('-', ' ', $this->selectedType));
    }

    public function render()
    {
        return view('livewire.company-details.form');
    }
}
