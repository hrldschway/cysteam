<?php

namespace App\Http\Livewire\CompanyDetails;

use App\Enums\ClientPaymentStatus;
use App\Enums\CompanyDetailType;
use App\Models\CompanyDetail;
use App\Models\SubscriptionPayment;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cookie;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteCompanyDetail',
            'deactivateSubscription',
            'activateSubscription',
            'onMaintenance',
            'offMaintenance'
        ];
    }

    public function delete(CompanyDetail $companyDetail)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Company ' . $companyDetail->type,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCompanyDetail',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['companyDetail' => $companyDetail->id]
        ]);
    }

    public function deleteCompanyDetail($data)
    {
        if ($companyDetail = CompanyDetail::find(Arr::get($data, 'data.companyDetail'))) {

            if ($companyDetail->type == CompanyDetailType::ALERT_MESSAGE) {
                Cookie::queue(Cookie::forget('alertDisplay'));
                redirect()->route('companyDetails.index');
            }

            $companyDetail->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The Company \'' . $companyDetail->type . '\' has been deleted.',
            ]);
        }
    }

    public function on(CompanyDetail $companyDetail)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Turn On Maintenance',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'onMaintenance',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Confirm',
            'cancelButtonText' => 'Close',
            'reverseButtons' => true,
            'data' => ['companyDetail' => $companyDetail->id]
        ]);
    }

    public function onMaintenance($data)
    {
        if ($companyDetail = CompanyDetail::find(Arr::get($data, 'data.companyDetail'))) {
            $companyDetail->content = 'On';
            $companyDetail->save();
        } else {
            $companyDetail = new CompanyDetail();
            $companyDetail->type = CompanyDetailType::MAINTENANCE;
            $companyDetail->content = 'On';
            $companyDetail->save();
        }

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The CYSTEAM maintenance was successfully turned on.',
        ]);
    }

    public function off(CompanyDetail $companyDetail)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Turn Off Maintenance',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'offMaintenance',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Confirm',
            'cancelButtonText' => 'Close',
            'reverseButtons' => true,
            'data' => ['companyDetail' => $companyDetail->id]
        ]);
    }

    public function offMaintenance($data)
    {
        if ($companyDetail = CompanyDetail::find(Arr::get($data, 'data.companyDetail'))) {
            $companyDetail->content = 'Off';
            $companyDetail->save();
        } else {
            $companyDetail = new CompanyDetail();
            $companyDetail->type = CompanyDetailType::MAINTENANCE;
            $companyDetail->content = 'Off';
            $companyDetail->save();
        }

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The CYSTEAM maintenance was successfully turned off.',
        ]);
    }

    public function deactivate(CompanyDetail $companyDetail)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Deactivate Subscription',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deactivateSubscription',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Confirm',
            'cancelButtonText' => 'Close',
            'reverseButtons' => true,
            'data' => ['companyDetail' => $companyDetail->id]
        ]);
    }

    public function deactivateSubscription($data)
    {
        if ($companyDetail = CompanyDetail::find(Arr::get($data, 'data.companyDetail'))) {
            $companyDetail->content = 'Deactivated';
            $companyDetail->save();
        } else {
            $companyDetail = new CompanyDetail();
            $companyDetail->type = CompanyDetailType::SUBSCRIPTION;
            $companyDetail->content = 'Deactivated';
            $companyDetail->save();
        }

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The company subscription was successfully deactivated.',
        ]);
    }

    public function activate(CompanyDetail $companyDetail)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Activate Subscription',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'activateSubscription',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Confirm',
            'cancelButtonText' => 'Close',
            'reverseButtons' => true,
            'data' => ['companyDetail' => $companyDetail->id]
        ]);
    }

    public function activateSubscription($data)
    {
        if ($companyDetail = CompanyDetail::find(Arr::get($data, 'data.companyDetail'))) {
            $companyDetail->content = 'Activated';
            $companyDetail->save();
        }

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The company subscription was successfully activated.',
        ]);
    }

    public function render()
    {
        $companyDetailTypes = CompanyDetailType::getValues();

        $subscriptionPayment = SubscriptionPayment::whereMonth('due_date', Carbon::now()->month)
            ->whereYear('due_date', Carbon::now()->year)
            ->first();

        $isDisplay = $subscriptionPayment && 
            $subscriptionPayment->payment_status != ClientPaymentStatus::APPROVED;

        return view('livewire.company-details.index', 
            compact(
                'companyDetailTypes',
                'subscriptionPayment',
                'isDisplay'
            )
        );
    }
}
