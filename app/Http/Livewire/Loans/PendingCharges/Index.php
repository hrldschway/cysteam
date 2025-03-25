<?php

namespace App\Http\Livewire\Loans\PendingCharges;

use App\Enums\CollectionTransactionType;
use App\Models\LoanPenalty;
use App\Traits\CollectionTrait;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination, CollectionTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedStatus' => ['except' => 'All'],
        'selectedFilter' => ['except' => 'All'],
        'selectedChargeType' => ['except' => 'All']
    ];

    public $search;
    public $selectedStatus = 'All';
    public $selectedFilter = 'All';
    public $selectedChargeType = 'All';

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'submitPenalty',
            'deletePenalty',
            'cancelPenalty',
            'reactivatePenalty',
            'cannotSubmit'
        ];
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'selectedStatus', 'selectedFilter', 'selectedChargeType'])) {
            $this->resetPage();
        }
    }

    public function submit(LoanPenalty $loanPenalty)
    {
        $this->alert('warning', 'Submit Charge?', [
            'text' => 'Once you submit, you won\'t be able to revert this!',
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Submit',
            'onConfirmed' => $loanPenalty->is_canceled ? 'cannotSubmit' : 'submitPenalty',
            'reverseButtons' => true,
            'allowOutsideClick' => false,
            'timer' => null,
            'data' => ['loanPenalty' => $loanPenalty->id]
        ]);
    }

    public function submitPenalty($data)
    {
        $statusMessage = 'Loan penalty was submitted to collection';

        $loanPenalty = LoanPenalty::find(Arr::get($data, 'data.loanPenalty'));
        $loanPenalty->is_submitted = 1;
        $loanPenalty->save();

		$this->loanAddcollectionTransaction(
			$loanPenalty,
			$loanPenalty->loan->borrower->customer,
			CollectionTransactionType::ADD(),
			$loanPenalty->amount,
			$loanPenalty->created_at->format('Y-m-d'),
			$loanPenalty->description
		);

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function cannotSubmit($data)
    {
        if ($loanPenalty = LoanPenalty::find(Arr::get($data, 'data.loanPenalty'))) {
            $this->alert('warning', '', [
                'position' => 'center',
                'title' => 'Cannot Proceed',
                'text' => 'The ' . strtolower($loanPenalty->charge_type) . ' cannot be submitted as it is canceled. Reactivate it to proceed.',
                'timer' => null,
                'toast' => false,
                'showCancelButton' => true,
                'cancelButtonText' => 'Close'
            ]);
        }
    }

    public function delete(LoanPenalty $loanPenalty)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete ' . $loanPenalty->charge_type,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePenalty',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'reverseButtons' => true,
            'data' => ['loanPenalty' => $loanPenalty->id]
        ]);
    }

    public function deletePenalty($data)
    {
        if ($loanPenalty = LoanPenalty::find(Arr::get($data, 'data.loanPenalty'))) {
            $loanPenalty->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The penalty was successfully deleted.',
            ]);
        }
    }

    public function cancel(LoanPenalty $loanPenalty)
    {
        $this->alert('warning', '', [
            'title' => 'Cancel ' . $loanPenalty->charge_type,
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Confirm',
            'onConfirmed' => 'cancelPenalty',
            'reverseButtons' => true,
            'input' => 'text',
            'inputPlaceholder' => 'Enter reason of cancellation',
            'allowOutsideClick' => false,
            'timer' => null,
            'inputValidator' => '(value) => new Promise((resolve) => { resolve(value ? undefined : "This field is required."); })',
            'data' => ['loanPenalty' => $loanPenalty->id]
        ]);
    }

    public function cancelPenalty($data)
    {
        if ($loanPenalty = LoanPenalty::find(Arr::get($data, 'data.loanPenalty'))) {
            $loanPenalty->is_canceled = true;
            $loanPenalty->cancellation_reason = Arr::get($data, 'value');
            $loanPenalty->save();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The penalty was successfully canceled.',
            ]);
        }
    }

    public function reactivate(LoanPenalty $loanPenalty)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Reactivate ' . $loanPenalty->charge_type,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'reactivatePenalty',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Confirm',
            'reverseButtons' => true,
            'data' => ['loanPenalty' => $loanPenalty->id]
        ]);
    }

    public function reactivatePenalty($data)
    {
        if ($loanPenalty = LoanPenalty::find(Arr::get($data, 'data.loanPenalty'))) {
            $loanPenalty->is_canceled = false;
            $loanPenalty->cancellation_reason = null;
            $loanPenalty->save();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The penalty was successfully canceled.',
            ]);
        }
    }

    public function render()
    {
        $pendingCharges = LoanPenalty::where('is_submitted', false)
            ->whereHas('loan', function ($query) {
                $query->whereHas('borrower', function ($query) {
                    $query->whereHas('customer', function ($query) {
                        $query->searchCustomers($this->search);
                    });
                });
            })
            ->when($this->selectedStatus != 'All', function ($query) {
                $query->where('is_canceled', $this->selectedStatus);
            })
            ->when($this->selectedFilter != 'All', function ($query) {
                $query->where('is_automated', $this->selectedFilter);
            })
            ->when($this->selectedChargeType != 'All', function ($query) {
                $query->where('charge_type', $this->selectedChargeType);
            })
            ->orderByDesc('created_at')
            ->paginate();

        return view('livewire.loans.pending-charges.index', 
            compact(
                'pendingCharges'
            )
        );
    }
}
