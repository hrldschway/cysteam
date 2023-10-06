<?php

namespace App\Http\Livewire\BadOrders;

use App\Models\BadOrder;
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
            'deleteBadOrder'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(BadOrder $badOrder)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Bad Order',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteBadOrder',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['badOrder' => $badOrder->id]
        ]);
    }

    public function deleteBadOrder($data)
    {
        if ($badOrder = BadOrder::find(Arr::get($data, 'data.badOrder'))) {
            $badOrder->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The bad order has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $badOrders = BadOrder::when($this->search, function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })->orderBy('id', 'DESC')->paginate();


        return view('livewire.bad-orders.index', compact('badOrders'));
    }
}
