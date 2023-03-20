<?php

namespace App\Http\Livewire\Borrowers;

use App\Jobs\Borrowers\ImportLoanAmortizationsJob;
use App\Models\AmortizationSchedule;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use LivewireUI\Modal\ModalComponent;

class ImportLoanAmortizations extends ModalComponent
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

    public function submitLoanAmortizationFile()
    {
        $this->validate();
        $this->isImporting = true;
        $this->importFilePath = $this->importFile->store('imports');
        $batch = Bus::batch([
            new ImportLoanAmortizationsJob($this->importFilePath, auth()->user()->id),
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
            if ($importBatch->finished() && $hasAmortizationSchedules = AmortizationSchedule::exists()) {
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
        return view('livewire.borrowers.import-loan-amortizations');
    }
}
