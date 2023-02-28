<?php

namespace App\Http\Livewire\Bank;

use App\Models\Bank;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;
    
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
        $banks = Bank::searchBanks($this->search)->latest()->paginate();

        return view('livewire.bank.index', compact('banks'));
    }
}
