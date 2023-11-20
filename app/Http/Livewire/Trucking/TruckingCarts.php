<?php

namespace App\Http\Livewire\Trucking;

use App\Models\Cart;
use App\Models\Trucking;
use App\Traits\CustomWithPagination;
use Livewire\Component;

class TruckingCarts extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $pageName = 'cartsPage';
    public $truckingId;

    protected function getTrucking()
    {
        return Trucking::find($this->truckingId);
    }

    protected function getCartsQuery()
    {
        return Cart::searchCarts($this->search)
            ->where('trucking_id', $this->truckingId);
    }

    protected function getPaginatedCars()
    {
        return $this->getCartsQuery()
            ->paginate(10, ['*'], 'cartsPage');
    }

    public function mount($truckingId)
    {
        $this->truckingId = $truckingId;
    }

    public function render()
    {
        $carts = $this->getPaginatedCars();
        return view('livewire.trucking.trucking-carts', compact('carts'));
    }
}
