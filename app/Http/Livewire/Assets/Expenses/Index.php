<?php

namespace App\Http\Livewire\Assets\Expenses;

use App\Models\Expense;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $assetId;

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

    public function mount($assetId)
    {
        $this->assetId = $assetId;
    }

    public function render()
    {
        $assetExpenses = Expense::searchExpenses($this->search)
            ->where('asset_id', $this->assetId)
            ->orderByDesc('id')->paginate(10);

        return view('livewire.assets.expenses.index', 
            compact('assetExpenses'));
    }
}
