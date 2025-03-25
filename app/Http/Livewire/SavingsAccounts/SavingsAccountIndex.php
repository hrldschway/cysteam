<?php

namespace App\Http\Livewire\SavingsAccounts;

use App\Models\SavingsAccounts;
use App\Models\SavingsAccountType;
use App\Models\Borrower;
use App\Models\Customer;
use App\Services\SavingsAccounts\SavingsAccountsService;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Exception;
use Illuminate\Support\Str;

class SavingsAccountIndex extends Component
{
    use LivewireAlert, CustomWithPagination;
    
    protected $paginationTheme = 'bootstrap';
    protected $pageName = 'savingsAccountPage';
    
    public $borrowerId = null;
    public $search = '';
    public $selectedStatus = 'All';
    
    // Form properties
    public $isModalOpen = false;
    public $typeId;
    public $initialBalance = 0;
    public $accountNumber;
    
    // Customer form properties
    public $useExistingCustomer = false;
    public $customerId;
    public $firstName;
    public $middleName;
    public $lastName;
    public $dateOfBirth;
    public $streetAddress;
    public $contactNumber;
    public $email;
    
    // Customer search property
    public $customerSearch = '';
    public $customerSearchResults = [];
    
    protected $listeners = [
        'refresh' => '$refresh',
        'savingsAccountCreated' => '$refresh',
        'openSavingsAccountModal' => 'openModal',
        'resetForm' => 'resetForm',
        'customerSelected' => 'selectCustomer'
    ];
    
    public function mount($borrowerId = null)
    {
        $this->borrowerId = $borrowerId;
    }
    
    public function openModal()
    {
        $this->isModalOpen = true;
        $this->resetForm();
    }
    
    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->emit('closeModal'); // Add this line to emit the event
    }
    
    public function resetForm()
    {
        $this->resetValidation();
        $this->reset([
            'typeId', 'initialBalance', 'accountNumber',
            'useExistingCustomer', 'customerId', 'firstName', 'middleName', 'lastName',
            'dateOfBirth', 'streetAddress', 'contactNumber', 'email',
            'customerSearch', 'customerSearchResults'
        ]);
    }
    
    public function toggleExistingCustomer()
    {
        $this->useExistingCustomer = !$this->useExistingCustomer;
        $this->resetValidation();
    }
    
    public function updatedCustomerSearch()
    {
        if (strlen($this->customerSearch) >= 3) {
            $this->customerSearchResults = Customer::where(function($query) {
                $query->where('name', 'LIKE', '%' . $this->customerSearch . '%')
                    ->orWhere('company', 'LIKE', '%' . $this->customerSearch . '%')
                    ->orWhere('contact_number', 'LIKE', '%' . $this->customerSearch . '%');
            })->limit(10)->get();
        } else {
            $this->customerSearchResults = [];
        }
    }
    
    public function selectCustomer($customerId)
    {
        $this->customerId = $customerId;
        $customer = Customer::find($customerId);
        if ($customer) {
            $this->customerSearch = $customer->name;
            $this->customerSearchResults = [];
        }
    }
    
    public function createSavingsAccount()
    {
        if ($this->useExistingCustomer) {
            $this->validate([
                'customerId' => 'required|exists:customers,id',
                'typeId' => 'required|exists:savings_account_types,id',
                'initialBalance' => 'required|numeric|min:0',
                'accountNumber' => 'nullable|string|unique:savings_accounts,account_number'
            ]);
        } else {
            $this->validate([
                'firstName' => 'required|string|max:100',
                'middleName' => 'nullable|string|max:100',
                'lastName' => 'required|string|max:100',
                'dateOfBirth' => 'required|date|before:today',
                'streetAddress' => 'required|string|max:255',
                'contactNumber' => 'required|string|max:20',
                'email' => 'nullable|email|max:100',
                'typeId' => 'required|exists:savings_account_types,id',
                'initialBalance' => 'required|numeric|min:0',
                'accountNumber' => 'nullable|string|unique:savings_accounts,account_number'
            ]);
        }
        
        try {
            // Create customer if needed
            if (!$this->useExistingCustomer) {
                // Properly format the customer name to include middle name if available
                $fullName = $this->firstName;
                if (!empty($this->middleName)) {
                    $fullName .= ' ' . $this->middleName;
                }
                $fullName .= ' ' . $this->lastName;
                
                $customer = Customer::create([
                    'first_name' => $this->firstName,
                    'middle_name' => $this->middleName,
                    'last_name' => $this->lastName,
                    'name' => trim($fullName),
                    'date_of_birth' => $this->dateOfBirth,
                    'street' => $this->streetAddress,
                    'contact_number' => $this->contactNumber,
                    'email' => $this->email,
                ]);
                $this->customerId = $customer->id;
            }
            
            $service = new SavingsAccountsService();
            
            $data = [
                'user_id' => auth()->id(),
                'customer_id' => $this->customerId,
                // Borrower ID is explicitly set to null since we're creating direct customer accounts
                'borrower_id' => null,
                'type_id' => $this->typeId,
                'initial_balance' => $this->initialBalance,
                'status' => 'active',
                'opening_date' => now(),
            ];
            
            if ($this->accountNumber) {
                $data['account_number'] = $this->accountNumber;
            } else {
                // Generate a random account number if not provided
                $data['account_number'] = 'SA-' . date('Ymd') . '-' . strtoupper(Str::random(6));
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
        $query = SavingsAccounts::query();
        
        // Only filter by borrower ID if it's provided
        if ($this->borrowerId) {
            $query->where('borrower_id', $this->borrowerId);
        }
        
        if ($this->search) {
            $query->where(function($q) {
                $q->where('account_number', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('borrower.customer', function($q) {
                      $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('first_name', 'like', '%' . $this->search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('customer', function($q) {
                      $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('first_name', 'like', '%' . $this->search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->search . '%');
                  });
            });
        }
        
        if ($this->selectedStatus !== 'All') {
            $query->where('status', $this->selectedStatus);
        }
        
        return $query->with('accountType')->latest()->paginate(10);
    }
    
    public function render()
    {
        $query = SavingsAccounts::query()
            ->with(['accountType', 'user', 'borrower', 'customer']);

        // If a specific borrower ID is provided, filter by it
        if ($this->borrowerId) {
            $query->where('borrower_id', $this->borrowerId);
        }

        // Apply status filter if not "All"
        if ($this->selectedStatus !== 'All') {
            $query->where('status', $this->selectedStatus);
        }

        // Apply search if provided
        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('account_number', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('borrower.customer', function($q) {
                      $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('first_name', 'like', '%' . $this->search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('customer', function($q) {
                      $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('first_name', 'like', '%' . $this->search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        $savingsAccounts = $query->latest()->paginate(10);
        $accountTypes = SavingsAccountType::all();

        return view('livewire.savings-accounts.savings-account-index', [
            'savingsAccounts' => $savingsAccounts,
            'accountTypes' => $accountTypes,
        ]);
    }
}
