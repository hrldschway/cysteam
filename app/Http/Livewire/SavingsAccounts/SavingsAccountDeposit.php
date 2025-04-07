<?php

namespace App\Http\Livewire\SavingsAccounts;

use App\Models\SavingsAccounts;
use App\Services\SavingsAccounts\SavingsAccountsService;
use Livewire\Component;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class SavingsAccountDeposit extends Component
{
    use LivewireAlert;

    public $isOpen = false;
    public $accountId;
    public $account;
    public $amount = '';
    public $description = '';
    public $reference = '';

    protected $listeners = [
        'openDepositModal' => 'openModal',
        'confirmDeposit' => 'processDeposit'
    ];

    protected $rules = [
        'amount' => 'required|numeric|min:1',
        'description' => 'nullable|string|max:255',
    ];

    public function openModal($accountId)
    {
        $this->reset(['amount', 'description', 'reference']);
        $this->accountId = $accountId;
        $this->account = SavingsAccounts::findOrFail($accountId);
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetValidation();
    }

    public function makeDeposit()
    {
        $this->validate();
        
        // Format account name safely
        $accountName = $this->account->borrower ? $this->account->borrower->name : 'N/A';
        $formattedAmount = number_format($this->amount, 2);

        // Show confirmation dialog with improved formatting and proper layout
        $this->alert('question', 'Confirm Deposit', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'showConfirmButton' => true,
            'confirmButtonText' => 'Yes, process deposit',
            'showCancelButton' => true,
            'cancelButtonText' => 'Cancel',
            'onConfirmed' => 'confirmDeposit',
            'confirmButtonColor' => '#50CD89',
            'padding' => '1rem',
            'buttonsStyling' => true,
            'customClass' => [
                'title' => 'swal2-title text-center',
                'popup' => 'swal2-popup-custom',
                'confirmButton' => 'swal2-confirm btn btn-success',
                'cancelButton' => 'swal2-cancel btn btn-light-danger'
            ],
            'html' => "
                <div class='text-left p-2'>
                    <div class='mb-4'>Are you sure you want to deposit the following amount?</div>
                    
					<div class='alert alert-success text-center'>
                        <div class='font-size-sm'>DEPOSIT AMOUNT</div>
                        <div class='font-size-h2 font-weight-boldest'>₱{$formattedAmount}</div>
                    </div>

                    <div class='card border mb-4'>
                        <div class='card-body p-3'>
                            <table class='table table-borderless mb-0'>
                                <tr>
                                    <td width='40%'><strong>Account Number:</strong></td>
                                    <td>{$this->account->account_number}</td>
                                </tr>
                                <tr>
                                    <td><strong>Account Name:</strong></td>
                                    <td>{$accountName}</td>
                                </tr>
                                <tr>
                                    <td><strong>Current Balance:</strong></td>
                                    <td>₱" . number_format($this->account->current_balance, 2) . "</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class='alert alert-light-info mt-3'>
                        <div class='d-flex'>
                            <span class='svg-icon svg-icon-info mr-2'>
                                <i class='flaticon-info text-info'></i>
                            </span>
                            <div>New balance will be <strong>₱" . number_format($this->account->current_balance + $this->amount, 2) . "</strong> after this deposit.</div>
                        </div>
                    </div>
                </div>
            ",
        ]);
    }

    public function processDeposit()
    {
        try {
            $service = new SavingsAccountsService();
            $service->deposit([
                'savings_accounts_id' => $this->accountId,
                'amount' => $this->amount,
                'description' => $this->description ?: 'Deposit transaction',
                'reference_number' => $this->reference ?: 'DEP-' . date('YmdHis'),
                'user_id' => auth()->id(),
            ]);

            $this->closeModal();
            $this->alert('success', 'Deposit successfully processed!');
            $this->emitTo('savings-accounts.savings-account-details', 'refreshAccount');
            
            // Close the modal
            $this->dispatchBrowserEvent('closeDepositModal');
        } catch (\Exception $e) {
            $this->alert('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.savings-accounts.savings-account-deposit');
    }
}
