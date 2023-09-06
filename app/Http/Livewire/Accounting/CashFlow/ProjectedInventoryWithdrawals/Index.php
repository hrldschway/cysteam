<?php

namespace App\Http\Livewire\Accounting\CashFlow\ProjectedInventoryWithdrawals;

use App\Models\ProjectedInventoryWithdrawal;
use App\Traits\CustomWithPagination;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Index extends ModalComponent
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'dateType' => ['except' => 'date'],
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null]
    ];

    public $search;
    public $cashflowTemplateId;
    public $dateType = 'date';
    public $startDateRange;
    public $endDateRange;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteProjectedInventoryWithdrawal',
            'markProjectedInventoryWithdrawal',
            'markProjectedInventoryWithdrawalClaim'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount($cashflowTemplateId, $start, $end)
    {
        if ($cashflowTemplateId != 'Default') {
            $this->cashflowTemplateId = $cashflowTemplateId;
        } else {
            $this->cashflowTemplateId = null;
        }
        $this->startDateRange = Carbon::parse($start)->format('Y-m-d');
        $this->endDateRange = Carbon::parse($end)->format('Y-m-d');
    }

    public function updatedStartDateRange($value)
    {
        if ($this->startDateRange > $this->endDateRange) {
            $this->errorAlertMessage('start');
        } else {
            $this->startDateRange = Carbon::parse($value)->format('Y-m-d');
        }
    }

    public function updatedEndDateRange($value)
    {
        if ($this->startDateRange > $this->endDateRange) {
            $this->errorAlertMessage('end');
        } else {
            $this->endDateRange = Carbon::parse($value)->format('Y-m-d');
        }
    }

    public function errorAlertMessage($date)
    {
        $message = $date == 'start' ? 
        'The start date must be before or equal to the end date.' :
        'The end date must be after or equal to the start date.';

        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'showConfirmButton' => true,
            'confirmButtonText' => 'Okay',
            'text' => $message,
        ]);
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

    public function markAsConfirm(ProjectedInventoryWithdrawal $projectedInventoryWithdrawal)
    {
        $title = $projectedInventoryWithdrawal->is_confirmed ? 'Mark as Uncheck' : 'Mark as Check';
        $buttonText = $projectedInventoryWithdrawal->is_confirmed ? 'Uncheck' : 'Check';

        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => $title,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'markProjectedInventoryWithdrawal',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => $buttonText,
            'reverseButtons' => true,
            'data' => ['projectedInventoryWithdrawal' => $projectedInventoryWithdrawal->id]
        ]);
    }

    public function markProjectedInventoryWithdrawal($data)
    {
        if ($projectedInventoryWithdrawal = ProjectedInventoryWithdrawal::find(Arr::get($data, 'data.projectedInventoryWithdrawal'))) {
            if ($projectedInventoryWithdrawal->is_confirmed) {
                $projectedInventoryWithdrawal->is_confirmed = 0;
            } else {
                $projectedInventoryWithdrawal->is_confirmed = 1;
            }
            $projectedInventoryWithdrawal->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The projected inventory withdrawal was successfully updated.',
            ]);
        }
    }

    public function markAsClaim(ProjectedInventoryWithdrawal $projectedInventoryWithdrawal)
    {
        $title = $projectedInventoryWithdrawal->is_claimed ? 'Mark as Uncheck' : 'Mark as Check';
        $buttonText = $projectedInventoryWithdrawal->is_claimed ? 'Uncheck' : 'Check';

        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => $title,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'markProjectedInventoryWithdrawalClaim',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => $buttonText,
            'reverseButtons' => true,
            'data' => ['projectedInventoryWithdrawal' => $projectedInventoryWithdrawal->id]
        ]);
    }

    public function markProjectedInventoryWithdrawalClaim($data)
    {
        if ($projectedInventoryWithdrawal = ProjectedInventoryWithdrawal::find(Arr::get($data, 'data.projectedInventoryWithdrawal'))) {
            if ($projectedInventoryWithdrawal->is_claimed) {
                $projectedInventoryWithdrawal->is_claimed = 0;
            } else {
                $projectedInventoryWithdrawal->is_claimed = 1;
            }
            $projectedInventoryWithdrawal->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The projected inventory withdrawal was successfully updated.',
            ]);
        }
    }

    public function render()
    {
        $projectedInventoryWithdrawals = ProjectedInventoryWithdrawal::
            searchProjectedInventoryWithdrawals($this->search)
            ->when($this->startDateRange <= $this->endDateRange, function ($query) {
                $query->whereBetween($this->dateType, [$this->startDateRange, $this->endDateRange]);
            })
            ->where('cashflow_template_id', $this->cashflowTemplateId)
            ->orderByDesc($this->dateType)
            ->paginate(10);

        return view('livewire.accounting.cash-flow.projected-inventory-withdrawals.index', 
            compact('projectedInventoryWithdrawals'));
    }
}
