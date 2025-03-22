<?php

namespace App\Http\Livewire\SavingsAccounts;

use App\Models\SavingsAccounts;
use App\Models\SavingsAccountType;
use App\Models\Borrower;
use App\Services\SavingsAccounts\SavingsAccountsService;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Exception;

class SavingsAccountIndex extends Component
{
    use LivewireAlert, CustomWithPagination;
    
    protected $paginationTheme = 'bootstrap';
    protected $pageName = 'savingsAccountPage';
    
    public $borrowerId;
    public $search;
    public $selectedStatus = 'All';
    
    // Form properties
    public $isModalOpen = false;
    public $typeId;
    public $initialBalance = 0;
    public $accountNumber;
    
    protected $listeners = [
        'refresh' => '$refresh',
        'savingsAccountCreated' => '$refresh',
        'openSavingsAccountModal' => 'openModal'
    ];
    
    public function mount($borrowerId)
    {
        $this->borrowerId = $borrowerId;
    }
    
    public function openModal()
    {
        $this->isModalOpen = true;
        $this->resetValidation();
        $this->reset(['typeId', 'initialBalance', 'accountNumber']);
    }
    
    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->emit('closeModal'); // Add this line to emit the event
    }
    
    public function createSavingsAccount()
    {
        $this->validate([
            'typeId' => 'required|exists:savings_account_types,id',
            'initialBalance' => 'required|numeric|min:0',
            'accountNumber' => 'nullable|string|unique:savings_accounts,account_number'
        ]);
        
        try {
            $borrower = Borrower::findOrFail($this->borrowerId);
            $service = new SavingsAccountsService();
            
            $data = [
                'user_id' => auth()->id(),
                'borrower_id' => $this->borrowerId,
                'type_id' => $this->typeId,
                'initial_balance' => $this->initialBalance,
            ];
            
            if ($this->accountNumber) {
                $data['account_number'] = $this->accountNumber;
            }
            
            $account = $service->createAccount($data);
            
            $this->closeModal();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Savings account created successfully.',
            ]);
            
            $this->emit('savingsAccountCreated');
        } catch (Exception $e) {
            $this->alert('error', 'Error', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => $e->getMessage(),
            ]);
        }
    }
    
    protected function getSavingsAccounts()
    {
        $accounts = SavingsAccounts::where('borrower_id', $this->borrowerId);
        
        if ($this->search) {
            $accounts = $accounts->where(function($query) {
                $query->where('account_number', 'like', '%' . $this->search . '%')
                      ->orWhere('current_balance', 'like', '%' . $this->search . '%');
            });
        }
        
        if ($this->selectedStatus !== 'All') {
            $accounts = $accounts->where('status', $this->selectedStatus);
        }
        
        return $accounts->with('accountType')->latest()->paginate(10);
    }
    
    public function render()
    {
        $savingsAccounts = $this->getSavingsAccounts();
        $accountTypes = SavingsAccountType::orderBy('type_name')->get();
        
        return view('livewire.savings-accounts.savings-account-index', [
            'savingsAccounts' => $savingsAccounts,
            'accountTypes' => $accountTypes
        ]);
    }
}
