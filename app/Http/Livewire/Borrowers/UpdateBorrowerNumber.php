<?php

namespace App\Http\Livewire\Borrowers;

use App\Models\Borrower;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class UpdateBorrowerNumber extends ModalComponent
{
    use LivewireAlert;

    public $borrower;

    protected function rules()
    {
        return [
            'borrower.borrower_no' => ['bail', 'required', 
                Rule::unique('borrowers', 'borrower_no')->ignore($this->borrower->id)]
        ];
    }

    public function mount($borrowerId)
    {
        $this->borrower = Borrower::find($borrowerId);
    }

    public function save()
    {
        $this->validate();

        $this->borrower->save();

        $this->closeModal();
        $this->emitTo('borrowers.borrower-details', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The borrower number was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.borrowers.update-borrower-number');
    }
}
