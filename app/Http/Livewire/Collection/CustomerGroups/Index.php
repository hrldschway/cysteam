<?php

namespace App\Http\Livewire\Collection\CustomerGroups;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function fetchData()
    {
        $query = DB::table('customer_groups as cg')
            ->leftJoin('customers as c', 'c.customer_group_id', '=', 'cg.id')
            ->leftJoin('collections as col', 'col.customer_id', '=', 'c.id')
            ->leftJoin('collection_transactions as ct', 'ct.collection_id', '=', 'col.id')
            ->select(
                'cg.id as customer_group_id',
                'cg.name as customer_group_name',
                DB::raw('SUM(ct.balance) as total_balance'),
                DB::raw("'customer group' as type")
            )
            ->where('ct.type', 'add')
            ->where('ct.balance', '>', 0)
            ->whereNull('ct.deleted_at')
            ->where('cg.name', 'LIKE', '%' . $this->search . '%')
            ->groupBy('cg.id', 'cg.name')
            ->union(
                DB::table('customers as c2')
                    ->leftJoin('collections as col2', 'col2.customer_id', '=', 'c2.id')
                    ->leftJoin('collection_transactions as ct2', 'ct2.collection_id', '=', 'col2.id')
                    ->select(
                        'c2.id as customer_id',
                        'c2.name as customer_group_name',
                        DB::raw('SUM(ct2.balance) as total_balance'),
                        DB::raw("'customer' as type")
                    )
                    ->where('ct2.type', 'add')
                    ->where('ct2.balance', '>', 0)
                    ->where('c2.name', 'LIKE', '%' . $this->search . '%')
                    ->whereNull('ct2.deleted_at')
                    ->whereNull('c2.customer_group_id')
                    ->groupBy('c2.id', 'c2.name')
            )
            ->paginate();

        return $query;
    }

    public function render()
    {
        $customerGroups = $this->fetchData();

        return view('livewire.collection.customer-groups.index', 
            compact('customerGroups'));
    }
}
