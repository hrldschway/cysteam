<?php

namespace App\Http\Livewire\Pricings;

use App\Models\Pricing;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1]
    ];

    public $searchQuery = '';

    public function render()
    {
        $pricings = Pricing::when($this->searchQuery, function($query) {
                $query->whereName($this->searchQuery);
            })->paginate();

        return view('livewire.pricings.index', compact('pricings'));
    }
}
