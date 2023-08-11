<?php

namespace App\Http\Livewire\Uploads;

use App\Models\File;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class UploadCare extends Component
{
    use LivewireAlert;

    public ?string $uploadCarePublicKey;
    public $fileId, $fileType;
    public $sourceId, $sourceClass;
    public $parentLivewireComponent, $parentListener;
    public $buttonLabel, $headerTitle;

    public function uploadFileInfo(array $fileInfo)
    {
        $file = new File([
            'user_id' => auth()->user()->id,
            'file_id' => $this->fileId,
            'file_type' => $this->fileType,
            'source_id' => $this->sourceId,
            'source_type' => $this->sourceClass,
            'name' => Arr::get($fileInfo, 'name'),
            'url' => Arr::get($fileInfo, 'cdnUrl'),
            'size' => Arr::get($fileInfo, 'size'),
            'data' => json_encode($fileInfo)
        ]);
        $file->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The file was successfully uploaded.',
        ]);

        if ($this->parentLivewireComponent && $this->parentListener) {
            $this->emitTo($this->parentLivewireComponent, $this->parentListener);
        } else {
            $this->emitUp('refresh');
        }
    }

    public function mount(int $fileId, string $fileType, ?int $sourceId = null, ?string $sourceClass = null, ?string $parentLivewireComponent = null, ?string $parentListener = null, ?string $buttonLabel = null)
    {
        $this->uploadCarePublicKey = env('UPLOAD_CARE_PUBLIC_KEY');
        $this->fileId = $fileId;
        $this->fileType = $fileType;
        $this->sourceId = $sourceId;
        $this->sourceClass = $sourceClass;
        $this->parentLivewireComponent = $parentLivewireComponent;
        $this->parentListener = $parentListener;
        $this->headerTitle = 'Upload ' . Str::headline(class_basename($fileType)) . ' File';
        $this->buttonLabel = $buttonLabel ?? 'Choose a file';
    }

    public function render()
    {
        return view('livewire.uploads.upload-care');
    }
}
