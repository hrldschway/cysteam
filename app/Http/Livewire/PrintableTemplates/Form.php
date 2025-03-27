<?php

namespace App\Http\Livewire\PrintableTemplates;

use App\Enums\OrientationEnum;
use App\Enums\PaperSizeEnum;
use App\Models\PrintableTemplate;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $printableTemplate;

    protected function rules()
    {
        return [
            'printableTemplate.name' => ['bail', 'required'],
            'printableTemplate.description' => ['bail', 'required'],
            'printableTemplate.paper_size' => ['bail', 'required'],
            'printableTemplate.orientation' => ['bail', 'required'],
            'printableTemplate.content' => ['bail', 'required']
        ];
    }

    public function mount($printableTemplateId = null)
    {
        $this->printableTemplate = PrintableTemplate::findOrNew($printableTemplateId);
    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->printableTemplate->id ? 
        'The printable template was successfully updated.' : 
        'The printable template was successfully created.';
        
        $this->printableTemplate->save();

        $this->closeModal();
        $this->emitTo('printable-templates.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        $papersizes = PaperSizeEnum::getValues();
        $orientations = OrientationEnum::getValues();

        return view('livewire.printable-templates.form', 
            compact(
                'papersizes',
                'orientations'
            )
        );
    }
}
