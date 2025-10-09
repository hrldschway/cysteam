<?php

namespace App\Http\Livewire\ReceiptNumberLogs;

use App\Models\ReceiptNumberLog;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $receiptNumberLogs = ReceiptNumberLog::searchReceiptNumberLogs($this->search)
            ->with(['cart'])
            ->orderBy('log_at', 'desc')
            ->paginate();

        return view('livewire.receipt-number-logs.index', compact('receiptNumberLogs'));
    }
}
