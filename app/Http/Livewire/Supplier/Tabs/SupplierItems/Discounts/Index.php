<?php

namespace App\Http\Livewire\Supplier\Tabs\SupplierItems\Discounts;

use App\Models\SupplierItem;
use App\Models\SupplierItemDiscount;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $supplierItem;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteSupplierItemDiscount'
        ];
    }

    public function mount($supplierItemId)
    {
        $this->supplierItem = SupplierItem::find($supplierItemId);
    }

    public function delete(SupplierItemDiscount $supplierItemDiscount)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Supplier Discount',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSupplierItemDiscount',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['supplierItemDiscount' => $supplierItemDiscount->id]
        ]);
    }

    public function deleteSupplierItemDiscount($data)
    {
        if ($supplierItemDiscount = SupplierItemDiscount::find(Arr::get($data, 'data.supplierItemDiscount'))) {
            $supplierItemDiscount->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The supplier item discount has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $supplierItemDiscounts = $this->supplierItem->supplierItemDiscounts()
            ->orderByDesc('id')->paginate(5);

        return view('livewire.supplier.tabs.supplier-items.discounts.index', 
            compact('supplierItemDiscounts'));
    }
}
