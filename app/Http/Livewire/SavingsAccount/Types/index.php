<?php

namespace App\Http\Livewire\SavingsAccount\Types;

use App\Models\SavingsAccountType; 
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $type_id;
    public $type_name;
    public $interest_rate;
    public $minimum_balance;
    public $other_features;
    public $isOpen = false;
    public $isEdit = false;
    public $showDeleteConfirmation = false;
    public $deleteId = null;
    
    protected $listeners = [
        'openCreateAccountTypeModal' => 'openModal',
        'closeAccountTypeModal' => 'closeModal',
        'confirmDelete' => 'confirmDelete',
    ];
    
    protected function rules()
    {
        return [
            'type_name' => 'required|string|max:255',
            'interest_rate' => 'required|numeric|min:0',
            'minimum_balance' => 'required|numeric|min:0',
            'other_features' => 'nullable|string',
        ];
    }

    public function openModal()
    {
        $this->isOpen = true;
        $this->isEdit = false;
        $this->resetForm();
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->type_id = null;
        $this->type_name = '';
        $this->interest_rate = 0;
        $this->minimum_balance = 0;
        $this->other_features = '';
        $this->resetErrorBag();
    }

    public function store()
    {
        $this->validate();

        try {
            SavingsAccountType::create([
                'type_name' => $this->type_name,
                'interest_rate' => $this->interest_rate,
                'minimum_balance' => $this->minimum_balance,
                'other_features' => $this->other_features,
            ]);

            $this->closeModal();
            $this->alert('success', 'Savings Account Type created successfully!');
        } catch (\Exception $e) {
            $this->alert('error', 'Error creating account type: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            // Make sure we're using the correct primary key field (id)
            $savingsAccountType = SavingsAccountType::findOrFail($id);
            
            // Store the ID in type_id for the update method to use
            $this->type_id = $savingsAccountType->id;
            $this->type_name = $savingsAccountType->type_name;
            $this->interest_rate = $savingsAccountType->interest_rate;
            $this->minimum_balance = $savingsAccountType->minimum_balance;
            $this->other_features = $savingsAccountType->other_features;
            
            $this->isEdit = true;
            $this->isOpen = true;
        } catch (\Exception $e) {
            $this->alert('error', 'Error loading account type: ' . $e->getMessage());
        }
    }

    public function update()
    {
        $this->validate();

        try {
            $savingsAccountType = SavingsAccountType::findOrFail($this->type_id);
            $savingsAccountType->update([
                'type_name' => $this->type_name,
                'interest_rate' => $this->interest_rate,
                'minimum_balance' => $this->minimum_balance,
                'other_features' => $this->other_features,
            ]);

            $this->closeModal();
            $this->alert('success', 'Savings Account Type updated successfully!');
        } catch (\Exception $e) {
            $this->alert('error', 'Error updating account type: ' . $e->getMessage());
        }
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->dispatchBrowserEvent('show-delete-confirmation');
    }

    public function delete($id)
    {
        try {
            // Check if the account type is in use
            $type = SavingsAccountType::withCount('accounts')->findOrFail($id);
            
            if ($type->accounts_count > 0) {
                $this->alert('error', 'Cannot delete this account type because it is being used by ' . $type->accounts_count . ' accounts.');
                return;
            }
            
            $type->delete();
            
            // Emit an event to close the modal and clean up
            $this->emit('accountTypeDeleted');
            
            // Show success message after small delay to avoid conflict with modal closing
            $this->alert('success', 'Savings Account Type deleted successfully!');
        } catch (\Exception $e) {
            $this->alert('error', 'Error deleting account type: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.savings-account.types.index', [
            'savingsAccountTypes' => SavingsAccountType::withCount('accounts')
                ->where('type_name', 'like', '%' . $this->search . '%')
                ->orderBy('type_name')
                ->paginate(10)
        ]);
    }
}
