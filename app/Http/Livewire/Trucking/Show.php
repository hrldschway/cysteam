<?php

namespace App\Http\Livewire\Trucking;

use App\Models\Trucking;
use App\Traits\AttachTrait;
use Livewire\Component;
use Livewire\WithPagination;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class Show extends Component
{
    use LivewireAlert, WithPagination, AttachTrait, GeneralInventorable;

    protected $paginationTheme = 'bootstrap';

    public $truckingId;

    public $search;

    public $isTruckingItemFinalized = false;

    public $truckingItemErrorMessages = [];

    public $statusMessage = '';

    public $closed = 0;

    public $truckingCartSales = 0;

    protected function getListeners()
    {
        return [
            'deleteTrucking',
            'generateEndingInventory',
            'finalizeTruckingItems',
            'lockTrucking',
            'unlockTrucking'
        ];
    }

    protected function getTrucking()
    {
        return Trucking::find($this->truckingId);
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function confirmGenerateEndingInventory()
    {
        $this->alert('info', 'Generate Ending Inventory', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Do you want to generate ending inventory?',
            'showConfirmButton' => true,
            'onConfirmed' => 'generateEndingInventory',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes',
        ]);
    }

    public function generateEndingInventory()
    {
        $trucking = $this->getTrucking();
        $trucking->generated_ending = true;
        $trucking->save();

        return redirect()->route('truckings.endingInventory', $trucking->id);
    }

    public function confirmFinalizeTruckingItems()
    {
        $this->alert('info', 'Are you sure?', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'You cannot add an additional trucking item after finalizing.',
            'showConfirmButton' => true,
            'onConfirmed' => 'finalizeTruckingItems',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Finalize',
        ]);
    }

    public function confirmDeleteTrucking()
    {
        $this->alert('warning', 'Are you sure?', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Please be sure that there are no trucking item/s remaining!',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteTrucking',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
        ]);
    }

    public function confirmLockTrucking()
    {
        $this->alert('info', 'Lock Trucking?', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'When the trucking is locked, it will not show on the list of available trucking/s that can be attached to bookings.',
            'showConfirmButton' => true,
            'onConfirmed' => 'lockTrucking',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Lock',
        ]);
    }

    public function confirmUnlockTrucking()
    {
        $this->alert('info', 'Unlock Trucking?', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'When the trucking is unlocked, it will show on the available trucking/s that can be attached to bookings.',
            'showConfirmButton' => true,
            'onConfirmed' => 'unlockTrucking',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Unlock',
        ]);
    }

    public function lockTrucking()
    {
        $trucking = $this->getTrucking();
        if ($trucking) {
            $trucking->is_locked = true;
            $trucking->save();

            $this->alert('success', 'Trucking Locked', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The trucking is now locked.',
            ]);

            $this->dispatchBrowserEvent('add-tooltip');
        } else {
            $this->alert('error', 'Cannot Lock Trucking', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Cannot lock trucking. The trucking does not exist or has been already deleted.',
            ]);
        }
    }

    public function unlockTrucking()
    {
        $trucking = $this->getTrucking();
        if ($trucking) {
            $trucking->is_locked = false;
            $trucking->save();

            $this->alert('success', 'Trucking Unlocked', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The trucking is now unlocked.',
            ]);

            $this->dispatchBrowserEvent('add-tooltip');
        } else {
            $this->alert('error', 'Cannot Unlock Trucking', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Cannot unlock trucking. The trucking does not exist or has been already deleted.',
            ]);
        }
    }

    public function deleteTrucking()
    {
        $trucking = $this->getTrucking();
        if ($trucking) {
            $trucking->delete();
            return redirect()->route('truckings.index');
        } else {
            $this->alert('error', 'Cannot Delete Trucking', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Cannot delete trucking. The trucking does not exist or has been already deleted.',
            ]);
        }
    }

    public function finalizeTruckingItems()
    {
        $trucking = Trucking::find($this->truckingId);
        if ($trucking) {
            $trucking->is_closed = 1;
            $trucking->save();

            $this->emitTo('trucking.trucking-items', 'refreshTruckingItems');

            $this->alert('success', 'Successfully finalized', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The trucking items has been finalized.',
            ]);
        } else {
            $this->alert('error', 'Cannot Finalized Trucking Items', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Cannot finalize truckings item because trucking is not valid or does not exist.',
            ]);
        }
    }

    public function mount($truckingId)
    {
        $this->truckingId = $truckingId;
    }

    public function calculateVolume()
    {
        $trucking = Trucking::find($this->truckingId);
        $totalVolume = 0;

        foreach ($trucking->truckingItems as $truckingItem) {
            $totalVolume += round($truckingItem->sizes()->sum(DB::raw('length * width * height * total')), 3);
        }

        $trucking->volume = $totalVolume;
        $trucking->save();
    }

    public function calculateWeight()
    {
        $trucking = Trucking::find($this->truckingId);
        $totalWeight = 0;

        foreach ($trucking->truckingItems as $truckingItem) {
            $totalWeight += round($truckingItem->sizes()->sum(DB::raw('weight * total')));
        }

        $trucking->weight = $totalWeight;
        $trucking->save();
    }

    public function render()
    {
        $trucking = $this->getTrucking();

        $this->closed = $trucking->truckingItems()->where('is_ended', true)->count();

        $truckingItems = $trucking->truckingItems()->select('item_id', 'actual_quantity')->get();

        foreach ($truckingItems as $truckingItem) {
            $this->truckingCartSales += $truckingItem->actual_quantity *
                object_get($truckingItem->item()->select('price')->first(), 'price_with_tax', 0);
        }

        $grossAmount = $trucking->carts()->selectRaw('SUM(gross_amount) as gross_amount')->sum('gross_amount');
        $totalSales = $trucking->carts()->selectRaw('SUM(total_sales) as total_sales')->sum('total_sales');
        $costOfSales = $trucking->carts()->selectRaw('SUM(cost_of_sales) as cost_of_sales')->sum('cost_of_sales');
        $grossProfit = $totalSales - $costOfSales; //$cart->sum('gross_profit');
        $vatableSales = $trucking->carts()->selectRaw('SUM(vatable_sales) as vatable_sales')->sum('vatable_sales');
        $discount = $trucking->carts()->selectRaw('SUM(discount) as discount')->sum('discount')
            + $trucking->carts()->selectRaw('SUM(total_item_discount) as total_item_discount')->sum('total_item_discount');
        $vatAmount = $trucking->carts()->selectRaw('SUM(vat_amount) as vat_amount')->sum('vat_amount');

        $paymentTypes = DB::table('carts')
            ->select(DB::raw('SUM(total_sales) as total_sales, payment_type'))
            ->where('state', '=', 'Completed')
            ->where('carts.trucking_id', $trucking->id)
            ->groupBy('payment_type')
            ->get();

        return view('livewire.trucking.show', compact(
            'trucking',
            'grossAmount',
            'totalSales',
            'costOfSales',
            'grossProfit',
            'vatableSales',
            'discount',
            'vatAmount',
            'paymentTypes'
        ));
    }
}
