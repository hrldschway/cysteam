<?php

namespace App\Http\Livewire\Assets\Categories;

use App\Models\AssetCategory;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $assetCategory;

    protected function rules()
    {
        return [
            'assetCategory.name' => ['bail', 'required'],
            'assetCategory.description' => ['bail', 'nullable']
        ];
    }

    public function mount($assetCategoryId = null)
    {
        $this->assetCategory = AssetCategory::findOrNew($assetCategoryId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->assetCategory->id ?
        'The asset category was successfully updated.' :
        'The asset category was successfully created.';

        $this->assetCategory->save();

        $this->closeModal();
        $this->emitTo('assets.categories.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.assets.categories.form');
    }
}
