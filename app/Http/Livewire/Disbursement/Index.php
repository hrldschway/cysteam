<?php

namespace App\Http\Livewire\Disbursement;

use App\Models\Disbursement;
use App\Models\PettyCash;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search;

    public $startDateRange;

    public $endDateRange;

    public function mount()
    {
        $this->startDateRange = date('Y-m-d');
        $this->endDateRange = date('Y-m-d');
    }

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
            ->whereDate('created_at', '>=' , $this->startDateRange)
                ->whereDate('created_at', '<=' , $this->endDateRange)
                    ->orderByDesc('created_at')->paginate(15);

        return view('livewire.disbursement.index', compact('disbursements'));
    }
}
