<?php

namespace App\Http\Livewire\Collection;

use App\Enums\CollectionTransactionType;
use App\Enums\DocumentHistoryTypeEnum;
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
use App\Models\Payment;
use App\Traits\Cart\CartVoidable;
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

    protected $paginationTheme  = 'bootstrap';

    public $collectionId;

    public $selectedFilter = 'All';

    public $selectedCollectionGroup = 'All';

    public $sortBy = 'all';

    public $startDateRange;

    public $endDateRange;

    public $pendingDocumentHistoryId, $completedDocumentHistoryDocumentLink, $pendingDocumentHistoryFilePath;

    public $isModal = false;

    public $collectionTransactionId;

    public $collectionGroupId;

    public $customerId;

    protected $queryString = [
        'selectedFilter' => ['except' => 'All'],
        'selectedCollectionGroup' => ['except' => 'All'],
    ];

    protected function rules()
    {
        return [
            'collectionGroupId' => ['required'],
        ];
    }

    protected function getListeners()
    {
        return [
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

    protected function getTotalPaidAmount(): float
    {
        $totalAmount = 0;
        if (
            $this->selectedCollectionGroup &&
            $loan = Loan::where(
                'loan_number',
                $collectionGroupName = CollectionGroup::select('name')
                    ->where('id', $this->selectedCollectionGroup)
                    ->pluck('name')->first()
            )->first()
        ) {
            $principalAmount = $loan->total_paid_amount;
        } else {
            $borrower = Borrower::where(
                'customer_id',
                Collection::select('customer_id')
                    ->where('id', $this->collectionId)
                    ->pluck('customer_id')->first()
            )->first();
            $principalAmount = $borrower->total_paid_amount;
        }
        return $principalAmount;
    }

    protected function getPaidPrincipalAmount(): float
    {
        $principalAmount = 0;
        if (
            $this->selectedCollectionGroup &&
            $loan = Loan::where(
                'loan_number',
                $collectionGroupName = CollectionGroup::select('name')
                    ->where('id', $this->selectedCollectionGroup)
                    ->pluck('name')->first()
            )->first()
        ) {
            $principalAmount = $loan->paid_principal_amount;
        } else {
            $borrower = Borrower::where(
                'customer_id',
                Collection::select('customer_id')
                    ->where('id', $this->collectionId)
                    ->pluck('customer_id')->first()
            )->first();
            $principalAmount = $borrower->paid_principal_amount;
        }

        return $principalAmount;
    }

    public function getPaidInterestAmount(): float
    {
        $interestAmount = 0;
        if (
            $this->selectedCollectionGroup &&
            $loan = Loan::where(
                'loan_number',
                $collectionGroupName = CollectionGroup::select('name')
                    ->where('id', $this->selectedCollectionGroup)
                    ->pluck('name')->first()
            )->first()
        ) {
            $interestAmount = $loan->paid_interest_amount;
        } else {
            $borrower = Borrower::where(
                'customer_id',
                Collection::select('customer_id')
                    ->where('id', $this->collectionId)
                    ->pluck('customer_id')->first()
            )->first();
            $interestAmount = $borrower->paid_interest_amount;
        }
        return $interestAmount;
    }

    public function getPaidVatAmount(): float
    {
        $vatAmount = 0;
        if (
            $this->selectedCollectionGroup &&
            $loan = Loan::where(
                'loan_number',
                $collectionGroupName = CollectionGroup::select('name')
                    ->where('id', $this->selectedCollectionGroup)
                    ->pluck('name')->first()
            )->first()
        ) {
            $vatAmount = $loan->paid_vat_amount;
        } else {
            $borrower = Borrower::where(
                'customer_id',
                Collection::select('customer_id')
                    ->where('id', $this->collectionId)
                    ->pluck('customer_id')->first()
            )->first();
            $vatAmount = $borrower->paid_vat_amount;
        }
        return $vatAmount;
    }

    public function getPenaltyAmount(): float
    {
        $penaltyAmount = 0;
        if (
            $this->selectedCollectionGroup &&
            $loan = Loan::where(
                'loan_number',
                $collectionGroupName = CollectionGroup::select('name')
                    ->where('id', $this->selectedCollectionGroup)
                    ->pluck('name')->first()
            )->first()
        ) {
            $penaltyAmount = $loan->paid_penalty_amount;
        } else {
            $borrower = Borrower::where(
                'customer_id',
                Collection::select('customer_id')
                    ->where('id', $this->collectionId)
                    ->pluck('customer_id')->first()
            )->first();
            $penaltyAmount = $borrower->paid_penalty_amount;
        }
        return $penaltyAmount;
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

    public function validateVoidPassword(int $cartId, $attributes = [])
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

    public function render()
    {
        $collection = $this->getCollection();

        $customer = Customer::find($this->customerId);

        $collectionGroups = $customer->collectionGroups()->get();

        $collectionTransactions = CollectionTransaction::select('collection_transactions.*', 'payments.date')
            ->selectRaw('COALESCE(collection_transactions.reference_id, collection_transactions.id) AS ref_id')
            ->leftJoin('payments', 'payments.id', 'collection_transactions.source_id')
            ->where('collection_id', $collection->id)
            ->when($this->startDateRange && $this->endDateRange, function ($query) {
                $query->whereDate('collection_transactions.due_date_at', '>=', $this->startDateRange)
                    ->whereDate('collection_transactions.due_date_at', '<=', $this->endDateRange);
            })
            ->when($this->selectedFilter == 'payment', function ($query) {
                $query->where('collection_transactions.source_type', Payment::class);
            })
            ->when($this->selectedCollectionGroup != 'All', function ($query) {
                $query->where('collection_transactions.collection_group_id', $this->selectedCollectionGroup);
            })
            ->when($this->selectedFilter == 'unpaid', function ($query) {
                $query->where('collection_transactions.balance', '!=', 0)
                    ->where('collection_transactions.source_type', '!=', Payment::class);
            })->when($this->selectedFilter == 'paid', function ($query) {
                $query->where('collection_transactions.balance', '==', 0);
            })->when($this->selectedFilter == 'partiallyPaid', function ($query) {
                $query->whereHas('payments')
                    ->where('balance', '>', 0);
            })->when($this->sortBy == 'desc' || $this->sortBy == 'asc', function ($query) {
                $query->orderBy('collection_transactions.due_date_at', $this->sortBy);
            })->whereNotIn(
                'collection_transactions.id',
                CollectionTransaction::select('collection_transactions.id')
                    ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                        $leftJoin->on('collection_transactions.source_id', 'cancelled.source_id')
                            ->where('cancelled.type', CollectionTransactionType::CANCEL)
                            ->where('cancelled.source_type', Payment::class);
                    })
                    ->where('collection_transactions.collection_id', $collection->id)
                    ->where('collection_transactions.source_type', Payment::class)
                    ->where('cancelled.id', '!=', null)
                    ->pluck('collection_transactions.id')
            )
            ->orderByDesc('ref_id')
            ->orderBy('payments.date')
            ->paginate();

        $totalAmountPaid = $this->getTotalPaidAmount();

        $totalPrincipalAmountPaid = $this->getPaidPrincipalAmount();

        $totalInterestAmountPaid = $this->getPaidInterestAmount();

        $totalVatAmountPaid = $this->getPaidVatAmount();

        $totalPenaltyAmountPaid = $this->getPenaltyAmount();

        return view('livewire.collection.transaction', compact(
            'collection',
            'collectionTransactions',
            'collectionGroups',
            'totalAmountPaid',
            'totalPrincipalAmountPaid',
            'totalInterestAmountPaid',
            'totalVatAmountPaid',
            'totalPenaltyAmountPaid'
        ));
    }
}
