<?php

namespace App\Http\Livewire\Assets\UploadImage;

use App\Models\Asset;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    public $imageId, $model;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'removeFile'
        ];
    }

    public function mount($imageId, $model)
    {
        $this->imageId = $imageId;
        $this->model = $model;

        $this->dispatchBrowserEvent('upload-care-init');
    }

    public function remove(Asset $asset)
    {
        $this->alert('warning', 'Remove Image', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'text' => 'Are you sure you want to do this. Continue?',
            'confirmButtonText' => 'Remove',
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'removeFile',
            'onDismissed' => '',
            'data' => ['asset' => $asset->id]
        ]);
    }

    public function removeFile($data)
    {
        if ($asset = Asset::find(Arr::get($data, 'data.asset'))) {
            $asset->url = null;
            $asset->save();
            
            $this->emitTo('assets.details', 'refresh');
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
        
        return $image->name;
    }

    public function render()
    {
        $image = $this->model::find($this->imageId);
        $imageName = $this->getImageName();

        return view('livewire.assets.upload-image.index', compact('image', 'imageName'));
    }
}
