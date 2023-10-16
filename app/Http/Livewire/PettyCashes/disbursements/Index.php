<?php

namespace App\Http\Livewire\PettyCashes\Disbursements;

use App\Models\PettyCash;
use App\Models\PettyCashDisbursement;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'filterBy' => ['except' => 'All']
    ];

    public $search;
    public $filterBy = 'All';
    public $pettyCash;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePettyCashDisbursement'
        ];
    }

    public function mount($pettyCashId)
    {
        $this->pettyCash = PettyCash::find($pettyCashId);
    }

    public function delete(PettyCashDisbursement $pettyCashDisbursement)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Petty Cash Disbursement',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePettyCashDisbursement',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['pettyCashDisbursement' => $pettyCashDisbursement->id]
        ]);
    }

    public function deletePettyCashDisbursement($data)
    {
        if ($pettyCashDisbursement = PettyCashDisbursement::find(Arr::get($data, 'data.pettyCashDisbursement'))) {
            $pettyCashDisbursement->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The petty cash disbursement has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $pettyCashDisbursements = $this->pettyCash->pettyCashDisbursements()
            ->searchPettyCashDisbursements($this->search)
            ->when($this->filterBy == 'unliquidated', function ($query) {
                $query->where('is_liquidated', false);
            })->when($this->filterBy == 'liquidated', function ($query) {
                $query->where('is_liquidated', true);
            })
            ->orderByDesc('created_at')
            ->paginate();

        return view('livewire.petty-cashes.disbursements.index', 
            compact('pettyCashDisbursements'));
    }
}
