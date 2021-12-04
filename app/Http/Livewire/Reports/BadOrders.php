<?php

namespace App\Http\Livewire\Reports;

use App\Models\BadOrder;
use Livewire\Component;
use Livewire\WithPagination;

class BadOrders extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedTrucking = 'All';
    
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
        $badOrders = BadOrder::when($this->search, function ($query) {
            $query->where(function ($query) {
                $query->whereHas('cartItem', function ($query) {
                    $query->where('quantity', $this->search)
                        ->orWhereHas('cart', function ($query) {
                            $query->where('reference_number', $this->search)
                                ->orWhereHas('customer', function ($query) {
                                    $query->where('personnel_name', 'LIKE', '%' . $this->search . '%')
                                        ->orWhere('company', 'LIKE', '%' . $this->search . '%');
                                });
                        })->orWhereHas('item', function ($query) {
                            $query->where('name', 'LIKE', '%' . $this->search . '%');
                        });
                });
            })->orWhereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })
        ->when($this->selectedTrucking != 'All', function ($query){
            $query->where(function ($query) {
                $query->whereHas('cartItem', function ($query) {
                    $query->whereHas('cart', function ($query) {
                            $query->whereHas('trucking');
                        });
                    });
                }); 
        })
        ->whereDate('created_at' , '>=', $this->startDate)
        ->whereDate('created_at' , '<=', $this->endDate)
        ->orderByDesc('created_at')->paginate(15);

        $totalBadOrders = $badOrders->sum('total_amount');

        $numberOfBadOrders = $badOrders->count();

        return view('livewire.reports.bad-orders', compact('badOrders', 'totalBadOrders', 'numberOfBadOrders'));
    }
}
