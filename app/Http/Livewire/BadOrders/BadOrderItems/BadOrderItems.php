<?php

namespace App\Http\Livewire\BadOrders\BadOrderItems;

use App\Models\BadOrder;
use App\Models\BadOrderItem;
use App\Models\File;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class BadOrderItems extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $badOrderId;
    
    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'saveFile',
            'deleteFile',
            'deleteBadOrderItem'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount($badOrderId)
    {
        $this->badOrderId = $badOrderId;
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
            'bad_order_id' => $this->badOrderId,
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

    public function confirmDelete(File $file)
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

    public function delete(BadOrderItem $badOrderItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Bad Order Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteBadOrderItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['badOrderItem' => $badOrderItem->id]
        ]);
    }

    public function deleteBadOrderItem($data)
    {
        if ($badOrderItem = BadOrderItem::find(Arr::get($data, 'data.badOrderItem'))) {
            $badOrderItem->sizes()->detach();
            $badOrderItem->delete();

            $badOrder = $badOrderItem->badOrder;
            $badOrder->amount = $badOrder->badOrderItems->sum('amount');
            $badOrder->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The bad order item has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $badOrder = BadOrder::find($this->badOrderId);

        $badOrderItems = $badOrder->badOrderItems()
                            ->whereHas('item', function ($query) {
                                $query->searchItems($this->search);
                            })->orderByDesc('id')->paginate();
        $totalBadOrderItems = $badOrder->badOrderItems()->count();

        $supportingFiles = File::select('id', 'name', 'url', 'data')
            ->where('file_id', $badOrder->id)
            ->where('file_type', get_class($badOrder))
            ->get();

        $supportingFiles->map(function ($file) {
            if (is_string($file->data)) {
                $file->data = json_decode($file->data, true);
            } elseif (!is_array($file->data)) {
                $file->data = [];
            }
            return $file;
        });

        return view('livewire.bad-orders.bad-order-items.bad-order-items', 
            compact('badOrder', 'badOrderItems', 'totalBadOrderItems', 'supportingFiles'));
    }
}
