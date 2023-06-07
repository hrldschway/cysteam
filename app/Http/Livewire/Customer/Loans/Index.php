<?php

namespace App\Http\Livewire\Customer\Loans;

use App\Models\Customer;
use Livewire\Component;

class Index extends Component
{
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
            'searchUpdated' => 'updateSearch'
        ];
    }

    public function updateSearch($search)
    {
        $this->search = $search;
    }

    public function render()
    {
        $loans = $this->customer->borrower->loans()
            ->where('loan_number', 'LIKE', '%' . $this->search . '%')
                ->orderByDesc('id')->paginate();

        return view('livewire.customer.loans.index', compact('loans'));
    }
}
