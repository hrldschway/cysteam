<?php

namespace App\Http\Livewire\Customer\Discounts;

use App\Models\Customer;
use App\Models\CustomerDiscount;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $customer;

    public function mount($customerId, $search)
    {
        $this->customer = Customer::find($customerId);
        $this->search = $search;
    }

    protected function getListeners()
    {
        return  [
            'refresh' => '$refresh',
            'searchUpdated' => 'updateSearch',
            'deleteCustomerDiscount'
        ];
    }

    public function updateSearch($search)
    {
        $this->search = $search;
    }

    public function delete(CustomerDiscount $customerDiscount)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Customer Discount',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCustomerDiscount',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['customerDiscount' => $customerDiscount->id]
        ]);
    }

    public function deleteCustomerDiscount($data)
    {
        if ($customerDiscount = CustomerDiscount::find(Arr::get($data, 'data.customerDiscount'))) {
            $customerDiscount->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The customer discount has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $customerDiscounts = $this->customer->customerDiscounts($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.customer.discounts.index', compact('customerDiscounts'));
    }
}
