<?php

namespace App\Http\Livewire\Trucking;

use App\Models\BatchDelivery;
use App\Models\Trucking;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class TruckingBatchDeliveries extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    protected $pageName = 'batchDeliveriesPage';

    public $truckingId, $search;

    protected function getListeners()
    {
        return [
            'detachBatchDelivery'
        ];
    }

    protected function getTrucking()
    {
        return Trucking::find($this->truckingId);
    }

    protected function getBatchDeliveriesQuery()
    {
        $trucking = $this->getTrucking();
        $batchDeliveries = $trucking->batchDeliveries();
        if ($this->search) {
            $batchDeliveries = $batchDeliveries->where('name', 'LIKE', '%' . $this->search . '%');
        }
        return $batchDeliveries->orderBy('name');
    }

    protected function getPaginatedBatchDeliveries()
    {
        return $this->getBatchDeliveriesQuery()->paginate(10, ['*'], 'batchDeliveriesPage');
    }

    public function updatedSearch()
    {
        $this->resetPage('batchDeliveriesPage');
    }

    public function confirmDetachBatchDelivery(BatchDelivery $batchDelivery)
    {
        $this->alert('warning', 'Detach Batch Delivery', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Do you want to detach the batch delivery?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachBatchDelivery',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes',
            'data' => ['batchDelivery' => $batchDelivery->id]
        ]);
    }

    public function detachBatchDelivery($data)
    {
        $trucking = $this->getTrucking();
        try {
            $detachSuccessful = $trucking->batchDeliveries()->detach($data['data']['batchDelivery']);

            if ($detachSuccessful) {
                $this->alert('success', 'Successfully Detached Batch Delivery', [
                    'position' => 'center',
                    'timer' => '3000',
                    'toast' => false,
                    'text' => 'The batch delivery has been detached.',
                ]);
            } else {
                $this->alert('error', 'Cannot Detach Batch Delivery', [
                    'position' => 'center',
                    'timer' => '3000 ',
                    'toast' => false,
                    'text' => 'Unable to detach batch delivery. The batch delivery does not exist or has been already detached.',
                ]);
            }
        } catch (\Throwable $th) {
            $this->alert('error', 'Something wrong happened.', [
                'position' => 'center',
                'timer' => '',
                'toast' => false,
                'text' => 'Please contact the administrator to help you fix the issue.',
            ]);
        }
    }

    public function mount($truckingId)
    {
        $this->truckingId = $truckingId;
    }

    public function render()
    {
        $trucking = $this->getTrucking();
        $batchDeliveries = $this->getPaginatedBatchDeliveries();
        return view('livewire.trucking.trucking-batch-deliveries', compact('trucking', 'batchDeliveries'));
    }
}
