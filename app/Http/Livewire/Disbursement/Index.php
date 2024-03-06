<?php

namespace App\Http\Livewire\Disbursement;

use App\Models\Disbursement;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null]
    ];

    public $search;
    public $startDateRange;
    public $endDateRange;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $disbursements = Disbursement::searchDisbursements($this->search)
            ->when($this->startDateRange && $this->endDateRange, function ($query) {
                $query->whereBetween('disburse_at', [$this->startDateRange, $this->endDateRange]);
            })->orderByDesc('created_at')->paginate(15);

        return view('livewire.disbursement.index', compact('disbursements'));
    }
}
