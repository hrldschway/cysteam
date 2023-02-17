<?php

namespace App\Http\Livewire\BorrowerGroups;

use App\Models\BorrowerGroup;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class BorrowerGroupForm extends ModalComponent
{
    use LivewireAlert;

    public $borrowerGroupId;

    public $borrowerGroup;

    protected function rules()
    {
        return [
            'borrowerGroup.title' => ['bail', 'required']
        ];
    }

    public function mount($borrowerGroupId = null)
    {
        $this->borrowerGroup = BorrowerGroup::findOrNew($borrowerGroupId);
    }

    public function saveBorrowerGroup()
    {
        $this->validate();

        $statusMessage = 'Borrower group has been created.';
        if ($this->borrowerGroupId) {
            $statusMessage = 'Borrower group has been updated.';
        }

        BorrowerGroup::updateOrCreate(
            ['id' => $this->borrowerGroupId], 
            ['title' => $this->borrowerGroup->title]
        );
        
        $this->closeModal();
        $this->emitTo('borrower-groups.borrower-group-index', 'refreshBorrowerGroup');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.borrower-groups.borrower-group-form');
    }
}
