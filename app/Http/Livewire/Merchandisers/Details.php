<?php

namespace App\Http\Livewire\Merchandisers;

use App\Models\Merchandiser;
use Livewire\Component;

class Details extends Component
{
    public $merchandiser;

    public function mount($merchandiserId)
    {
        $this->merchandiser = Merchandiser::find($merchandiserId);
    }

    public function render()
    {
        return view('livewire.merchandisers.details');
    }
}
