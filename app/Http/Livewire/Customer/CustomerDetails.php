<?php

namespace App\Http\Livewire\Customer;

use App\Models\Comment;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CustomerDetails extends Component
{
    public $customer;

    public function mount($customerId)
    {
        $this->customer = Customer::find($customerId);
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
