<?php

namespace App\Http\Livewire\Reports;

use App\Models\Supplier;
use App\Traits\CustomWithPagination;
use App\Traits\ItemSalesTrait;
use Illuminate\Http\Request;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class SupplierItemSales extends Component
{
    use LivewireAlert, ItemSalesTrait, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedSupplier' => ['except' => null]
    ];

    public $search;
    public $selectedSupplier;
    public $startDate;
    public $endDate;

    public function selectSupplier($value)
    {
        $this->selectedSupplier = $value;
    }

    public function mount(Request $request)
    {
        $this->startDate = $request->start;
        $this->endDate = $request->end;
        $this->selectedSupplier = Supplier::select('id')
            ->where('is_principal', 1)
            ->orderBy('name')
            ->pluck('id')
            ->first();
    }

    public function fetchData()
    {
        return $this->supplierItemSales(
            $this->selectedSupplier,
            $this->startDate,
            $this->endDate
        );
    }

    public function render()
    {
        $suppliers = Supplier::searchSuppliers($this->search)
            ->where('is_principal', 1)
            ->orderBy('name')
            ->get();

        $supplierItems = $this->fetchData()->paginate(10);
        $supplierItemsStats = $this->fetchData()->get();

        return view('livewire.reports.supplier-item-sales', 
            compact(
                'suppliers',
                'supplierItems',
                'supplierItemsStats'
            )
        );
    }
}
