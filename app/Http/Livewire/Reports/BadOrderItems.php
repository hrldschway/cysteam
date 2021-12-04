<?php

namespace App\Http\Livewire\Reports;
use App\Models\Supplier;
use App\Models\BadOrderItem;
use Livewire\WithPagination;

use Livewire\Component;

class BadOrderItems extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedSupplier = 'All';
    
    public $filter;

    public $startDate;

    public $endDate;

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->filter = request()->filter;
        $this->startDate = request()->start ? request()->start : date('Y-m-d');
        $this->endDate = request()->end ? request()->end : date('Y-m-d');
    }

    public function render()
    {
        $suppliers = Supplier::where('is_principal', 1)->get();

        $badOrderItems = BadOrderItem::searchBadOrderItems($this->search)
            ->when($this->selectedSupplier != 'All', function ($query) {
                $query->whereHas('item', function ($query) {
                    $query->whereHas('supplierItems', function ($query) {
                        $query->whereHas('supplier', function ($query) {
                            $query->where('id', $this->selectedSupplier);
                        });
                    });
                });
            })->whereDate('created_at' , '>=', $this->startDate)
            ->whereDate('created_at' , '<=', $this->endDate)
            ->orderByDesc('created_at')->paginate();

        return view('livewire.reports.bad-order-items', compact('badOrderItems', 'suppliers'));
    }
}
