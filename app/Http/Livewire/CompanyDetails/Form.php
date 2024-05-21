<?php

namespace App\Http\Livewire\CompanyDetails;

use App\Enums\CompanyDetailType;
use App\Models\CompanyDetail;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $companyDetail;
    public $companyDetailType;
    public $detailType;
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

    public function mount($detailType, $companyDetailType, $companyDetailId = null)
    {
        $this->detailType = $detailType;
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

        if ($this->companyDetail->type == CompanyDetailType::ALERT_MESSAGE) {
            $this->emitTo('alert-message.index', 'refresh');
            redirect()->route('companyDetails.index');
        }

        switch ($this->detailType) {
            case 'Company':
                $this->emitTo('company-details.index', 'refresh');
                break;
            case 'Purchase Order':
                $this->emitTo('company-details.purchase-order-details', 'refresh');
                break;
            case 'Receipt':
                $this->emitTo('company-details.receipt-details', 'refresh');
                break;
        }

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The ' . $this->detailType . ' \'' . $this->companyDetailType . '\' field was successfully recorded.',
        ]);
    }

    public function render()
    {
        return view('livewire.company-details.form');
    }
}
