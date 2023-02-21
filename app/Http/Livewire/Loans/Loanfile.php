<?php

namespace App\Http\Livewire\Loans;

use App\Models\File;
use App\Models\Loan;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Loanfile extends Component
{
    use LivewireAlert;
    use WithPagination;

    public $isModal = false;

    public $loanId;

    public $loanFileId;

    protected function getListeners()
    {
        return [
            'deleteFile',
            'refresh' => '$refresh',
            'saveFile'
        ];
    }

    protected function getLoan(): Loan
    {
        return Loan::find($this->loanId);
    }

    protected function getFiles(): Paginator
    {
        $files = File::where('file_id', $this->loanId)->where('file_type', Loan::class)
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
            'showCancelButton' => true,
            'reverseButtons' => true,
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

    public function editLoanFileName($fileId)
    {
        $this->alert('warning', 'Enter loan file name', [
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
            'loan_id' => $this->loanId,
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

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }

    public function render()
    {
        $loan = $this->getLoan();
        $files = $this->getFiles();
        return view('livewire.loans.loanfile', compact('loan', 'files'));
    }
}
