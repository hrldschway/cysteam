<?php

namespace App\Http\Livewire\Supplier\Tabs\Discounts;

use App\Models\Supplier;
use App\Models\SupplierDiscount;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    public $supplier;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteSupplierDiscount'
        ];
    }

    public function mount($supplierId)
    {
        $this->supplier = Supplier::find($supplierId);
    }

    public function delete(SupplierDiscount $supplierDiscount)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Supplier Discount',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSupplierDiscount',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['supplierDiscount' => $supplierDiscount->id]
        ]);
    }

    public function deleteSupplierDiscount($data)
    {
        if ($supplierDiscount = SupplierDiscount::find(Arr::get($data, 'data.supplierDiscount'))) {
            $supplierDiscount->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The supplier discount has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $supplierDiscounts = SupplierDiscount::where('supplier_id', $this->supplier->id)
            ->orderByDesc('id')->paginate();

        return view('livewire.supplier.tabs.discounts.index', 
            compact('supplierDiscounts'));
    }
}
