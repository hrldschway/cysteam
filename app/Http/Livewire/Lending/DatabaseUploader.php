<?php

namespace App\Http\Livewire\Lending;

use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class DatabaseUploader extends Component
{
    use WithFileUploads;

    public $files = [];

    public function finishUpload($name, $tmpPath, $isMultiple)
    {
        $this->cleanupOldUploads();

        $files = collect($tmpPath)->map(function ($i) {
            return TemporaryUploadedFile::createFromLivewire($i);
        })->toArray();
        $this->emitSelf('upload:finished', $name, collect($files)->map->getFilename()->toArray());

        $files = array_merge($this->getPropertyValue($name), $files);

        foreach ($files as $file) {
            Storage::put('lending/database', $file);
        }

        $this->syncInput($name, $files);
    }


    public function render()
    {
        return view('livewire.lending.database-uploader');
    }
}
