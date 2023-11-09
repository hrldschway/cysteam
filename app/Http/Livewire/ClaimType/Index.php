<?php

namespace App\Http\Livewire\ClaimType;

use App\Models\ClaimType;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteClaimType'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(ClaimType $claimType)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Claim Type',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteClaimType',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['claimType' => $claimType->id]
        ]);
    }

    public function deleteClaimType($data)
    {
        if ($claimType = ClaimType::find(Arr::get($data, 'data.claimType'))) {
            $claimType->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The claim type has been deleted.',
            ]);
        }
    }
    
    public function render()
    {
        $claimTypes = ClaimType::searchClaimTypes($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.claim-type.index', 
            compact('claimTypes'));
    }
}
