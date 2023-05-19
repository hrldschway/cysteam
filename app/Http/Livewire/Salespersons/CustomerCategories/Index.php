<?php

namespace App\Http\Livewire\Salespersons\CustomerCategories;

use App\Models\SalespersonCustomerCategory;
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
            'deleteCustomerCategory'
        ];
    }

    public function delete(SalespersonCustomerCategory $customerCategory)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'toast' => false,
            'title' => 'Delete Customer Category',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCustomerCategory',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['customerCategory' => $customerCategory->id]
        ]);
    }

    public function deleteCustomerCategory($data)
    {
        if ($customerCategory = SalespersonCustomerCategory::find(Arr::get($data, 'data.customerCategory'))) {
            $customerCategory->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The Customer category has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $customerCategories = SalespersonCustomerCategory::searchSalespersonCustomerCategories($this->search)
            ->latest()->paginate();

        return view('livewire.salespersons.customer-categories.index', compact('customerCategories'));
    }
}
