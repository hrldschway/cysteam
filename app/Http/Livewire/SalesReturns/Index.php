<?php

namespace App\Http\Livewire\SalesReturns;

use App\Models\SalesReturn;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteSalesReturn'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(SalesReturn $salesReturn)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Sales Return',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSalesReturn',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['salesReturn' => $salesReturn->id]
        ]);
    }

    public function deleteSalesReturn($data)
    {
        if ($salesReturn = SalesReturn::find(Arr::get($data, 'data.salesReturn'))) {
            $salesReturn->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The sales return has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $salesReturns = SalesReturn::when($this->search, function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })->orderBy('id', 'DESC')->paginate();

        return view('livewire.sales-returns.index', compact('salesReturns'));
    }
}
