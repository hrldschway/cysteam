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
    public $displaySuccessAlert;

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
        $thirdCookie = Cookie::get('successAlertDisplay');

        if ($firstCookie != null) {
            $this->displaySubscriptionAlert = $firstCookie;
        }
        if ($secondCookie != null) {
            $this->displayRejectedAlert = $secondCookie;
        }
        if ($thirdCookie != null) {
            $this->displaySuccessAlert = $thirdCookie;
        }
    }

    public function close()
    {
        $this->displaySubscriptionAlert = 'hide';
        $expiration = .30;
        Cookie::queue('subscriptionAlertDisplay', $this->displaySubscriptionAlert, $expiration);
    }

    public function closeRejectedAlert()
    {
        $this->displayRejectedAlert = 'hide';
        $expiration = .30;
        Cookie::queue('rejectedAlertDisplay', $this->displayRejectedAlert, $expiration);
    }

    public function closeSuccessPaymentAlert()
    {
        $this->displaySuccessAlert = false;
        $expiration = 60 * 24 * 100;
        Cookie::queue('successAlertDisplay', $this->displayRejectedAlert, $expiration);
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

        $isDisplaySuccessAlert = $this->displaySuccessAlert && 
            $currentRouteName != 'subscriptionPayments.index' && 
            $currentRouteName != 'subscriptionPayments.show' &&
            $currentRouteName != 'restricted' &&
            $subscriptionPayment->payment_status == ClientPaymentStatus::APPROVED;

        return view('livewire.subscription-payments.alert-display', 
            compact(
                'currentRouteName',
                'subscriptionPayment',
                'isDisplaySubscriptionAlert',
                'isDisplayRejectedAlert',
                'isDisplaySuccessAlert'
            )
        );
    }
}
