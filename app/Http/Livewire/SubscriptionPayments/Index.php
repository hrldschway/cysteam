<?php

namespace App\Http\Livewire\SubscriptionPayments;

use App\Models\SubscriptionPayment;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $subscriptionPayments = SubscriptionPayment::latest()->paginate();

        return view('livewire.subscription-payments.index', 
            compact('subscriptionPayments'));
    }
}
