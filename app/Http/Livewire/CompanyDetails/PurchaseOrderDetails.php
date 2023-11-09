<?php

namespace App\Http\Livewire\CompanyDetails;

use App\Enums\PurchaseOrderDetailType;
use App\Models\CompanyDetail;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class PurchaseOrderDetails extends Component
{
    use LivewireAlert;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePurchaseOrderDetail'
        ];
    }

    public function delete(CompanyDetail $companyDetail)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Purchase Order ' . $companyDetail->type,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePurchaseOrderDetail',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['companyDetail' => $companyDetail->id]
        ]);
    }

    public function deletePurchaseOrderDetail($data)
    {
        if ($companyDetail = CompanyDetail::find(Arr::get($data, 'data.companyDetail'))) {
            $companyDetail->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The Purchase Order \'' . $companyDetail->type . '\' has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $purchaseOrderDetails = PurchaseOrderDetailType::getValues();

        return view('livewire.company-details.purchase-order-details', 
            compact('purchaseOrderDetails'));
    }
}
