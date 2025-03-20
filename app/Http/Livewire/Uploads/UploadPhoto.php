<?php

namespace App\Http\Livewire\Uploads;

use App\Models\File;
use App\Models\Post;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class UploadPhoto extends Component
{
    use LivewireAlert;

    public $model;
    public ?string $uploadCarePublicKey;
    public $fileId, $fileType;
    public $sourceId, $sourceClass;
    public $parentLivewireComponent, $parentListener;
    public $buttonLabel, $headerTitle;

    public function uploadFileInfo(array $fileInfo)
    {
        $file = new File([
            'user_id' => auth()->user()->id,
            'file_id' => $this->model->id,
            'file_type' => get_class($this->model),
            'source_id' => $this->sourceId,
            'source_type' => $this->sourceClass,
            'name' => Arr::get($fileInfo, 'name'),
            'url' => Arr::get($fileInfo, 'cdnUrl'),
            'size' => Arr::get($fileInfo, 'size'),
            'data' => json_encode($fileInfo)
        ]);
        $file->save();

        switch (get_class($this->model)) {
            case Post::class:
                $this->model->media = Arr::get($fileInfo, 'cdnUrl');
                break;
        }

        $this->model->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The photo was successfully uploaded.',
        ]);

        $this->emitTo($this->parentLivewireComponent, $this->parentListener);
    }

    public function mount($model, ?string $parentLivewireComponent = null, ?string $parentListener = null, ?string $buttonLabel = null)
    {
        $this->model = $model;
        $this->uploadCarePublicKey = '18b8d444f95fef80f3c9';
        $this->sourceId = $model->id;
        $this->sourceClass = get_class($model);
        $this->parentLivewireComponent = $parentLivewireComponent;
        $this->parentListener = $parentListener;
        $this->headerTitle = 'Upload ' . Str::headline(class_basename(get_class($this->model))) . ' File';
        $this->buttonLabel = $buttonLabel ?? 'Choose a file';
    }

    public function render()
    {
        return view('livewire.uploads.upload-photo');
    }
}
