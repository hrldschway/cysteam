<?php

namespace App\Http\Livewire\SubscriptionPayments;

use App\Enums\ClientPaymentStatus;
use App\Enums\CompanyDetailType;
use App\Models\CompanyDetail;
use App\Models\SubscriptionPayment;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cookie;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Details extends Component
{
    use LivewireAlert;

    public $subscriptionPayment;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'approveSubscriptionPayment',
            'rejectSubscriptionPayment'
        ];
    }

    public function mount($subscriptionPaymentId)
    {
        $this->subscriptionPayment = SubscriptionPayment::find($subscriptionPaymentId);
    }

    public function approve(SubscriptionPayment $subscriptionPayment)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Approve Subscription Payment',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'approveSubscriptionPayment',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Yes',
            'data' => ['subscriptionPayment' => $subscriptionPayment->id]
        ]);
    }

    public function approveSubscriptionPayment($data)
    {
        if ($subscriptionPayment = SubscriptionPayment::find(Arr::get($data, 'data.subscriptionPayment'))) {
            $subscriptionPayment->payment_status = ClientPaymentStatus::APPROVED;
            $subscriptionPayment->save();

            $companyDetail = CompanyDetail::where('type', CompanyDetailType::SUBSCRIPTION)->first();
            $companyDetail->content = 'Activated';
            $companyDetail->save();

            Cookie::queue('successAlertDisplay', true, 60 * 24);

            $this->emitSelf('refresh');

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The subscriptiion payment was successfully approved.',
            ]);
        }
    }

    public function reject(SubscriptionPayment $subscriptionPayment)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Reject Subscription Payment',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'rejectSubscriptionPayment',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Yes',
            'data' => ['subscriptionPayment' => $subscriptionPayment->id]
        ]);
    }

    public function rejectSubscriptionPayment($data)
    {
        if ($subscriptionPayment = SubscriptionPayment::find(Arr::get($data, 'data.subscriptionPayment'))) {
            $subscriptionPayment->payment_status = ClientPaymentStatus::REJECTED;
            $subscriptionPayment->save();

            $this->emitSelf('refresh');

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The subscriptiion payment was successfully rejected.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.subscription-payments.details');
    }
}
