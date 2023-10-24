<?php

namespace App\Http\Livewire\ServiceCharge;

use App\Models\ServiceCharge;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteServiceCharge'
        ];
    }

    public function updateSearch()
    {
        $this->resetPage();
    }


    public function updateDefaultServiceCharge($serviceChargeId)
    {
        if ($lastDefaultServiceCharge = ServiceCharge::where('is_default', true)->first()) {
            $lastDefaultServiceCharge->is_default = false;
            $lastDefaultServiceCharge->save();
        }

        $serviceCharge = ServiceCharge::find($serviceChargeId);
        $serviceCharge->is_default = true;
        $serviceCharge->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The \'' . $serviceCharge->name . '\' is set to default service charge.',
        ]);
    }

    public function delete(ServiceCharge $serviceCharge)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Service Charge',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteServiceCharge',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['serviceCharge' => $serviceCharge->id]
        ]);
    }

    public function deleteServiceCharge($data)
    {
        if ($serviceCharge = ServiceCharge::find(Arr::get($data, 'data.serviceCharge'))) {
            $serviceCharge->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The service charge has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $serviceCharges = ServiceCharge::searchServiceCharges($this->search)
            ->orderBy('name')->paginate();

        return view('livewire.service-charge.index', 
            compact('serviceCharges'));
    }
}
