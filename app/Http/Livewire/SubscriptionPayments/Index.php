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

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function render()
    {
        $subscriptionPayments = SubscriptionPayment::orderByDesc('due_date')->paginate();

        return view('livewire.subscription-payments.index', 
            compact('subscriptionPayments'));
    }
}
