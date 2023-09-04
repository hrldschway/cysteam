<?php

namespace App\Http\Livewire\Accounting\CashFlow\AdvanceProjections;

use App\Models\AdvanceCashflowProjection;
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
    public $type;
    public $cashflowTemplateId;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteAdvanceCashflowProjection'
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

    public function mount($type, $cashflowTemplateId)
    {
        $this->type = $type;
        if ($cashflowTemplateId != 'Default') {
            $this->cashflowTemplateId = $cashflowTemplateId;
        } else {
            $this->cashflowTemplateId = null;
        }
    }

    public function delete(AdvanceCashflowProjection $advanceCashflowProjection)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Advance Projection',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAdvanceCashflowProjection',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['advanceCashflowProjection' => $advanceCashflowProjection->id]
        ]);
    }

    public function deleteAdvanceCashflowProjection($data)
    {
        if ($advanceCashflowProjection = AdvanceCashflowProjection::find(Arr::get($data, 'data.advanceCashflowProjection'))) {
            $advanceCashflowProjection->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The advance cashflow projection has been deleted.',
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
        $advanceCashflowProjections = AdvanceCashflowProjection::
            searchAdvanceCashflowProjections($this->search)
            ->where('cashflow_template_id', $this->cashflowTemplateId)
            ->where('type', $this->type)->orderByDesc('date')
            ->paginate(10);

        return view('livewire.accounting.cash-flow.advance-projections.index', 
            compact('advanceCashflowProjections'));
    }
}
