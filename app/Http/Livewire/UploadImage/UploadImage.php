<?php

namespace App\Http\Livewire\UploadImage;

use App\Models\CompanyDetail;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\File;
use App\Models\Supplier;
use App\Models\User;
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

        $this->dispatchBrowserEvent('upload-care-init');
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

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The image has been removed.',
            ]);
        }
    }

    public function getImageName()
    { 
        $image = $this->model::find($this->imageId);

        switch ($this->model) {
            case Customer::class:
                if (env('LENDING')) {
                    $imageName = $image->name;
                } else if (env('RETAIL')) {
                    $imageName = $image->name;
                } else {
                    $imageName = $image->personnel_name;
                }
                break;
            case User::class:
                $imageName = $image->name;
                break;
            case CompanyDetail::class:
                $imageName = $image->name;
                break;
            case Employee::class:
                $imageName = $image->full_name;
                break;
            case Supplier::class:
                $imageName = $image->name;
                break;
        }
        
        return $imageName;
    }

    public function render()
    {
        $image = $this->model::find($this->imageId);
        $imageName = $this->getImageName();

        return view('livewire.upload-image.upload-image', compact('image', 'imageName'));
    }
}
