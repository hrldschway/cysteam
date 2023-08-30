<?php

namespace App\Http\Livewire\Uploads;

use App\Models\Asset;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class UploadUrl extends Component
{
    use LivewireAlert;

    public $asset;
    public ?string $uploadCarePublicKey;
    public $fileId, $fileType;
    public $sourceId, $sourceClass;
    public $parentLivewireComponent, $parentListener;
    public $buttonLabel, $headerTitle;

    public function uploadFileInfo(array $fileInfo)
    {
        $this->asset->url = Arr::get($fileInfo, 'cdnUrl');
        $this->asset->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The file was successfully uploaded.',
        ]);

        $this->emitTo('assets.details', 'refresh');

        if ($this->parentLivewireComponent && $this->parentListener) {
            $this->emitTo($this->parentLivewireComponent, $this->parentListener);
        } else {
            $this->emitUp('refresh');
        }
    }

    public function mount(int $assetId, ?int $sourceId = null, ?string $sourceClass = null, ?string $parentLivewireComponent = null, ?string $parentListener = null, ?string $buttonLabel = null)
    {
        $this->asset = Asset::find($assetId);
        $this->uploadCarePublicKey = env('UPLOAD_CARE_PUBLIC_KEY');
        $this->sourceId = $sourceId;
        $this->sourceClass = $sourceClass;
        $this->parentLivewireComponent = $parentLivewireComponent;
        $this->parentListener = $parentListener;
        $this->headerTitle = 'Upload ' . Str::headline(class_basename(get_class($this->asset))) . ' File';
        $this->buttonLabel = $buttonLabel ?? 'Choose a file';
    }

    public function render()
    {
        return view('livewire.uploads.upload-url');
    }
}
