<?php

namespace App\Http\Livewire\SubscriptionPayments;

use App\Enums\ClientPaymentStatus;
use App\Models\SubscriptionPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Livewire\Component;

class AlertDisplay extends Component
{
    public $displaySubscriptionAlert;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount()
    {
        $cookieValue = Cookie::get('subscriptionAlertDisplay');
        if ($cookieValue != null) {
            $this->displaySubscriptionAlert = $cookieValue;
        }
    }

    public function close()
    {
        $this->displaySubscriptionAlert = 'hide';
        $expiration = 15;
        Cookie::queue('subscriptionAlertDisplay', $this->displaySubscriptionAlert, $expiration);
    }

    public function render()
    {
        $currentRouteName = Route::currentRouteName();

        $subscriptionPayment = SubscriptionPayment::whereMonth('due_date', Carbon::parse(now())->format('m'))
            ->whereYear('due_date', Carbon::parse(now())->format('Y'))->first();

        if ($subscriptionPayment) {
            $isVisible = $this->displaySubscriptionAlert != 'hide' && 
                $currentRouteName != 'subscriptionPayments.index' && 
                $currentRouteName != 'subscriptionPayments.show' &&
                $subscriptionPayment->payment_status != ClientPaymentStatus::APPROVED;
    
            $isHidden = $this->displaySubscriptionAlert != 'hide' && 
                $currentRouteName != 'subscriptionPayments.index' && 
                $currentRouteName != 'subscriptionPayments.show' &&
                $subscriptionPayment->payment_status == ClientPaymentStatus::REJECTED;
        } else {
            $isVisible = false;
            $isHidden = false;
        }

        return view('livewire.subscription-payments.alert-display', 
            compact(
                'currentRouteName',
                'subscriptionPayment',
                'isVisible',
                'isHidden'
            )
        );
    }
}
