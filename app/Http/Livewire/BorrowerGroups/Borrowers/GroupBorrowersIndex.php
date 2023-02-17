<?php

namespace App\Http\Livewire\BorrowerGroups\Borrowers;

use App\Models\Borrower;
use App\Models\BorrowerGroup;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class GroupBorrowersIndex extends Component
{
    use LivewireAlert;

    public $borrowerGroupId;

    public $isModal = false;

    public $customer_id;

    protected function rules()
    {
        return [
            'customer_id' => ['bail', 'required']
        ];
    }

    public function mount($borrowerGroupId)
    {
        $this->borrowerGroupId = $borrowerGroupId;
    }

    public function getBorrowers()
    {
        $this->dispatchBrowserEvent('load-borrowers');
    } 
    
    private function resetForm()
    {
        $this->reset([
            'customer_id'
        ]);
    }

    public function closeModal()
    {
        $this->isModal = false;

        if ($this->customer_id) {
            $this->dispatchBrowserEvent('reset-selected-customer');
        }

        $this->resetForm();
    }

    public function openAttachModal()
    {
        $this->resetForm();
        $this->getBorrowers();
        $this->isModal = true;
    }

    public function attachBorrower()
    {
        $customer = Customer::find($this->customer_id);
        $borrowerId = $customer->borrower->id;
        $borrowerGroup = BorrowerGroup::find($this->borrowerGroupId);
        $borrowerGroup->borrowers()->attach($borrowerId);
        $this->closeModal();
    }

    public function deleteBorrower($borrowerId)
    {
        $borrower = Borrower::find($borrowerId);
        if ($borrower) {
            $borrowerGroup = BorrowerGroup::find($this->borrowerGroupId);
            $borrowerGroup->borrowers()->detach($borrower->id);
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Borrower has been detached.',
            ]);
        }
    }

    public function render()
    {
        $borrowerGroup = BorrowerGroup::find($this->borrowerGroupId);
        $groupBorrowers = $borrowerGroup->borrowers()->latest()->paginate();

        return view('livewire.borrower-groups.borrowers.group-borrowers-index', compact('groupBorrowers'));
    }
}
