<?php

namespace App\Http\Livewire\Accounting\CashFlow\PurchaseInventoryProjections;

use App\Models\PurchaseInventoryProjection;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Index extends ModalComponent
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $cashflowTemplateId;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePurchaseInventoryProjection',
            'markPurchaseInventoryProjection'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount($cashflowTemplateId)
    {
        if ($cashflowTemplateId != 'Default') {
            $this->cashflowTemplateId = $cashflowTemplateId;
        } else {
            $this->cashflowTemplateId = null;
        }
    }
    
    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function delete(PurchaseInventoryProjection $purchaseInventoryProjection)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Advance Projection',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePurchaseInventoryProjection',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['purchaseInventoryProjection' => $purchaseInventoryProjection->id]
        ]);
    }

    public function deletePurchaseInventoryProjection($data)
    {
        if ($purchaseInventoryProjection = PurchaseInventoryProjection::find(Arr::get($data, 'data.purchaseInventoryProjection'))) {
            $purchaseInventoryProjection->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase inventory projection has been deleted.',
            ]);
        }
    }

    public function mark(PurchaseInventoryProjection $purchaseInventoryProjection)
    {
        $title = $purchaseInventoryProjection->is_confirmed ? 'Mark as Uncheck' : 'Mark as Check';
        $buttonText = $purchaseInventoryProjection->is_confirmed ? 'Uncheck' : 'Check';

        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => $title,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'markPurchaseInventoryProjection',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => $buttonText,
            'reverseButtons' => true,
            'data' => ['purchaseInventoryProjection' => $purchaseInventoryProjection->id]
        ]);
    }

    public function markPurchaseInventoryProjection($data)
    {
        if ($purchaseInventoryProjection = PurchaseInventoryProjection::find(Arr::get($data, 'data.purchaseInventoryProjection'))) {
            if ($purchaseInventoryProjection->is_confirmed) {
                $purchaseInventoryProjection->is_confirmed = 0;
            } else {
                $purchaseInventoryProjection->is_confirmed = 1;
            }
            $purchaseInventoryProjection->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase inventory projection was successfully updated.',
            ]);
        }
    }

    public function close()
    {
        $this->emitTo('accounting.cash-flow.index', 'refresh');
        $this->closeModal();
    }

    public function render()
    {
        $purchaseInventoryProjections = PurchaseInventoryProjection::
            searchPurchaseInventoryProjections($this->search)
            ->where('cashflow_template_id', $this->cashflowTemplateId)
            ->orderByDesc('date')
            ->paginate(10);

        return view('livewire.accounting.cash-flow.purchase-inventory-projections.index', 
            compact('purchaseInventoryProjections'));
    }
}
