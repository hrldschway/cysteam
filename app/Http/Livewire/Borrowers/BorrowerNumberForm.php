<?php

namespace App\Http\Livewire\Borrowers;

use App\Enums\BorrowerPrefixType;
use App\Models\Borrower;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class BorrowerNumberForm extends ModalComponent
{
    use LivewireAlert;

    public $borrower_no;
    public $borrowerId;

    public function rules()
    {
        return [
            'borrower_no' => ['bail', 'required', Rule::unique('borrowers')]
        ];
    }

    public function messages()
    {
        return [
            'borrower_no.unique' => 'Borrower number was already taken.'
        ];
    }

    public function mount($borrowerId)
    {
        $this->borrowerId = $borrowerId;

        $borrower = $this->getBorrower();
        $this->borrower_no = $borrower->borrower_prefix;
    }

    public function getBorrower()
    {
        return Borrower::find($this->borrowerId);
    }

    public function getTheLastBorrowerNumber()
    {
        $borrower = $this->getBorrower();
        
        $lastBorrower = DB::table('borrowers')
                ->whereNotNull('borrower_no')
                ->where('borrower_prefix', $borrower->borrower_prefix)
                ->orderBy('id', 'desc')
                ->first();
        
        return $lastBorrower->borrower_no;
    }

    public function save()
    {
        $this->validate();
        $borrower = $this->getBorrower();

        $borrower->borrower_no = $this->borrower_no;
        $borrower->save();

        $this->closeModal();
        $this->emitTo('borrowers.borrower-details', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Borrower number was successfully added.',
        ]);
    }

    public function render()
    {
        $lastBorrowerNumber = $this->getTheLastBorrowerNumber();

        return view('livewire.borrowers.borrower-number-form', 
            compact(
                'lastBorrowerNumber'
            ));
    }
}
