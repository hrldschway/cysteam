<?php

namespace App\Http\Livewire\CompanyDetails;

use App\Enums\CompanyDetailType;
use App\Models\CompanyDetail;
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
            'deleteCompanyDetail'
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

    public function render()
    {
        $companyDetailTypes = CompanyDetailType::getValues();

        return view('livewire.company-details.index', 
            compact('companyDetailTypes'));
    }
}
