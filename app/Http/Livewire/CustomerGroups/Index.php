<?php

namespace App\Http\Livewire\CustomerGroups;

use App\Models\CustomerGroup;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteCustomerGroup'
        ];
    }
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(CustomerGroup $customerGroup)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Customer Group',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCustomerGroup',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['customerGroup' => $customerGroup->id]
        ]);
    }

    public function deleteCustomerGroup($data)
    {
        if ($customerGroup = CustomerGroup::find(Arr::get($data, 'data.customerGroup'))) {
            $customerGroup->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The customer group has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $customerGroups = CustomerGroup::searchCustomerGroups($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.customer-groups.index', 
            compact('customerGroups'));
    }
}
