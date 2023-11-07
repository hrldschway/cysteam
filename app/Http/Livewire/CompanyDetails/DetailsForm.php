<?php

namespace App\Http\Livewire\CompanyDetails;

use App\Models\CompanyDetail;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class DetailsForm extends ModalComponent
{
    use LivewireAlert;

    public $companyDetail;
    public $companyDetailType;
    public $content;

    protected function rules()
    {
        return [
            'content' => ['bail', 'required']
        ];
    }

    protected function getMessages()
    {
        return [
            'content.required' => 'The \'' . $this->companyDetailType . '\' field is required.'
        ];
    }

    public function mount($companyDetailType, $companyDetailId = null)
    {
        $this->companyDetail = CompanyDetail::findOrNew($companyDetailId);
        $this->companyDetailType = $companyDetailType;
        
        if ($this->companyDetail->id) {
            $this->content = $this->companyDetail->content;
        }
    }

    public function save()
    {
        $this->validate();

        $this->companyDetail->type = $this->companyDetailType;
        $this->companyDetail->content = $this->content;
        $this->companyDetail->save();

        $this->closeModal();
        $this->emitTo('company-details.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The \'' . $this->companyDetailType . '\' field was successfully recorded.',
        ]);
    }

    public function render()
    {
        return view('livewire.company-details.details-form');
    }
}
