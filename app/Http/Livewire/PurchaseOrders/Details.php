<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Models\File;
use App\Models\PurchaseOrder;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Details extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $purchaseOrder;
    public $updatedTotalGrossSales;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'saveFile',
            'deleteFile',
            'recalculateTotalGrossSales'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount($purchaseOrderId)
    {
        $this->purchaseOrder = PurchaseOrder::find($purchaseOrderId);
        $this->getTheUpdatedTotalGrossSales();
    }

    public function calculateVolume()
    {
        $totalVolume = 0;

        foreach ($this->purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
            $length = $purchaseOrderItem->item->length;
            $width = $purchaseOrderItem->item->width;
            $height = $purchaseOrderItem->item->height; 

            $total = 0;

            foreach ($purchaseOrderItem->sizes as $size) {
                $total += $size->quantity * $size->pivot->total;
            }
        
            $itemVolume = $length * $width * $height * $total;
            $totalVolume += $itemVolume;
        }

        $this->purchaseOrder->volume = $totalVolume;
        $this->purchaseOrder->save();

        $this->emitTo('purchase-order.details', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The volume was successfully calculated.',
        ]);
    }

    public function calculateWeight()
    {
        $totalWeight = 0;

        foreach ($this->purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
            $weight = $purchaseOrderItem->item->weight;
            $total = 0;

            foreach ($purchaseOrderItem->sizes as $size) {
                $total += $size->quantity * $size->pivot->total;
            }

            $totalWeight += $weight * $total;
        }

        $this->purchaseOrder->weight = $totalWeight;
        $this->purchaseOrder->save();

        $this->emitTo('purchase-order.details', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The weight was successfully calculated.',
        ]);
    }

    public function edit($fileId)
    {
        $this->alert('warning', 'Update File Name', [
            'showConfirmButton' => true,
            'position' => 'center',
            'toast' => false,
            'showCancelButton' => true,
            'reverseButtons' => true,
            'confirmButtonText' => 'Save',
            'onConfirmed' => 'saveFile',
            'input' => 'text',
            'inputLabel' => 'Amount',
            'inputValue' => object_get(File::find($fileId), 'name'),
            'allowOutsideClick' => false,
            'timer' => null,
            'data' => ['fileId' => $fileId],
        ]);
    }

    public function saveFile($data)
    {
        $file = File::firstOrNew([
            'id' => Arr::get($data, 'data.fileId')
        ]);

        $messageStatus = 'File has been created.';
        if ($file->id) {
            $messageStatus = 'File has been updated.';
        }

        $file->fill([
            'purchase_order_id' => $this->purchaseOrder->id,
            'name' => Arr::get($data, 'value')
        ]);
        
        $file->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $messageStatus,
        ]);
    }

    public function delete(File $file)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete File',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteFile',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['file' => $file->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($file = File::find(Arr::get($data, 'data.file'))) {
            $file->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The file has been deleted.',
            ]);
        }
    }

    public function recalculate(PurchaseOrder $purchaseOrder)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Recalculate Total Gross Sales',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'recalculateTotalGrossSales',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Recalculate',
            'reverseButtons' => true,
            'data' => ['purchaseOrder' => $purchaseOrder->id]
        ]);
    }

    public function recalculateTotalGrossSales($data)
    {
        if ($purchaseOrder = PurchaseOrder::find(Arr::get($data, 'data.purchaseOrder'))) {
            foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
                $purchaseOrderItem->selling_price = $purchaseOrderItem->item->price_with_tax;
                $purchaseOrderItem->save();
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The total gross sales was successfully recalculated.',
            ]);

            return redirect()->route('purchaseOrders.show', $purchaseOrder->id);
        }
    }

    public function render()
    {
        $purchaseOrderItems = $this->purchaseOrder->purchaseOrderItems($this->search)
            ->orderBy('id')->paginate();

        $supportingFiles = File::select('id', 'name', 'url', 'data')
            ->where('file_id', $this->purchaseOrder->id)
            ->where('file_type', get_class($this->purchaseOrder))
            ->get();

        $supportingFiles->map(function ($file) {
            if (is_string($file->data)) {
                $file->data = json_decode($file->data, true);
            } elseif (!is_array($file->data)) {
                $file->data = [];
            }
            return $file;
        });

        return view('livewire.purchase-orders.details', 
            compact('purchaseOrderItems', 'supportingFiles'));
    }
}
