<?php

namespace App\Http\Livewire\Reports\Payments;

use App\Models\Payment;
use App\Traits\CustomWithPagination;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'start' => ['except' => null],
        'end' => ['except' => null]
    ];

    public $search;
    public $start;
    public $end;

    public function mount($start, $end)
    {
        $this->start = Carbon::parse($start)->format('Y-m-d');
        $this->end = Carbon::parse($end)->format('Y-m-d');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $payments = Payment::whereHas('customer', function ($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            })->whereHas('walletTransactions')->whereBetween('date', [$this->start, $this->end])
            ->orderByDesc('date')->paginate();

        return view('livewire.reports.payments.index', 
            compact('payments'));
    }
}
