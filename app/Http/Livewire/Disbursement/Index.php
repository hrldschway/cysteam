<?php

namespace App\Http\Livewire\Disbursement;

use App\Models\Disbursement;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search;

    public $startDateRange;

    public $endDateRange;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirm($municipalityId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['municipalityId' => $municipalityId]);
    }
    public function updateSearch()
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
