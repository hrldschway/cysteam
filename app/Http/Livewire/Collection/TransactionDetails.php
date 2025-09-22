<?php

namespace App\Http\Livewire\Collection;

use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\File;
use App\Models\Payment;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class TransactionDetails extends Component
{
    use LivewireAlert;

    public $collection;
    public $collectionTransaction;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'saveFile',
            'deleteFile'
        ];
    }

    public function mount($collectionId, $collectionTransactionId)
    {
        $this->collection = Collection::with('customer')->find($collectionId);
        $this->collectionTransaction = CollectionTransaction::with([
            'collection.customer',
            'source', // Load the polymorphic source relationship
            'cancelTransaction.user',
            'borrower',
            'loan'
        ])->find($collectionTransactionId);

        // Load additional source-specific relationships
        if ($this->collectionTransaction && $this->collectionTransaction->source) {
            $sourceType = class_basename($this->collectionTransaction->source_type);
            
            // Load specific relationships based on source type
            switch($sourceType) {
                case 'Cart':
                    $this->collectionTransaction->load('source.salesman', 'source.driver', 'source.customer');
                    break;
                case 'Payment':
                    $this->collectionTransaction->load('source.collectionTransaction', 'source.customer', 'source.user');
                    break;
                case 'Debt':
                    $this->collectionTransaction->load('source.debtItems', 'source.customer');
                    break;
                case 'AdjustmentRequest':
                    $this->collectionTransaction->load('source.adjustment', 'source.adjustmentRequestItems');
                    break;
                case 'AmortizationSchedule':
                    $this->collectionTransaction->load('source.loan', 'source.loan.borrower');
                    break;
                case 'CancelTransaction':
                    $this->collectionTransaction->load('source.user');
                    break;
            }
        }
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
            'collection_transaction_id' => $this->collectionTransaction->id,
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

    public function render()
    {
        $supportingFiles = File::select('id', 'name', 'url', 'data')
        ->where('file_id', $this->collectionTransaction->id)
        ->where('file_type', get_class($this->collectionTransaction))
        ->get();

        $supportingFiles->map(function ($file) {
            if (is_string($file->data)) {
                $file->data = json_decode($file->data, true);
            } elseif (!is_array($file->data)) {
                $file->data = [];
            }
            return $file;
        });

        $payments = Payment::with('user')
            ->where('collection_transaction_id', $this->collectionTransaction->id)
            ->orderByDesc('id')->paginate();

        return view('livewire.collection.transaction-details', 
            compact('supportingFiles', 'payments'));
    }
}
