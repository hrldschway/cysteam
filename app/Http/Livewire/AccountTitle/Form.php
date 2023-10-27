<?php

namespace App\Http\Livewire\AccountTitle;

use App\Models\AccountTitle;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $accountTitle;

    protected function rules()
    {
        return [
            'accountTitle.name' => ['bail', 'required']
        ];
    }

    public function mount($accountTitleId = null)
    {
        $this->accountTitle = AccountTitle::findOrNew($accountTitleId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->accountTitle->id
            ? 'The account title was successfully updated.'
            : 'The account title was successfully created.';

        $this->accountTitle->save();

        $this->closeModal();
        $this->emitTo('account-title.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.account-title.form');
    }
}
