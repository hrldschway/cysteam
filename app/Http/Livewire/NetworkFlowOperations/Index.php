<?php

namespace App\Http\Livewire\NetworkFlowOperations;

use App\Models\Cart;
use App\Models\NetworkFlowOperation;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    protected $queryString = [
        'selectedCart' => ['except' => null]
    ];

    public $cart;
    public $bookingDate;
    public $networkFlowOperations;
    public $selectedCart;

    public function mount()
    {
        if ($this->selectedCart) {
            $this->cart = Cart::find($this->selectedCart);
            $this->networkFlowOperations = NetworkFlowOperation::where('source_id', $this->selectedCart)
                ->where('source_type', Cart::class)->get();
        }
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function updatedSelectedCart($value)
    {
        $this->cart = Cart::find($value);
        $this->networkFlowOperations = NetworkFlowOperation::where('source_id', $value)
            ->where('source_type', Cart::class)->get();
    }

    public function render()
    {
        return view('livewire.network-flow-operations.index');
    }
}
