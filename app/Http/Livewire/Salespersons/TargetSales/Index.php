<?php

namespace App\Http\Livewire\Salespersons\TargetSales;

use App\Models\SalespersonTargetSale;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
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

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteSalespersonTargetSale'
        ];
    }

    public function delete(SalespersonTargetSale $salespersonTargetSale)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Target Sale',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSalespersonTargetSale',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['salespersonTargetSale' => $salespersonTargetSale->id]
        ]);
    }

    public function deleteSalespersonTargetSale($data)
    {
        if ($salespersonTargetSale = SalespersonTargetSale::find(Arr::get($data, 'data.salespersonTargetSale'))) {

            $salespersonTargetSale->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The Salesperson target sale has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $salespersonTargetSales = SalespersonTargetSale::
            searchSalespersonTargetSales($this->search)
                ->orderByDesc('id')->paginate();

        return view('livewire.salespersons.target-sales.index', 
            compact('salespersonTargetSales'));
    }
}
