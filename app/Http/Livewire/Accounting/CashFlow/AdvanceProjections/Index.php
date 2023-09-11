<?php

namespace App\Http\Livewire\Accounting\CashFlow\AdvanceProjections;

use App\Models\AdvanceCashflowProjection;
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
    public $type;
    public $cashflowTemplateId;
    public $dateType = 'date';
    public $startDateRange;
    public $endDateRange;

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

    public function mount($type, $cashflowTemplateId, $start, $end)
    {
        $this->type = $type;
        if ($cashflowTemplateId != 'Default') {
            $this->cashflowTemplateId = $cashflowTemplateId;
        } else {
            $this->cashflowTemplateId = null;
        }
        $this->startDateRange = !is_null($start) ? 
            Carbon::parse($start)->format('Y-m-d') : 
                Carbon::parse(now()->startOfMonth())->format('Y-m-d');
        $this->endDateRange = !is_null($end) ? 
            Carbon::parse($end)->format('Y-m-d') : 
                Carbon::parse(now()->addMonth()->endOfMonth())->format('Y-m-d');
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

    public function close()
    {
        $this->emitTo('accounting.cash-flow.index', 'refresh');
        $this->closeModal();
    }

    public function render()
    {
        $advanceCashflowProjections = AdvanceCashflowProjection::
            searchAdvanceCashflowProjections($this->search)
            ->when($this->startDateRange <= $this->endDateRange, function ($query) {
                $query->whereBetween($this->dateType, [$this->startDateRange, $this->endDateRange]);
            })
            ->where('cashflow_template_id', $this->cashflowTemplateId)
            ->where('type', $this->type)->orderByDesc($this->dateType)
            ->paginate(10);

        return view('livewire.accounting.cash-flow.advance-projections.index', 
            compact('advanceCashflowProjections'));
    }
}
