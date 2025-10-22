<?php

namespace App\Http\Livewire\Collection;

use App\Enums\CollectionTransactionType;
use App\Enums\DocumentHistoryTypeEnum;
use App\Enums\LoanState;
use App\Enums\ManagerCodeUsageType;
use App\Enums\PaymentAmountType;
use App\Exports\StatementOfAccountItemizedExport;
use App\Jobs\NotifyUserOfCompletedDocumentHistoryExport;
use App\Models\Borrower;
use App\Models\Cart;
use App\Models\Collection;
use App\Models\CollectionGroup;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\DocumentHistory;
use App\Models\Loan;
use App\Models\ManagerCode;
use App\Models\Payment;
use App\Traits\AccountReceivableTrait;
use App\Traits\Cart\CartVoidable;
use App\Traits\ManagerCode\GenerateManagerCodeUsageTrait;
use App\Traits\Receivable\Paymentable;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;
    use LivewireAlert;
    use Paymentable;
    use CartVoidable;
    use AccountReceivableTrait;
    use GenerateManagerCodeUsageTrait;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'isFullyPaid' => ['except' => false],
        'selectedFilter' => ['except' => 'outstanding-balance'],
        'selectedCollectionGroup' => ['except' => 'All'],
        'selectedLoan' => ['except' => 'All'],
        'sortOrder' => ['except' => 'desc'],
        'dateFilter' => ['except' => 'due_date_at'],
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null],

    ];

    public $search;
    public $collectionId;
    public $isFullyPaid = false;
    public $selectedFilter = 'outstanding-balance';
    public $selectedCollectionGroup = 'All';
    public $selectedGroupName = 'All';
    public $selectedLoan = 'All';
    public $selectedLoanNumber = 'All';
    public $sortOrder = 'desc';
    public $dateFilter = 'due_date_at';
    public $startDateRange;
    public $endDateRange;
    public $isModal = false;
    public $collectionTransactionId;
    public $collectionGroupId;
    public $customerId;
    public $pendingDocumentHistoryId,
        $completedDocumentHistoryDocumentLink,
        $pendingDocumentHistoryFilePath;

    protected function rules()
    {
        return [
            'collectionGroupId' => ['required'],
        ];
    }

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'updateCollectionGroup' => '$refresh',
            'updateRemarks' => '$refresh',
            'updateDueDate' => '$refresh',
            'addReceipt' => '$refresh',
            'removeReceipt',
            'bounceCheck'
        ];
    }

    protected function getCollection(): Collection
    {
        return Collection::find($this->collectionId);
    }

    public function updatedIsFullyPaid($value)
    {
        $this->isFullyPaid = $value;
        $this->resetPage();
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, [
            'search',
            'isFullyPaid',
            'selectedFilter',
            'selectedCollectionGroup',
            'sortOrder',
            'startDateRange',
            'endDateRange'
        ])) {
            $this->resetPage();
        }
    }

    protected function getCollectionTransactionQuery()
    {
        $collectionTransactions =  CollectionTransaction::where('collection_id', $this->collectionId);
        if (checkIfValidDate($this->startDateRange) && checkIfValidDate($this->endDateRange)) {
            $collectionTransactions = $collectionTransactions
                ->whereBetween('due_date_at', [$this->startDateRange, $this->endDateRange]);
        }

        switch ($this->selectedFilter) {
            case 'payment':
                $collectionTransactions = $collectionTransactions->where('source_type', Payment::class);
                break;
            case 'unpaid':
                $collectionTransactions = $collectionTransactions->where('balance', '>', 0)
                    ->where('source_type', '!=', Payment::class);
                break;
        }

        return $collectionTransactions;
    }

    public function checkPendingDocumentHistory($pendingDocumentHistoryId)
    {
        $pendingDocumentHistory = DocumentHistory::select('id', 'file_path')
            ->where('type', DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT)
            ->where('id', $pendingDocumentHistoryId)->first();
        $this->pendingDocumentHistoryFilePath = object_get($pendingDocumentHistory, 'file_path');
        if ($this->pendingDocumentHistoryFilePath) {
            $this->completedDocumentHistoryDocumentLink = object_get($pendingDocumentHistory, 'document_link');
        }
    }

    protected function generateStatementOfAccountExport(Collection $collection)
    {
        $this->reset(['pendingDocumentHistoryId', 'completedDocumentHistoryDocumentLink', 'pendingDocumentHistoryFilePath']);

        $documentHistoryId = DB::transaction(function () use ($collection) {
            $documentHistory = new DocumentHistory([
                'name' => DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT,
                'type' => DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT,
                'is_done' => false,
            ]);
            $documentHistory->save();
            $documentHistory->name = DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT
                . ' (' . $documentHistory->created_at->format('Y-m-d-H-i-s') . ')';
            $documentHistory->save();

            $statementOfAccountItemizedExportDispatch = (new StatementOfAccountItemizedExport)
                ->forCollection($collection)->forCollectionGroup($this->selectedCollectionGroup)
                ->forState($this->selectedFilter)->forDates($this->startDateRange, $this->endDateRange)
                ->store($filePath = 'statement-of-accounts/statement-of-account-'
                    . $documentHistory->created_at->format('Y-m-d-H-i-s') . '.xlsx', 'public')
                ->chain([new NotifyUserOfCompletedDocumentHistoryExport($documentHistory)]);

            return $documentHistory->id;
        });

        $this->pendingDocumentHistoryId = $documentHistoryId;

        $this->alert('info', 'Statement of Account Export', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Export has now started. Please wait for a while to finish the document.',
        ]);
    }

    public function getCollectionTransactions()
    {
        return $this->getCollectionTransactionQuery()
            ->orderByDesc('id')->get();
    }

    public function openCreateModal($collectionTransactionId)
    {
        $this->resetForm();
        $this->isModal = true;
        $this->getItems();
        $this->collectionTransactionId = $collectionTransactionId;
    }

    private function resetForm()
    {
        $this->reset([
            'collectionGroupId',
        ]);
    }

    public function getItems()
    {
        $this->dispatchBrowserEvent('load-collection-groups');
    }

    public function store()
    {
        $validated = $this->validate();

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);

        if ($this->collectionGroupId != null) {

            $paymentCollectionTransactions = CollectionTransaction::where('source_type', Payment::class)
                ->where('reference_id', $this->collectionTransactionId)->get();
            foreach ($paymentCollectionTransactions as $paymentCollectionTransaction) {
                $paymentCollectionTransaction->collection_group_id = $this->collectionGroupId;
                $paymentCollectionTransaction->save();
            }

            if ($collectionTransaction->loan) {
                $loanCollectionTransactions = CollectionTransaction::where('loan_id', $collectionTransaction->loan->id)->get();
                foreach ($loanCollectionTransactions as $loanCollectionTransaction) {
                    $loanCollectionTransaction->collection_group_id = $this->collectionGroupId;
                    $loanCollectionTransaction->save();
                }
            }

            $collectionTransaction->collection_group_id = $this->collectionGroupId;
            $collectionTransaction->save();
        }

        session()->flash('message', 'Collection Group was attached.');

        $this->resetForm();

        $this->closeCreateModal();
    }

    public function confirmDetach($collectionTransactionId)
    {
        $collectionTransaction = CollectionTransaction::find($collectionTransactionId);

        if ($collectionTransaction->collection_group_id) {
            $paymentCollectionTransactions = CollectionTransaction::where('source_type', 'app\Models\Payment')
                ->where('reference_id', $collectionTransactionId)->get();
            foreach ($paymentCollectionTransactions as $paymentCollectionTransaction) {
                $paymentCollectionTransaction->collection_group_id = null;
                $paymentCollectionTransaction->save();
            }

            if ($collectionTransaction->loan) {
                $loanCollectionTransactions = CollectionTransaction::where('loan_id', $collectionTransaction->loan->id)->get();
                foreach ($loanCollectionTransactions as $loanCollectionTransaction) {
                    $loanCollectionTransaction->collection_group_id = null;
                    $loanCollectionTransaction->save();
                }
            }

            $collectionTransaction->collection_group_id = null;
            $collectionTransaction->save();
        }

        session()->flash('message', 'Collection Group was detached.');

        $this->resetForm();

        $this->closeCreateModal();
    }

    public function detach($collectionTransactionId)
    {
        $this->dispatchBrowserEvent('swal:confirmDetach', ['collectionTransactionId' => $collectionTransactionId]);
    }

    public function confirmRevertPayment(int $collectionTransactionId)
    {
        $this->dispatchBrowserEvent('revert-payment-input', compact('collectionTransactionId'));
    }

    public function validateRevertPaymentPassword(int $collectionTransactionId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function revertCollectionTransactionPayment(int $collectionTransaction, $attributes = [])
    {
        if ($collectionTransaction = CollectionTransaction::find($collectionTransaction)) {
            if ($collectionTransaction->source_type == Payment::class) {
                $this->revertPayment($collectionTransaction);
                $this->alert('success', '', [
                    'position' => 'center',
                    'timer' => '2000',
                    'toast' => false,
                    'text' => 'The payment was reverted successfully.',
                ]);
            }
        }
    }

    public function closeCreateModal()
    {
        $this->dispatchBrowserEvent('reset-collection-group-select');
        $this->resetForm();
        $this->isModal = false;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function confirmCancel($customerId, $collectionTransactionId)
    {
        return redirect()->route('collections.cancel', [$customerId, $collectionTransactionId]);
    }

    public function confirm($customerId, $collectionTransactionId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['customerId' => $customerId, 'collectionTransactionId' => $collectionTransactionId]);
    }

    public function confirmCancelTransaction(int $cartId)
    {
        $cart = Cart::find($cartId);
        $this->dispatchBrowserEvent('void-cart-password-input', compact('cart'));
    }

    public function cancelTransaction(Cart $cart)
    {
        $this->setCartToVoid($cart);
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The transaction was successfuly canceled.',
        ]);
    }

    public function validateUserPassword(int $cartId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function validateManagerCode($cartId, $data)
    {
        $cart = Cart::find($cartId);

        $managerCode = ManagerCode::where('code', $data['manager_code'])->first();

        // If code does not exist
        if (! $managerCode) {
            return 'Invalid manager code.';
        }

        // If code is already used
        if ($managerCode->is_used) {
            return 'This manager code has already been used.';
        }

        // If code is expired
        if ($managerCode->expires_at <= now()) {
            return 'This manager code has expired.';
        }

        // If everything is valid, proceed with any custom logic
        $this->generateManagerCodeUsage($cart, $managerCode, ManagerCodeUsageType::CANCEL);

        return null; // Validation passed
    }

    public function validateBounceCheckPassword(int $collectionTransactionId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function checkIfCanGenerateStatementOfAccountExport()
    {
        if ($collection = $this->getCollection()) {
            if ($this->getCollectionTransactionQuery()->doesntExist()) {
                $this->alert('warning', 'Collection Transactions', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'No selected collection transactions. Please check the filtered date or state.',
                ]);
            } else {
                if ($hasPendingStatementOfAccountExport = DocumentHistory::where('type', DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT)
                    ->where('is_done', false)->exists()
                ) {
                    $this->alert('error', 'Statement of Account', [
                        'position' => 'center',
                        'timer' => 3000,
                        'toast' => false,
                        'text' => 'Currently have a pending statement of account export document. Please wait for it to finish before creating a new one.',
                    ]);
                } else {
                    $this->generateStatementOfAccountExport($collection);
                }
            }
        } else {
            $this->alert('warning', 'Collection Transactions', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The collection doesn\'t exists.',
            ]);
        }
    }

    public function confirmRemoveReceipt(CollectionTransaction $collectionTransaction)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'title' => 'Remove Receipt?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'removeReceipt',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'reverseButtons' => true,
            'data' => ['collectionTransaction' => $collectionTransaction->id]
        ]);
    }

    public function removeReceipt($data)
    {
        if ($collectionTransaction = CollectionTransaction::find(Arr::get($data, 'data.collectionTransaction'))) {
            $payment = Payment::find($collectionTransaction->source_id);
            $payment->receipt_type = null;
            $payment->receipt_number = null;
            $payment->save();

            if ($collectionTransaction->transaction_code) {
                $paymentIds = CollectionTransaction::select('source_id')
                    ->where('transaction_code', $collectionTransaction->transaction_code)
                    ->pluck('source_id');
                $payments = Payment::whereIn('id', $paymentIds)->get();

                foreach ($payments as $payment) {
                    $payment->receipt_type = null;
                    $payment->receipt_number = null;
                    $payment->save();
                }
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The receipt type and number has been removed.',
            ]);
        }
    }

    public function mount($collectionId)
    {
        $this->collectionId = $collectionId;

        $collection = Collection::find($this->collectionId);
        $this->customerId = $collection->customer_id;

        if ($this->selectedLoan != 'All') {
            $loan = Loan::find($this->selectedLoan);
            $this->selectedLoanNumber = $loan->loan_number;
        }

        if ($this->selectedCollectionGroup != 'All') {
            $collectionGroup = CollectionGroup::find($this->selectedCollectionGroup);
            $this->selectedGroupName = $collectionGroup->name;
        }
    }

    public function confirmBounceCheck(int $collectionTransactionId)
    {
        $this->dispatchBrowserEvent('bounce-check-password-input', compact('collectionTransactionId'));
    }

    public function bounceCheck(int $collectionTransactionId)
    {
        $collectionTransaction = CollectionTransaction::find($collectionTransactionId);
        $payment = Payment::find($collectionTransaction->source_id);
        $sourceTransaction = $payment->collectionTransaction;

        $collectionTransaction->amount = 0;
        $collectionTransaction->save();

        if ($collection = Collection::find($collectionTransaction->collection_id)) {
            $lastPayment = CollectionTransaction::select(
                'collection_transactions.amount',
                'payments.date'
            )
                ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                    $leftJoin->on('cancelled.id', 'collection_transactions.source_id')
                        ->where('cancelled.type', CollectionTransactionType::CANCEL);
                })
                ->join('payments', 'payments.id', 'collection_transactions.source_id')
                ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
                ->where('collection_transactions.collection_id', $collection->id)
                ->orderByDesc('payments.date')
                ->first();

            $collection->balance += $payment->amount;
            $collection->last_payment = object_get($lastPayment, 'amount');
            $collection->last_payment_at = object_get($lastPayment, 'date') ?? null;
            $collection->save();
        }

        $sourceTransaction->balance += $payment->amount;
        $sourceTransaction->save();

        $payment->is_bounced_check = 1;
        $payment->amount = 0;
        $payment->amount_to_words = convertNumberToWords($payment->amount);
        $payment->save();

        if ($collectionTransaction->transaction_code) {
            $paymentIds = CollectionTransaction::select('source_id')
                ->where('transaction_code', $collectionTransaction->transaction_code)
                ->pluck('source_id');
            $payments = Payment::whereIn('id', $paymentIds)->get();

            $paymentTransactions = CollectionTransaction::where('transaction_code', $collectionTransaction->transaction_code)
                ->get();

            foreach ($paymentTransactions as $paymentTransaction) {
                $paymentTransaction->amount = 0;
                $paymentTransaction->save();
            }

            foreach ($payments as $payment) {
                $sourceTransaction->balance += $payment->amount;
                $sourceTransaction->save();

                $payment->is_bounced_check = 1;
                $payment->amount = 0;
                $payment->amount_to_words = convertNumberToWords($payment->amount);
                $payment->save();
            }
        }

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The check was successfully bounced.',
        ]);
    }

    public function getTotalBalance()
    {
        return $this->getStatementOfAccounts(
            $this->collectionId,
            $this->selectedCollectionGroup,
            $this->selectedFilter,
            $this->sortOrder,
            $this->dateFilter,
            $this->startDateRange,
            $this->endDateRange,
            null,
            ''
        )->where('source_type', '!=', Payment::class)->pluck('balance')->sum();
    }

    public function getTotalAmountPaid()
    {
        return $this->getStatementOfAccounts(
            $this->collectionId,
            $this->selectedCollectionGroup,
            $this->selectedFilter,
            $this->sortOrder,
            $this->dateFilter,
            $this->startDateRange,
            $this->endDateRange,
            null,
            ''
        )->where('source_type', Payment::class)->pluck('amount')->sum();
    }

    public function fetchCollectionTransactions()
    {
        return $this->getStatementOfAccounts(
            $this->collectionId,
            $this->isFullyPaid,
            $this->selectedCollectionGroup,
            $this->selectedLoan,
            $this->selectedFilter,
            $this->sortOrder,
            $this->dateFilter,
            $this->startDateRange,
            $this->endDateRange,
            15,
            $this->search
        );
    }

    public function render()
    {
        $collection = $this->getCollection();

        $customer = Customer::find($this->customerId);

        $collectionGroups = $customer->collectionGroups()->get();

        $totalAmountPayable = 0;
        $totalAmountPayment = 0;
        $totalPrincipalAmountPaid = 0;
        $totalInterestAmountPaid = 0;
        $totalVatAmountPaid = 0;
        $totalPenaltyAmountPaid = 0;
        $loans = [];

        $totalAmountPayable = CollectionTransaction::where('collection_id', $this->collectionId)->where('type', 'add')
            ->when(env('LENDING'), function ($query) {
                $query->whereHas('loan', function ($query) {
                    $query->where('state', '!=', LoanState::CANCELLED);
                });
            }) 
            ->when($this->selectedLoan && is_numeric($this->selectedLoan), function ($query) {
                $query->where('loan_id', $this->selectedLoan);
            })
            ->where('type', '!=', 'cancel')
            ->sum('amount');
        $totalAmountPayment = CollectionTransaction::where('collection_id', $this->collectionId)->where('source_type', 'App\Models\Payment')->where('type', 'payment')
            ->when(env('LENDING'), function ($query) {
                $query->whereHas('loan', function ($query) {
                    $query->where('state', '!=', LoanState::CANCELLED);
                });
            })    
            ->when($this->selectedLoan && is_numeric($this->selectedLoan), function ($query) {
                $query->where('loan_id', $this->selectedLoan);
            })
            ->sum('amount');

        if (env('LENDING')) {
            $totalPrincipalAmountPaid = CollectionTransaction::where('collection_id', $this->collectionId)->where('source_type', 'App\Models\Payment')
                ->where('type', 'payment')
                ->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
                ->when($this->selectedLoan && is_numeric($this->selectedLoan), function ($query) {
                    $query->where('loan_id', $this->selectedLoan);
                })
                ->sum('amount');
            $totalInterestAmountPaid = CollectionTransaction::where('collection_id', $this->collectionId)->where('source_type', 'App\Models\Payment')
                ->where('type', 'payment')
                ->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)
                ->when($this->selectedLoan && is_numeric($this->selectedLoan), function ($query) {
                    $query->where('loan_id', $this->selectedLoan);
                })
                ->sum('amount');
            $totalVatAmountPaid = CollectionTransaction::where('collection_id', $this->collectionId)->where('source_type', 'App\Models\Payment')
                ->where('type', 'payment')
                ->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)
                ->when($this->selectedLoan && is_numeric($this->selectedLoan), function ($query) {
                    $query->where('loan_id', $this->selectedLoan);
                })
                ->sum('amount');

            $totalPenaltyAmountPaid = CollectionTransaction::where('collection_id', $this->collectionId)
                ->where('source_type', 'App\Models\Payment')
                ->where('type', 'payment')
                ->where(function ($query) {
                    $query->where('payment_type', PaymentAmountType::PENALTY)
                        ->orWhere('payment_type', PaymentAmountType::PENALTY_VAT);
                })
                ->when($this->selectedLoan && is_numeric($this->selectedLoan), function ($query) {
                    $query->where('loan_id', $this->selectedLoan);
                })
                ->sum('amount');

            $loans = Loan::select('id', 'loan_number')
                ->where('state', '!=', LoanState::CANCELLED)
                ->where(
                    'borrower_id',
                    Borrower::select('id')
                        ->where('customer_id', $this->customerId)
                        ->pluck('id')
                        ->first()
                )->get();
        }

        $collectionTransactions = $this->fetchCollectionTransactions();

        if (env('LENDING')) {
            $totalBalance = (float)$totalAmountPayable - (float)$totalAmountPayment;
        } else {
            $totalBalance = CollectionTransaction::where('collection_id', $this->collectionId)
                ->where('type', CollectionTransactionType::ADD)
                ->where('balance', '>', 0)
                ->sum('balance');
        }
        
        $totalAmountPaid = (float)$totalAmountPayment;

        return view('livewire.collection.transaction', compact(
            'collection',
            'collectionTransactions',
            'collectionGroups',
            'loans',
            'totalAmountPaid',
            'totalPrincipalAmountPaid',
            'totalInterestAmountPaid',
            'totalVatAmountPaid',
            'totalPenaltyAmountPaid',
            'totalBalance',
        ));
    }
}
