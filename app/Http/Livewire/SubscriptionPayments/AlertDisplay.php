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
    public $displayRejectedAlert;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount()
    {
        $firstCookie = Cookie::get('subscriptionAlertDisplay');
        $secondCookie = Cookie::get('rejectedAlertDisplay');

        if ($firstCookie != null) {
            $this->displaySubscriptionAlert = $firstCookie;
        }
        if ($secondCookie != null) {
            $this->displayRejectedAlert = $secondCookie;
        }
    }

    public function close()
    {
        $this->displaySubscriptionAlert = 'hide';
        $expiration = 15;
        Cookie::queue('subscriptionAlertDisplay', $this->displaySubscriptionAlert, $expiration);
    }

    public function closeRejectedAlert()
    {
        $this->displayRejectedAlert = 'hide';
        $expiration = 15;
        Cookie::queue('rejectedAlertDisplay', $this->displayRejectedAlert, $expiration);
    }

    public function render()
    {
        $currentRouteName = Route::currentRouteName();

        $subscriptionPayment = SubscriptionPayment::whereMonth('due_date', Carbon::parse(now())->format('m'))
            ->whereYear('due_date', Carbon::parse(now())->format('Y'))->first();

        $isDisplaySubscriptionAlert = $this->displaySubscriptionAlert != 'hide' && 
            $currentRouteName != 'subscriptionPayments.index' && 
            $currentRouteName != 'subscriptionPayments.show' &&
            $currentRouteName != 'restricted' &&
            $subscriptionPayment->payment_status != ClientPaymentStatus::APPROVED;

        $isDisplayRejectedAlert = $this->displayRejectedAlert != 'hide' && 
            $currentRouteName != 'subscriptionPayments.index' && 
            $currentRouteName != 'subscriptionPayments.show' &&
            $currentRouteName != 'restricted' &&
            $subscriptionPayment->payment_status == ClientPaymentStatus::REJECTED;

        return view('livewire.subscription-payments.alert-display', 
            compact(
                'currentRouteName',
                'subscriptionPayment',
                'isDisplaySubscriptionAlert',
                'isDisplayRejectedAlert'
            )
        );
    }
}
