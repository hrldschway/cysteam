<?php

namespace App\Http\Livewire\Uploads;

use App\Models\Loan;
use App\Models\LoanFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Livewire\Component;

class UploadCare extends Component
{
    public ?string $uploadCarePublicKey;
    public $sourceId, $sourceClass;
    public $headerTitle;

    public function uploadFileInfo(array $fileInfo)
    {
        switch ($this->sourceClass) {
            case Loan::class:
                $loanFile = new LoanFile([
                    'loan_id' => $this->sourceId,
                    'filename' => Arr::get($fileInfo, 'name'),
                    'link' => Arr::get($fileInfo, 'cdnUrl')
                ]);
                $loanFile->save();
                $this->emitTo('loan-disclosures.loan-disclosure-index', 'refresh');
                break;
        }
    }

    public function mount($sourceId, $sourceClass)
    {
        $this->uploadCarePublicKey = env('UPLOAD_CARE_PUBLIC_KEY');
        $this->sourceClass = $sourceClass;
        $this->sourceId = $sourceId;
        $this->headerTitle = 'Upload ' . Str::headline(class_basename($sourceClass)) . ' File';
    }

    public function render()
    {
        return view('livewire.uploads.upload-care');
    }
}
