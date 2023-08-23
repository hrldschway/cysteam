<?php

namespace App\Http\Livewire\Category;

use App\Models\Category;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $category;

    protected function rules()
    {
        return [
            'category.name' => ['bail', 'required']
        ];
    }

    public function mount($categoryId = null)
    {
        $this->category = Category::findOrNew($categoryId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->category->id ?
        'The category was successfully updated.' :
        'The category was successfully created.';

        $this->category->save();

        $this->closeModal();
        $this->emitTo('category.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.category.form');
    }
}
