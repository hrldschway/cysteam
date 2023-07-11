<?php

namespace App\Http\Livewire\SupportingFiles;

use App\Models\File;
use App\Traits\CustomWithPagination;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'searchFiles' => ['except' => '']
    ];

    public $searchFiles;
    public $fileId;
    public $fileType;
    public $payableVoucherId;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteFile',
            'saveFile'
        ];
    } 
    
    public function mount($fileId, $fileType)
    {
        $this->fileId = $fileId;
        $this->fileType = $fileType;

        $this->dispatchBrowserEvent('upload-care-init');
    }

    protected function getFiles(): Paginator
    {
        $files = File::searchFiles($this->searchFiles)->where('file_id', $this->fileId)
            ->where('file_type', $this->fileType)
                ->whereNull('source_type');
                
        return $files->paginate(10);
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

    public function edifFile($fileId)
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

    public function render()
    {
        $files = $this->getFiles();

        return view('livewire.supporting-files.index', compact('files'));
    }
}
