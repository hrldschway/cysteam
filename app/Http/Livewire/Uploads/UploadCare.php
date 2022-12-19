<?php

namespace App\Http\Livewire\Uploads;

use App\Models\File;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Livewire\Component;

class UploadCare extends Component
{
    public ?string $uploadCarePublicKey;
    public $sourceId, $sourceClass;
    public $parentLivewireComponent, $parentListener;
    public $headerTitle;

    public function uploadFileInfo(array $fileInfo)
    {
        $file = new File([
            'user_id' => auth()->user()->id,
            'file_id' => $this->sourceId,
            'file_type' => $this->sourceClass,
            'name' => Arr::get($fileInfo, 'name'),
            'url' => Arr::get($fileInfo, 'cdnUrl'),
            'size' => Arr::get($fileInfo, 'size'),
            'data' => json_encode($fileInfo)
        ]);
        $file->save();

        if ($this->parentLivewireComponent && $this->parentListener) {
            $this->emitTo($this->parentLivewireComponent, $this->parentListener);
        } else {
            $this->emitUp('refresh');
        }
    }

    public function mount(int $sourceId, string $sourceClass, ?string $parentLivewireComponent, ?string $parentListener)
    {
        $this->uploadCarePublicKey = env('UPLOAD_CARE_PUBLIC_KEY');
        $this->sourceClass = $sourceClass;
        $this->sourceId = $sourceId;
        $this->parentLivewireComponent = $parentLivewireComponent;
        $this->parentListener = $parentListener;
        $this->headerTitle = 'Upload ' . Str::headline(class_basename($sourceClass)) . ' File';
    }

    public function render()
    {
        return view('livewire.uploads.upload-care');
    }
}
