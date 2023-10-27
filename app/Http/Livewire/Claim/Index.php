<?php

namespace App\Http\Livewire\Claim;

use App\Enums\WalletTransactionType;
use App\Models\Claim;
use App\Traits\WalletTrait;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert, WalletTrait;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteClaim',
            'submitClaim'
        ];
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function delete(Claim $claim)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Claim',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteClaim',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['claim' => $claim->id]
        ]);
    }

    public function deleteClaim($data)
    {
        if ($claim = Claim::find(Arr::get($data, 'data.claim'))) {
            $claim->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The claim has been deleted.',
            ]);
        }
    }

    public function submit(Claim $claim)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Submit Claim',
            'text' => 'Are you sure you want to submit claim?',
            'showConfirmButton' => true,
            'onConfirmed' => 'submitClaim',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Submit',
            'reverseButtons' => true,
            'data' => ['claim' => $claim->id]
        ]);
    }

    public function submitClaim($data)
    {
        if ($claim = Claim::find(Arr::get($data, 'data.claim'))) {
            $this->transaction($claim, $claim->partner, WalletTransactionType::FUND(), $claim->amount);
    
            $claim->is_submitted = true;
            $claim->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The claim was successfully submitted.',
            ]);
        }
    }

    public function render()
    {
        $claims = Claim::searchClaims($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.claim.index', 
            compact('claims'));
    }
}
