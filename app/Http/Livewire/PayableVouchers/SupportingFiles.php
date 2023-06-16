<?php

namespace App\Http\Livewire\PayableVouchers;

use App\Models\File;
use App\Models\PayableVoucher;
use App\Traits\CustomWithPagination;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class SupportingFiles extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $isModal = false;
    public $payableVoucherId;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteFile',
            'saveFile'
        ];
    }

    protected function getPayableVoucher(): PayableVoucher
    {
        return PayableVoucher::find($this->payableVoucherId);
    }

    protected function getFiles(): Paginator
    {
        $files = File::searchFiles($this->search)->where('file_id', $this->payableVoucherId)
            ->where('file_type', PayableVoucher::class)
                ->whereNull('source_type');
                
        return $files->paginate(10);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDeleteFile(File $file)
    {
        $this->alert('warning', 'Delete File', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'This cannot be undone. Continue?',
            'confirmButtonText' => 'Delete',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteFile',
            'reverseButtons' => true,
            'showCancelButton' => true,
            'onDismissed' => '',
            'data' => ['fileId' => $file->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($file = File::find(Arr::get($data, 'data.fileId'))) {
            $file->delete();
        }

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The file has been deleted.',
        ]);
    }

    public function editPayableVoucherFileName($fileId)
    {
        $this->alert('warning', 'Enter payable voucher file name', [
            'showConfirmButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Submit',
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
            'payable_voucher_id' => $this->payableVoucherId,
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

    public function mount($payableVoucherId)
    {
        $this->payableVoucherId = $payableVoucherId;
    }

    public function render()
    {
        $payableVoucher = $this->getPayableVoucher();
        $files = $this->getFiles();

        return view('livewire.payable-vouchers.supporting-files', 
            compact('payableVoucher', 'files'));
    }
}
