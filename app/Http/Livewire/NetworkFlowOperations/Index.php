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
        'selectedCart' => ['except' => null],
        'networkFlowOperationDisplay' => ['except' => null],
    ];

    public $cart;
    public $networkFlowOperations;
    public $selectedCart;
    public $networkFlowOperationDisplay;
    public $nfoTitle;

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
            'refresh' => '$refresh',
            'updatedSelectedCart' => '$refresh'
        ];
    }

    public function updatedSelectedCart($value)
    {
        $this->cart = Cart::find($value);
        $this->networkFlowOperations = NetworkFlowOperation::where('source_id', $value)
            ->where('source_type', Cart::class)->get();

        $this->networkFlowOperationDisplay = null;
    }

    public function changeNetworkFlowOperationDisplay($networkFlowOperationId)
    {
        $networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
        $this->networkFlowOperationDisplay = $networkFlowOperationId;
        $this->nfoTitle = $networkFlowOperation->type;
    }

    public function render()
    {
        return view('livewire.network-flow-operations.index');
    }
}
