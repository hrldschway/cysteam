<?php

namespace App\Http\Livewire\Accounting;

use App\Models\Budget;
use Livewire\Component;
use Livewire\WithPagination;

class Budgets extends Component
{
    use WithPagination;

    public $search = '';
    public $start_date;
    public $end_date;

    protected $queryString = ['search', 'start_date', 'end_date'];

    public function render()
    {
        $budgets = Budget::query()
            ->when($this->search, function ($query, $search) {
                $query->where('metric', 'like', '%' . $search . '%');
            })
            ->when($this->start_date, function ($query, $start_date) {
                $query->where('start_date', '>=', $start_date);
            })
            ->when($this->end_date, function ($query, $end_date) {
                $query->where('end_date', '<=', $end_date);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.accounting.budgets.budgets', [
            'budgets' => $budgets,
        ]);
    }
}
