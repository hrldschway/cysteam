<?php

namespace App\Http\Livewire\Customer;

use App\Models\Comment;
use App\Models\Customer;
use App\Models\CustomerGroup;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class CustomerDetails extends Component
{
    use LivewireAlert;

    public $customer;

    public function mount($customerId)
    {
        $this->customer = Customer::find($customerId);
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'detachPricing',
            'detachCustomerGroup'
        ];
    }

    public function detach(Customer $customer)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Detach Pricing',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachPricing',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Detach',
            'reverseButtons' => true,
            'data' => ['customer' => $customer->id]
        ]);
    }

    public function detachPricing($data)
    {
        if ($customer = Customer::find(Arr::get($data, 'data.customer'))) {
            $customer->pricing_id = null;
            $customer->save();

            $this->emitTo('customer.customer-details', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The customer pricing has been detached.',
            ]);
        }
    }

    public function detachGroup(Customer $customer)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Detach Customer Group',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachCustomerGroup',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Detach',
            'reverseButtons' => true,
            'data' => ['customer' => $customer->id]
        ]);
    }

    public function detachCustomerGroup($data)
    {
        if ($customer = Customer::find(Arr::get($data, 'data.customer'))) {
            $customer->customer_group_id = null;
            $customer->save();

            $this->emitTo('customer.customer-details', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The customer group has been detached.',
            ]);
        }
    }

    public function render()
    {
        $totalPurchaseAmount = DB::table('carts')
            ->where('customer_id', $this->customer->id)
            ->sum('total_sales');

        $commentCount = Comment::where('commentable_id', $this->customer->id)
            ->where('commentable_type', Customer::class)->count();

        return view('livewire.customer.customer-details', compact('totalPurchaseAmount', 'commentCount'));
    }
}
