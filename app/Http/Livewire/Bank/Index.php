<?php

namespace App\Http\Livewire\Bank;

use App\Models\Bank;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $queryString = [
        'search' => ['except' => 'All']
    ];

    public function getListeners()
    {
        return [
            'refreshBank' => '$refresh',
            'deleteBank'
        ];
    }

    public function confirmDeleteBank(Bank $bank)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'title' => 'Delete Bank?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteBank',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'reverseButtons' => true,
            'data' => ['bank' => $bank->id]
        ]);
    }

    public function deleteBank($data)
    {
        if ($bank = Bank::find(Arr::get($data, 'data.bank'))) {
            $bank->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The Bank has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $banks = Bank::select('banks.*')->searchBanks($this->search)
            ->leftJoin('borrowers', 'borrowers.id', 'banks.borrower_id')
            ->leftJoin('customers', 'customers.id', 'borrowers.customer_id')
            ->orWhere(function ($query) {
                if (!$this->search) {
                    $query->whereNull('customers.company')
                        ->orWhere('customers.personnel_name', '=', null);
                } else {
                    $query->where('customers.company', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('customers.personnel_name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('customers.name', 'LIKE', '%' . $this->search . '%');
                }
            })
            ->orderByDesc('banks.created_at')
            ->paginate(12);

        return view('livewire.bank.index', compact('banks'));
    }
}
