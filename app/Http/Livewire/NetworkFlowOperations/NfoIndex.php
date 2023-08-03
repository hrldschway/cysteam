<?php

namespace App\Http\Livewire\NetworkFlowOperations;

use App\Models\Cart;
use App\Models\NetworkFlowOperation;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class NfoIndex extends Component
{
    use LivewireAlert;

    public $selectedCartId, $selectedCartText, $selectedNFOId, $selectedNFOType;

    protected $queryString = [
        'selectedCartId' => ['except' => '', 'as' => 'cart'],
        'selectedNFOId' => ['except' => '', 'as' => 'nfo']
    ];

    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    protected function getSelectedCart()
    {
        return Cart::find($this->selectedCartId);
    }

    public function closeNFO()
    {
        $this->selectedCartId = '';
        $this->selectedCartText = '';
        $this->reset('selectedNFOId', 'selectedNFOType');
        $this->dispatchBrowserEvent('reset-cart');
        $this->dispatchBrowserEvent('saved-width');
    }

    protected function getNetworkFlowOperations()
    {
        return NetworkFlowOperation::select('network_flow_operations.*')
            ->selectRaw('users.name as user')
            ->leftJoin('users', 'users.id', 'network_flow_operations.user_id')
            ->where('network_flow_operations.source_id', $this->selectedCartId)
            ->where('network_flow_operations.source_type', Cart::class)
            ->get();
    }

    public function setSelectedCartId($cartId = '')
    {
        $this->selectedCartId = $cartId;
        $this->reset('selectedNFOId', 'selectedNFOType');
    }

    public function selectNfoId(int $nfoId)
    {
        $this->selectedNFOId = $nfoId;
        $this->selectedNFOType = NetworkFlowOperation::select('type')
            ->where('id', $nfoId)
            ->pluck('type')
            ->first();

        $this->dispatchBrowserEvent('update-width');
    }

    public function mount()
    {
        $this->selectedCartId = request()->cart;
        $this->selectedCartText = Cart::selectRaw("CONCAT(
            CASE
                WHEN si_number IS NULL AND dr_number IS NULL THEN CONCAT('REF #', reference_number, ' - ₱', FORMAT(total_sales, 2))
                WHEN si_number IS NULL THEN CONCAT('DR: #', dr_number, ' - ₱', FORMAT(total_sales, 2))
                ELSE CONCAT('SI: #', si_number, ' - ₱', FORMAT(total_sales, 2))
            END
        ) as text")
            ->where('id', $this->selectedCartId)
            ->pluck('text')
            ->first();
        $this->selectedNFOId = request()->nfo;
        $this->selectedNFOType = NetworkFlowOperation::select('type')
            ->where('id', $this->selectedNFOId)
            ->pluck('type')
            ->first();
    }

    public function render()
    {
        $cart = $this->getSelectedCart();
        $networkFlowOperations = $this->getNetworkFlowOperations();
        return view('livewire.network-flow-operations.nfo-index', compact(
            'cart',
            'networkFlowOperations'
        ));
    }
}
