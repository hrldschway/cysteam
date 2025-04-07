<?php

namespace App\Http\Livewire\SavingsAccounts;

use App\Models\SavingsAccounts;
use App\Models\Loan;
use App\Services\SavingsAccounts\SavingsAccountsService;
use Livewire\Component;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class SavingsAccountWithdrawal extends Component
{
    use LivewireAlert;

    public $isOpen = false;
    public $accountId;
    public $account;
    public $amount = '';
    public $description = '';
    public $reference = '';
    public $maxWithdrawalAmount = 0;
    public $hasActiveLoan = false;
    public $isLoanRestricted = false;

    protected $listeners = [
        'openWithdrawalModal' => 'openModal',
        'confirmWithdrawal' => 'processWithdrawal'
    ];

    protected $rules = [
        'amount' => 'required|numeric|min:1',
        'description' => 'nullable|string|max:255',
    ];

    public function openModal($accountId)
    {
        $this->reset(['amount', 'description', 'reference']);
        $this->accountId = $accountId;
        $this->account = SavingsAccounts::with('borrower')->findOrFail($accountId);
        $this->calculateMaxWithdrawal();
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetValidation();
    }

    protected function calculateMaxWithdrawal()
    {
        // Check if borrower has active loans
        if ($this->account->borrower) {
            $activeLoans = Loan::where('borrower_id', $this->account->borrower_id)
                ->whereIn('state', ['open', 'restructured'])
                ->where('balance', '>', 0)
                ->count();

            $this->hasActiveLoan = ($activeLoans > 0);
            
            // If borrower has active loans, limit withdrawal to 50%
            if ($this->hasActiveLoan) {
                $this->maxWithdrawalAmount = $this->account->current_balance * 0.5;
                $this->isLoanRestricted = true;
            } else {
                $this->maxWithdrawalAmount = $this->account->current_balance;
                $this->isLoanRestricted = false;
            }
        } else {
            $this->maxWithdrawalAmount = $this->account->current_balance;
            $this->isLoanRestricted = false;
        }

        // Ensure minimum balance requirement is met
        $minBalance = $this->account->accountType->minimum_balance ?? 0;
        if (($this->account->current_balance - $this->maxWithdrawalAmount) < $minBalance) {
            $this->maxWithdrawalAmount = max(0, $this->account->current_balance - $minBalance);
        }
    }

    public function updatedAmount()
    {
        $this->validate([
            'amount' => "required|numeric|min:1|max:{$this->maxWithdrawalAmount}",
        ]);
    }

    public function makeWithdrawal()
    {
        $this->validate([
            'amount' => "required|numeric|min:1|max:{$this->maxWithdrawalAmount}",
            'description' => 'nullable|string|max:255',
        ]);

        // Format account name safely
        $accountName = $this->account->borrower ? $this->account->borrower->name : 'N/A';
        $formattedAmount = number_format($this->amount, 2);
        $currentBalance = number_format($this->account->current_balance, 2);
        $newBalance = number_format($this->account->current_balance - $this->amount, 2);
        
        // Show warning if withdrawing more than 30% of balance
        $warningHtml = '';
        $balancePercentage = ($this->amount / $this->account->current_balance) * 100;
        
        if ($balancePercentage > 30) {
            $warningHtml = "
                <div class='alert alert-warning mb-4'>
                    <div class='d-flex'>
                        <span class='svg-icon svg-icon-warning mr-2'>
                            <i class='flaticon-warning text-warning'></i>
                        </span>
                        <div>You are withdrawing more than 30% of your current balance.</div>
                    </div>
                </div>
            ";
        }

        // Show restriction warning if applicable
        $restrictionHtml = '';
        if ($this->isLoanRestricted) {
            $restrictionHtml = "
                <div class='alert alert-danger mb-4'>
                    <div class='d-flex'>
                        <span class='svg-icon svg-icon-danger mr-2'>
                            <i class='flaticon-warning text-danger'></i>
                        </span>
                        <div>Due to active loans, withdrawal is limited to 50% of current balance.</div>
                    </div>
                </div>
            ";
        }

        // Show confirmation dialog with improved formatting and proper layout
        $this->alert('question', 'Confirm Withdrawal', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'showConfirmButton' => true,
            'confirmButtonText' => 'Yes, process withdrawal',
            'showCancelButton' => true,
            'cancelButtonText' => 'Cancel',
            'onConfirmed' => 'confirmWithdrawal',
            'confirmButtonColor' => '#F1416C',
            'padding' => '1.25rem',
            'buttonsStyling' => true,
            'customClass' => [
                'title' => 'swal2-title text-center',
                'popup' => 'swal2-popup-custom',
                'confirmButton' => 'swal2-confirm btn btn-danger',
                'cancelButton' => 'swal2-cancel btn btn-light-primary'
            ],
            'html' => "
                <div class='text-left p-2'>
                    {$warningHtml}
                    {$restrictionHtml}
                    <div class='mb-4'>Are you sure you want to withdraw the following amount?</div>
                    
					<div class='alert alert-danger text-center'>
                        <div class='font-size-sm'>WITHDRAWAL AMOUNT</div>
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
                                    <td>₱{$currentBalance}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class='alert alert-light-info mt-3'>
                        <div class='d-flex'>
                            <span class='svg-icon svg-icon-info mr-2'>
                                <i class='flaticon-info text-info'></i>
                            </span>
                            <div>New balance will be <strong>₱{$newBalance}</strong> after this withdrawal.</div>
                        </div>
                    </div>
                </div>
            ",
        ]);
    }

    public function processWithdrawal()
    {
        try {
            $service = new SavingsAccountsService();
            $service->withdraw([
                'savings_accounts_id' => $this->accountId,
                'amount' => $this->amount,
                'description' => $this->description ?: 'Withdrawal transaction',
                'reference_number' => $this->reference ?: 'WTH-' . date('YmdHis'),
                'user_id' => auth()->id(),
            ]);

            $this->closeModal();
            $this->alert('success', 'Withdrawal successfully processed!');
            $this->emitTo('savings-accounts.savings-account-details', 'refreshAccount');
            
            // Close the modal
            $this->dispatchBrowserEvent('closeWithdrawalModal');
        } catch (\Exception $e) {
            $this->alert('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.savings-accounts.savings-account-withdrawal');
    }
}
