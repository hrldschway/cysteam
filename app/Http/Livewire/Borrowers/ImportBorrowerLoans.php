<?php

namespace App\Http\Livewire\Borrowers;

use App\Imports\Borrowers\BorrowerLoanImport;
use App\Jobs\Borrowers\ImportBorrowerLoansJob;
use App\Models\Loan;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use LivewireUI\Modal\ModalComponent;
use Maatwebsite\Excel\Facades\Excel;

class ImportBorrowerLoans extends ModalComponent
{
    use WithFileUploads;

    public $batchId;
    public $importFile;
    public $isImporting;
    public $importFilePath;
    public $isImportFinished;

    public function rules()
    {
        return [
            'importFile' => [
                'required',
                'mimetypes:' .
                    'application/vnd.ms-office,' .
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,' .
                    'application/vnd.ms-excel'
            ]
        ];
    }

    public function messages()
    {
        return [
            'importFile.mimetypes' => 'Please import a valid excel file.'
        ];
    }

    public function submitBorrowerLoanFile()
    {
        $this->validate();
        $this->isImporting = true;
        $this->importFilePath = $this->importFile->store('imports');
        $batch = Bus::batch([
            new ImportBorrowerLoansJob($this->importFilePath),
        ])->dispatch();
        $this->batchId = $batch->id;
    }

    public function getImportBatchProperty()
    {
        if (!$this->batchId) {
            return null;
        }
        return Bus::findBatch($this->batchId);
    }

    public function updateImportProgress()
    {
        if ($importBatch = $this->getImportBatchProperty()) {
            if ($importBatch->finished() && $hasLoans = Loan::exists()) {
                $this->isImportFinished = $importBatch->finished();
                Storage::delete($this->importFilePath);
                $this->isImporting = false;
                $this->closeModalWithEvents([
                    Index::getName() => 'refresh'
                ]);
            }
        }
    }

    public function mount()
    {
        $this->isImporting = false;
        $this->isImportFinished = false;
    }

    public function render()
    {
        return view('livewire.borrowers.import-borrower-loans');
    }
}
