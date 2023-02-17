<?php

namespace App\Http\Livewire\UploadImage;

use App\Models\File;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class UploadImage extends Component
{
    use LivewireAlert;

    public $imageId, $model;

    protected function getListeners()
    {
        return [
            'deleteFile',
            'refresh' => '$refresh'
        ];
    }

    protected function getFiles(): Paginator
    {
        $file = File::where('file_id', $this->imageId)->where('file_type', $this->model)
            ->whereNull('source_type')->first();
        return $file;
    }

    public function mount($imageId, $model)
    {
        $this->imageId = $imageId;
        $this->model = $model;
    }

    public function confirmDeleteFile(File $file)
    {
        $this->alert('warning', 'Remove Image', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Are you sure you want to do this. Continue?',
            'confirmButtonText' => 'Remove',
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'deleteFile',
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
            'text' => 'The image has been removed.',
        ]);
    }

    public function getImageName()
    { 
        $image = $this->model::find($this->imageId);
        
        return $image->name;
    }

    public function render()
    {
        $image = $this->model::find($this->imageId);
        $imageName = $this->getImageName();

        return view('livewire.upload-image.upload-image', compact('image', 'imageName'));
    }
}
