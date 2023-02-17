<?php

namespace App\Http\Livewire\BorrowerGroups;

use App\Models\BorrowerGroup;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class BorrowerGroupIndex extends Component
{
    use LivewireAlert;

    public $search;

    public function getListeners()
    {
        return [
            'deleteBorrowerGroup',
            'refreshBorrowerGroup'
        ];
    }

    public function refreshBorrowerGroup()
    {
        $refresh;
    }
    
    public function confirmDeleteBorrowerGroup(BorrowerGroup $borrowerGroup)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'title' => 'Remove Borrower Group',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'deleteBorrowerGroup',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'data' => ['borrowerGroup' => $borrowerGroup->id]
        ]);
    }

    public function deleteBorrowerGroup($data)
    {
        $borrowerGroup = BorrowerGroup::find(Arr::get($data, 'data.borrowerGroup'));
        if ($borrowerGroup) {
            $borrowerGroup->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Borrower group has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $borrowerGroups = BorrowerGroup::searchBorrowerGroups($this->search)->latest()->paginate();

        return view('livewire.borrower-groups.borrower-group-index', compact('borrowerGroups'));
    }
}
