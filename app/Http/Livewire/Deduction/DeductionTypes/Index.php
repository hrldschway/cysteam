<?php

namespace App\Http\Livewire\Deduction\DeductionTypes;

use App\Models\DeductionType;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletedDeductionType'
        ];
    }
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(DeductionType $deductionType)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Deduction Type',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletedDeductionType',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['deductionType' => $deductionType->id]
        ]);
    }

    public function deletedDeductionType($data)
    {
        if ($deductionType = DeductionType::find(Arr::get($data, 'data.deductionType'))) {
            $deductionType->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The deduction type has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $deductionTypes = DeductionType::searchDeductionTypes($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.deduction.deduction-types.index', 
            compact('deductionTypes'));
    }
}
