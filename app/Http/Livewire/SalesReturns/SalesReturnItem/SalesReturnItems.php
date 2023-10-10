<?php

namespace App\Http\Livewire\SalesReturns\SalesReturnItem;

use App\Models\File;
use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class SalesReturnItems extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $salesReturnId;

    public function mount($salesReturnId)
    {
        $this->salesReturnId = $salesReturnId;
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'saveFile',
            'deleteFile',
            'deleteSalesReturnItem'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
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
            'sales_return_id' => $this->salesReturnId,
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

    public function delete(SalesReturnItem $salesReturnItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Sales Return Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSalesReturnItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['salesReturnItem' => $salesReturnItem->id]
        ]);
    }

    public function deleteSalesReturnItem($data)
    {
        if ($salesReturnItem = SalesReturnItem::find(Arr::get($data, 'data.salesReturnItem'))) {
            $salesReturnItem->sizes()->detach();
            $salesReturnItem->delete();

            $salesReturn = $salesReturnItem->salesReturn;
            $salesReturn->amount = $salesReturn->salesReturnItems->sum('amount');
            $salesReturn->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The sales return item has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $salesReturn = SalesReturn::find($this->salesReturnId);

        $salesReturnItems = $salesReturn->salesReturnItems()
            ->whereHas('item', function ($query) {
                $query->searchItems($this->search);
            })->paginate();

        $supportingFiles = File::select('id', 'name', 'url', 'data')
            ->where('file_id', $salesReturn->id)
            ->where('file_type', get_class($salesReturn))
            ->get();

        $supportingFiles->map(function ($file) {
            if (is_string($file->data)) {
                $file->data = json_decode($file->data, true);
            } elseif (!is_array($file->data)) {
                $file->data = [];
            }
            return $file;
        });

        return view('livewire.sales-returns.sales-return-item.sales-return-items', 
            compact('salesReturnItems', 'salesReturn', 'supportingFiles'));
    }
}
