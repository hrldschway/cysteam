<?php

namespace App\Http\Livewire\Salespersons;

use App\Models\Salesperson;
use App\Traits\SalespersonAnalysisTrait;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    use LivewireAlert;
    use SalespersonAnalysisTrait;

    protected $paginationTheme  = 'bootstrap';

    public $search;
    public $isLoading = false;
    public $currentMonth, $lastMonth,
            $last2Month, $last3Month;

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public function mount()
    {
        $this->currentMonth = Carbon::now()->startOfMonth()->format('Y-m');
        $this->lastMonth = Carbon::now()->startOfMonth()->subMonth()->format('Y-m');
        $this->last2Month  = Carbon::now()->startOfMonth()->subMonth(2)->format('Y-m');
        $this->last3Month  = Carbon::now()->startOfMonth()->subMonth(3)->format('Y-m');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteSalesperson'
        ];
    }

    public function confirm(Salesperson $salesperson)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'title' => 'Delete Salesperson?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'deleteSalesperson',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'data' => ['salesperson' => $salesperson->id]
        ]);
    }

    public function deleteSalesperson($data)
    {
        if ($salesperson = Salesperson::find(Arr::get($data, 'data.salesperson'))) {
            $salesperson->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The salesperson has been deleted.',
            ]);
        }
    }

    public function fetchData()
    {
        $this->isLoading = true;
        $result = $this->getSalesPerSalespersonLast4Months(
            $this->search
        );
        $this->isLoading = false;

        return $result;
    }

    public function render()
    {
        $salespersons = $this->fetchData();

        return view('livewire.salespersons.index', compact('salespersons'));
    }
}
