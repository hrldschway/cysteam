<?php

namespace App\Http\Livewire\Section;

use App\Models\Section;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $section;

    protected function rules()
    {
        return [
            'section.name' => ['bail', 'required']
        ];
    }

    public function mount($sectionId = null)
    {
        $this->section = Section::findOrNew($sectionId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->section->id ?
        'The section was successfully updated.' :
        'The section was successfully created.';

        $this->section->save();

        $this->closeModal();
        $this->emitTo('section.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.section.form');
    }
}
