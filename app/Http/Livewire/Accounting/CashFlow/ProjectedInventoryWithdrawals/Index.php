<?php

namespace App\Http\Livewire\Accounting\CashFlow\ProjectedInventoryWithdrawals;

use App\Models\ProjectedInventoryWithdrawal;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Index extends ModalComponent
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteProjectedInventoryWithdrawal'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }
    
    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function delete(ProjectedInventoryWithdrawal $projectedInventoryWithdrawal)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Projected Inventory Withdrawal',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteProjectedInventoryWithdrawal',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['projectedInventoryWithdrawal' => $projectedInventoryWithdrawal->id]
        ]);
    }

    public function deleteProjectedInventoryWithdrawal($data)
    {
        if ($projectedInventoryWithdrawals = ProjectedInventoryWithdrawal::find(Arr::get($data, 'data.projectedInventoryWithdrawals'))) {
            $projectedInventoryWithdrawals->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The projected inventory withdrawal has been deleted.',
            ]);
        }
    }

    public function close()
    {
        $this->emitTo('accounting.cash-flow.index', 'refresh');
        $this->closeModal();
    }

    public function render()
    {
        $projectedInventoryWithdrawals = ProjectedInventoryWithdrawal::
            searchProjectedInventoryWithdrawals($this->search)
            ->orderByDesc('date')
            ->paginate(10);

        return view('livewire.accounting.cash-flow.projected-inventory-withdrawals.index', 
            compact('projectedInventoryWithdrawals'));
    }
}
