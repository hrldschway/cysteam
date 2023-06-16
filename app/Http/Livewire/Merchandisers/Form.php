<?php

namespace App\Http\Livewire\Merchandisers;

use App\Models\Merchandiser;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $merchandiser;
    public $userName;

    protected function rules()
    {
        return [
            'merchandiser.user_id' => ['bail', 'required', 'exists:users,id'],
            'merchandiser.description' => ['bail', 'required']
        ];
    }

    public function mount($merchandiserId = null)
    {
        $this->merchandiser = Merchandiser::findOrNew($merchandiserId);

        if ($this->merchandiser->id) {
            $this->userName = $this->merchandiser->user->name;
        }
    }

    public function create()
    {
        $this->validate();

        $statusMessage = $this->merchandiser->id
            ? 'The merchandiser was successfully updated.'
            : 'The merchandiser was successfully created.';

        $this->merchandiser->user_id = $this->merchandiser->user_id;
        $this->merchandiser->description = $this->merchandiser->description;
        $this->merchandiser->save();

        $this->closeModal();
        $this->emitTo('merchandisers.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.merchandisers.form');
    }
}
