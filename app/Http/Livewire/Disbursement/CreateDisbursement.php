<?php

namespace App\Http\Livewire\Disbursement;

use App\Http\Requests\DisbursementRequest;
use App\Models\CompanyDetail;
use App\Models\Customer;
use App\Models\Disbursement;
use App\Models\Employee;
use App\Models\EmployeeBenefitType;
use App\Models\Liquidation;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\PayslipDeductionType;
use App\Models\Supplier;
use App\Traits\PayableTransactionTrait;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Component;
use App\Http\Resources\PayableTransactionCollection;
use App\Enums\CompanyDetailType;

class CreateDisbursement extends Component
{
    use PayableTransactionTrait;

    // Form properties
    public $selectedPartnerId = '';
    public $selectedPartnerType = '';
    public $partnerSearch = '';
    public $searchResults = [];
    public $selectedPayableTransactions = [];
    public $totalPayable = 0;
    
    // Payment details
    public $disburseAt;
    public $amount = '';
    public $modeOfPayment = 'Cash';
    public $bankName = '';
    public $checkNumber = '';
    public $particulars = '';
    public $reference = '';
    public $remarks = '';

    // Partner details
    public $partnerDetails = [];
    public $payableTransactions = [];
    
    // UI state
    public $showPartnerDetails = false;
    public $showBankFields = false;
    public $isSubmitting = false;
    public $isSelectingPartner = false;

    protected $rules = [
        'selectedPartnerId' => 'required',
        'selectedPartnerType' => 'required',
        'selectedPayableTransactions' => 'required|array|min:1',
        'disburseAt' => 'required|string',
        'amount' => 'required|numeric|min:0.01',
        'modeOfPayment' => 'required|in:Cash,Check,Online',
        'bankName' => 'required_if:modeOfPayment,Check',
        'checkNumber' => 'required_if:modeOfPayment,Check',
        'particulars' => 'nullable|string|max:255',
        'reference' => 'nullable|string|max:255',
        'remarks' => 'nullable|string|max:1000',
    ];

    protected $messages = [
        'selectedPartnerId.required' => 'Please select a partner.',
        'selectedPayableTransactions.required' => 'Please select at least one payable transaction.',
        'selectedPayableTransactions.min' => 'Please select at least one payable transaction.',
        'disburseAt.required' => 'Disburse date is required.',
        'amount.required' => 'Amount is required.',
        'amount.min' => 'Amount must be greater than 0.',
        'bankName.required_if' => 'Bank name is required when payment mode is Check.',
        'checkNumber.required_if' => 'Check number is required when payment mode is Check.',
    ];

    public function mount()
    {
        $this->disburseAt = now()->format('m/d/Y');
    }

    public function updatedPartnerSearch()
    {
        if (strlen($this->partnerSearch) >= 1) {
            $this->searchPartners();
        } else {
            $this->searchResults = [];
        }
    }

    public function updatedModeOfPayment()
    {
        $this->showBankFields = $this->modeOfPayment === 'Check';
        if (!$this->showBankFields) {
            $this->bankName = '';
            $this->checkNumber = '';
        }
    }

    public function updatedSelectedPayableTransactions($value, $name)
    {
        logger()->info('Selected payable transactions updated', [
            'selected' => $this->selectedPayableTransactions,
            'value' => $value,
            'name' => $name
        ]);
        
        $this->calculateTotalPayable();
        
        // Always update amount to match the sum of selected transactions
        $this->amount = $this->totalPayable;
        
        logger()->info('Total payable calculated', [
            'total' => $this->totalPayable,
            'amount' => $this->amount
        ]);
    }

    public function searchPartners()
    {
        try {
            $partners = collect();

            // Search suppliers
            $suppliers = Supplier::select('id', 'name', 'tin', 'withholding_tax', 'vat_type')
                ->where('name', 'LIKE', '%' . $this->partnerSearch . '%')
                ->with(['payable.payableTransactions' => function($query) {
                    $query->where('balance', '>', 0)->where('type', 'add');
                }])
                ->orderBy('name')
                ->limit(10)
                ->get();

            foreach ($suppliers as $supplier) {
                if ($supplier->payable) {
                    $payableTransactions = $supplier->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');
                    $partners->push([
                        'id' => $supplier->id,
                        'type' => get_class($supplier),
                        'name' => $supplier->name . ' (Supplier)',
                        'tin' => $supplier->tin ?? '',
                        'withholding_tax' => $supplier->withholding_tax ?? '',
                        'vat_type' => $supplier->vat_type ?? '',
                        'total_payable' => $supplier->payable->balance ?? 0,
                        'has_transactions' => $payableTransactions->isNotEmpty(),
                    ]);
                }
            }

            // Search employees
            $employees = Employee::select('id', 'first_name', 'middle_name', 'last_name')
                ->where(function ($query) {
                    $query->where('first_name', 'LIKE', '%' . $this->partnerSearch . '%')
                        ->orWhere('middle_name', 'LIKE', '%' . $this->partnerSearch . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $this->partnerSearch . '%');
                })
                ->with(['payable.payableTransactions' => function($query) {
                    $query->where('balance', '>', 0)->where('type', 'add');
                }])
                ->orderBy('first_name')
                ->limit(10)
                ->get();

            foreach ($employees as $employee) {
                if ($employee->payable) {
                    $payableTransactions = $employee->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');
                    $partners->push([
                        'id' => $employee->id,
                        'type' => get_class($employee),
                        'name' => $employee->full_name . ' (Employee)',
                        'tin' => '',
                        'withholding_tax' => '',
                        'vat_type' => '',
                        'total_payable' => $employee->payable->balance ?? 0,
                        'has_transactions' => $payableTransactions->isNotEmpty(),
                    ]);
                }
            }

            // Search employee benefit types
            $employeeBenefitTypes = EmployeeBenefitType::select('id', 'name', 'description')
                ->where(function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->partnerSearch . '%')
                        ->orWhere('description', 'LIKE', '%' . $this->partnerSearch . '%');
                })
                ->with(['payable.payableTransactions' => function($query) {
                    $query->where('balance', '>', 0)->where('type', 'add');
                }])
                ->orderBy('name')
                ->limit(5)
                ->get();

            foreach ($employeeBenefitTypes as $benefitType) {
                if ($benefitType->payable) {
                    $payableTransactions = $benefitType->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');
                    $partners->push([
                        'id' => $benefitType->id,
                        'type' => get_class($benefitType),
                        'name' => $benefitType->name . ' (Benefit Type)',
                        'tin' => '',
                        'withholding_tax' => '',
                        'vat_type' => '',
                        'total_payable' => $benefitType->payable->balance ?? 0,
                        'has_transactions' => $payableTransactions->isNotEmpty(),
                    ]);
                }
            }

            // Search company details
            $companyDetail = CompanyDetail::select('id', 'content')
                ->where('type', CompanyDetailType::NAME)
                ->where('content', 'LIKE', '%' . $this->partnerSearch . '%')
                ->with(['payable.payableTransactions' => function($query) {
                    $query->where('balance', '>', 0)->where('type', 'add');
                }])
                ->first();

            if ($companyDetail && $companyDetail->payable) {
                $payableTransactions = $companyDetail->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');
                $partners->push([
                    'id' => $companyDetail->id,
                    'type' => get_class($companyDetail),
                    'name' => $companyDetail->content . ' (Company)',
                    'tin' => '',
                    'withholding_tax' => '',
                    'vat_type' => '',
                    'total_payable' => $companyDetail->payable->balance ?? 0,
                    'has_transactions' => $payableTransactions->isNotEmpty(),
                ]);
            }

            // Search payslip deduction types
            $payslipDeductionTypes = PayslipDeductionType::select('id', 'name')
                ->where('name', 'LIKE', '%' . $this->partnerSearch . '%')
                ->with(['payable.payableTransactions' => function($query) {
                    $query->where('balance', '>', 0)->where('type', 'add');
                }])
                ->orderBy('name')
                ->limit(5)
                ->get();

            foreach ($payslipDeductionTypes as $deductionType) {
                if ($deductionType->payable) {
                    $payableTransactions = $deductionType->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');
                    $partners->push([
                        'id' => $deductionType->id,
                        'type' => get_class($deductionType),
                        'name' => $deductionType->name . ' (Deduction Type)',
                        'tin' => '',
                        'withholding_tax' => '',
                        'vat_type' => '',
                        'total_payable' => $deductionType->payable->balance ?? 0,
                        'has_transactions' => $payableTransactions->isNotEmpty(),
                    ]);
                }
            }

            $this->searchResults = $partners->take(15)->toArray();
        } catch (\Exception $e) {
            logger()->error('Partner search error: ' . $e->getMessage());
            $this->searchResults = [];
        }
    }

    public function selectPartner($partnerIndex)
    {
        // Set loading state
        $this->isSelectingPartner = true;
        
        try {
            // Get partner from search results by index
            if (!isset($this->searchResults[$partnerIndex])) {
                session()->flash('error', 'Please search for a partner first.');
                return;
            }

            $selectedPartner = $this->searchResults[$partnerIndex];
            $this->selectedPartnerId = $selectedPartner['id'];
            $this->selectedPartnerType = $selectedPartner['type'];
            
            // Reset selections
            $this->selectedPayableTransactions = [];
            $this->totalPayable = 0;
            $this->searchResults = [];
            
            // Load complete partner data with transactions immediately
            $partner = $this->getPartnerModel($this->selectedPartnerType, $this->selectedPartnerId);
            
            if ($partner && $partner->payable) {
                // Set partner details with fresh database data
                $this->partnerDetails = [
                    'name' => $this->getPartnerName($partner),
                    'tin' => $partner->tin ?? '',
                    'withholding_tax' => $partner->withholding_tax ?? '',
                    'vat_type' => $partner->vat_type ?? '',
                    'total_payable' => $partner->payable->balance ?? 0,
                ];

                // Load payable transactions immediately
                $transactions = $partner->payable->payableTransactions
                    ->where('balance', '>', 0)
                    ->where('type', 'add');

                $this->payableTransactions = [];
                foreach ($transactions as $transaction) {
                    $this->payableTransactions[] = [
                        'id' => $transaction->id,
                        'balance' => $transaction->balance,
                        'due_date_at' => $transaction->due_date_at,
                        'source_type' => $transaction->source_type,
                        'source' => $transaction->source ? $transaction->source->toArray() : [],
                        'created_at' => $transaction->created_at,
                    ];
                }
                
                // Show all sections immediately
                $this->showPartnerDetails = true;
                $this->partnerSearch = $this->partnerDetails['name'];
                
                // Emit event for JavaScript
                $this->emit('partnerSelected', $this->selectedPartnerId);
                
                if (empty($this->payableTransactions)) {
                    session()->flash('info', 'Partner selected successfully! However, this partner currently has no outstanding payable transactions.');
                } else {
                    session()->flash('success', 'Partner selected successfully! Found ' . count($this->payableTransactions) . ' payable transaction(s).');
                }
            } else {
                // Fallback to cached data if partner not found in database
                $this->partnerDetails = [
                    'name' => $selectedPartner['name'],
                    'tin' => $selectedPartner['tin'] ?? '',
                    'withholding_tax' => $selectedPartner['withholding_tax'] ?? '',
                    'vat_type' => $selectedPartner['vat_type'] ?? '',
                    'total_payable' => $selectedPartner['total_payable'] ?? 0,
                ];
                $this->showPartnerDetails = true;
                $this->partnerSearch = $this->partnerDetails['name'];
                $this->payableTransactions = [];
                session()->flash('warning', 'Partner selected, but detailed transaction data could not be loaded.');
            }
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error selecting partner: ' . $e->getMessage());
            logger()->error('Partner selection error: ' . $e->getMessage(), [
                'partner_index' => $partnerIndex,
                'error' => $e->getTraceAsString()
            ]);
        } finally {
            $this->isSelectingPartner = false;
        }
    }

    public function loadPartnerTransactions()
    {
        try {
            // Get detailed partner data with transactions
            $partner = $this->getPartnerModel($this->selectedPartnerType, $this->selectedPartnerId);
            
            if ($partner && $partner->payable) {
                // Update partner details with fresh database data
                $this->partnerDetails = [
                    'name' => $this->getPartnerName($partner),
                    'tin' => $partner->tin ?? '',
                    'withholding_tax' => $partner->withholding_tax ?? '',
                    'vat_type' => $partner->vat_type ?? '',
                    'total_payable' => $partner->payable->balance ?? 0,
                ];

                // Load payable transactions
                $transactions = $partner->payable->payableTransactions
                    ->where('balance', '>', 0)
                    ->where('type', 'add');

                $this->payableTransactions = [];
                foreach ($transactions as $transaction) {
                    $this->payableTransactions[] = [
                        'id' => $transaction->id,
                        'balance' => $transaction->balance,
                        'due_date_at' => $transaction->due_date_at,
                        'source_type' => $transaction->source_type,
                        'source' => $transaction->source ? $transaction->source->toArray() : [],
                        'created_at' => $transaction->created_at,
                    ];
                }
                
                // Emit event for JavaScript
                $this->emit('partnerSelected', $this->selectedPartnerId);
                
                if (empty($this->payableTransactions)) {
                    session()->flash('info', 'Partner selected successfully! However, this partner currently has no outstanding payable transactions.');
                } else {
                    session()->flash('success', 'Partner selected successfully! Found ' . count($this->payableTransactions) . ' payable transaction(s).');
                }
            } else {
                session()->flash('error', 'Partner not found or has no payable account.');
            }
        } catch (\Exception $e) {
            logger()->error('Error loading partner transactions: ' . $e->getMessage());
            session()->flash('error', 'Error loading partner transactions. Please try again.');
        }
    }

    private function getPartnerModel($type, $id)
    {
        switch ($type) {
            case 'App\\Models\\Supplier':
                return Supplier::with([
                    'payable.payableTransactions' => function($query) {
                        $query->where('balance', '>', 0)->where('type', 'add')->with('source');
                    }
                ])->find($id);
            case 'App\\Models\\Employee':
                return Employee::with([
                    'payable.payableTransactions' => function($query) {
                        $query->where('balance', '>', 0)->where('type', 'add')->with('source');
                    }
                ])->find($id);
            case 'App\\Models\\EmployeeBenefitType':
                return EmployeeBenefitType::with([
                    'payable.payableTransactions' => function($query) {
                        $query->where('balance', '>', 0)->where('type', 'add')->with('source');
                    }
                ])->find($id);
            case 'App\\Models\\CompanyDetail':
                return CompanyDetail::with([
                    'payable.payableTransactions' => function($query) {
                        $query->where('balance', '>', 0)->where('type', 'add')->with('source');
                    }
                ])->find($id);
            case 'App\\Models\\PayslipDeductionType':
                return PayslipDeductionType::with([
                    'payable.payableTransactions' => function($query) {
                        $query->where('balance', '>', 0)->where('type', 'add')->with('source');
                    }
                ])->find($id);
            default:
                return null;
        }
    }

    private function getPartnerName($partner)
    {
        if ($partner instanceof Employee) {
            return $partner->full_name;
        }
        return $partner->name ?? '';
    }

    public function calculateTotalPayable()
    {
        $total = 0;
        
        if (!empty($this->selectedPayableTransactions) && !empty($this->payableTransactions)) {
            foreach ($this->selectedPayableTransactions as $transactionId) {
                $transaction = collect($this->payableTransactions)->firstWhere('id', $transactionId);
                if ($transaction) {
                    $total += floatval($transaction['balance']);
                }
            }
        }
        
        $this->totalPayable = $total;
        
        logger()->info('Total payable calculated', [
            'selected_transactions' => $this->selectedPayableTransactions,
            'payable_transactions_count' => count($this->payableTransactions),
            'calculated_total' => $total
        ]);
    }

    public function getParticular($transaction)
    {
        switch ($transaction['source_type']) {
            case "App\\Models\\PurchaseOrder":
                return $transaction['source']['name'] . '(' . $transaction['source']['purchase_order_no'] . ')';
            case "App\\Models\\Liquidation":
                return 'Petty Cash (' . $transaction['source']['series_id'] . ')';
            case "App\\Models\\EmployeeLoan":
                return "Loan";
            case "App\\Models\\CashAdvanceTransaction":
                return 'Cash Advance (' . Carbon::parse($transaction['source']['date'] ?? now())->format('F d, Y') . ')';
            default:
                return $transaction['source']['particulars'] ?? 'N/A';
        }
    }

    public function createDisbursement()
    {
        $this->validate();

        // Additional date validation
        try {
            $cleanDate = trim($this->disburseAt);
            if (empty($cleanDate)) {
                $this->addError('disburseAt', 'Disburse date is required.');
                return;
            }
            
            // Test if we can parse the date
            $testDate = null;
            $formats = ['m/d/Y', 'n/j/Y', 'Y-m-d', 'd/m/Y'];
            
            foreach ($formats as $format) {
                try {
                    $testDate = Carbon::createFromFormat($format, $cleanDate);
                    break;
                } catch (\Exception $e) {
                    continue;
                }
            }
            
            if (!$testDate) {
                try {
                    $testDate = Carbon::parse($cleanDate);
                } catch (\Exception $e) {
                    $this->addError('disburseAt', 'Invalid date format. Please use mm/dd/yyyy format.');
                    return;
                }
            }
        } catch (\Exception $e) {
            $this->addError('disburseAt', 'Invalid date format. Please use mm/dd/yyyy format.');
            return;
        }

        if ($this->isSubmitting) {
            return;
        }

        $this->isSubmitting = true;

        try {
            $payable = Payable::where('partner_type', $this->selectedPartnerType)
                ->where('partner_id', $this->selectedPartnerId)
                ->first();

            $payableTransactions = PayableTransaction::whereIn('id', $this->selectedPayableTransactions)->get();

            $amount = 0;
            $updatedTransactions = [];

            foreach ($payableTransactions as $payableTransaction) {
                $originalBalance = $payableTransaction->balance;
                
                $disbursement = new Disbursement();
                $disbursement->payable_transaction_id = $payableTransaction->id;
                $disbursement->partner_id = $payable->partner_id;
                $disbursement->partner_type = $payable->partner_type;
                $disbursement->user_id = auth()->user()->id;
                
                // Handle date parsing with proper error handling
                try {
                    $cleanDate = trim($this->disburseAt);
                    if (empty($cleanDate)) {
                        throw new \Exception('Disburse date is required');
                    }
                    
                    // Try multiple date formats
                    $date = null;
                    $formats = ['m/d/Y', 'n/j/Y', 'Y-m-d', 'd/m/Y'];
                    
                    foreach ($formats as $format) {
                        try {
                            $date = Carbon::createFromFormat($format, $cleanDate);
                            break;
                        } catch (\Exception $e) {
                            continue;
                        }
                    }
                    
                    if (!$date) {
                        // Try Carbon's parse method as fallback
                        $date = Carbon::parse($cleanDate);
                    }
                    
                    $disbursement->disburse_at = $date->format('Y-m-d');
                } catch (\Exception $e) {
                    logger()->error('Date parsing error', [
                        'date_input' => $this->disburseAt,
                        'error' => $e->getMessage()
                    ]);
                    throw new \Exception('Invalid date format. Please use mm/dd/yyyy format.');
                }
                
                $disbursement->particulars = $this->particulars ?? '';
                $disbursement->transaction = $this->modeOfPayment;

                // Calculate disbursement amount logic (same as original)
                if (floatval($this->amount) > $payableTransaction->balance && $amount == 0) {
                    $disbursement->amount = $payableTransaction->balance;
                    $payableTransaction->balance = 0;
                } else {
                    $payment = floatval($this->amount) - $amount;
                    $balance = $payableTransaction->balance - $payment;

                    if ($balance < 0) {
                        $disbursement->amount = $payableTransaction->balance;
                        $payableTransaction->balance = 0;
                    } else {
                        $disbursement->amount = $payment;
                        $payableTransaction->balance = $balance;
                    }
                }

                // Handle liquidation logic (same as original)
                if ($payableTransaction->source_type == Liquidation::class) {
                    $liquidation = $payableTransaction->source;
                    $pettyCash = $liquidation->pettyCash;

                    $liquidation->pettyCashDisbursements()->update([
                        'is_liquidated' => true, 
                    ]);
                    
                    if ($payableTransaction->disbursements->isEmpty()) {
                        $pettyCash->is_submitted = false;
                        $pettyCash->save();
                    }
                }

                $disbursement->save();
                $payableTransaction->save();

                $this->createPayableTransaction($disbursement, $payable->id, $disbursement->amount, 'payment', null, $this->remarks, $payableTransaction->id);

                // Track updated transactions
                $updatedTransactions[] = [
                    'id' => $payableTransaction->id,
                    'original_balance' => $originalBalance,
                    'new_balance' => $payableTransaction->balance,
                    'amount_paid' => $disbursement->amount,
                    'is_fully_paid' => $payableTransaction->balance == 0
                ];

                $amount += $disbursement->amount;

                if ($amount == floatval($this->amount)) {
                    break;
                }
            }

            // Update the payable transactions list
            foreach ($updatedTransactions as $updated) {
                if ($updated['is_fully_paid']) {
                    // Remove fully paid transactions
                    $this->payableTransactions = collect($this->payableTransactions)
                        ->reject(function ($transaction) use ($updated) {
                            return $transaction['id'] == $updated['id'];
                        })->values()->toArray();
                } else {
                    // Update balance for partially paid transactions
                    $this->payableTransactions = collect($this->payableTransactions)
                        ->map(function ($transaction) use ($updated) {
                            if ($transaction['id'] == $updated['id']) {
                                $transaction['balance'] = $updated['new_balance'];
                            }
                            return $transaction;
                        })->toArray();
                }
            }

            // Update partner details with new balance
            $this->updatePartnerDetails();
            
            // Reset form
            $this->resetPaymentForm();
            
            session()->flash('success', 'Disbursement created successfully!');

        } catch (\Exception $e) {
            session()->flash('error', 'Error creating disbursement: ' . $e->getMessage());
        } finally {
            $this->isSubmitting = false;
        }
    }

    private function updatePartnerDetails()
    {
        try {
            // Refresh partner data from database
            $partner = $this->getPartnerModel($this->selectedPartnerType, $this->selectedPartnerId);
            
            if ($partner && $partner->payable) {
                // Update partner details with fresh data
                $this->partnerDetails = [
                    'name' => $this->getPartnerName($partner),
                    'tin' => $partner->tin ?? '',
                    'withholding_tax' => $partner->withholding_tax ?? '',
                    'vat_type' => $partner->vat_type ?? '',
                    'total_payable' => $partner->payable->balance ?? 0,
                ];

                // Refresh payable transactions list with updated balances
                $transactions = $partner->payable->payableTransactions
                    ->where('balance', '>', 0)
                    ->where('type', 'add');

                $this->payableTransactions = [];
                foreach ($transactions as $transaction) {
                    $this->payableTransactions[] = [
                        'id' => $transaction->id,
                        'balance' => $transaction->balance,
                        'due_date_at' => $transaction->due_date_at,
                        'source_type' => $transaction->source_type,
                        'source' => $transaction->source ? $transaction->source->toArray() : [],
                        'created_at' => $transaction->created_at,
                    ];
                }

                logger()->info('Partner details updated after disbursement', [
                    'partner_id' => $this->selectedPartnerId,
                    'new_total_payable' => $this->partnerDetails['total_payable'],
                    'remaining_transactions' => count($this->payableTransactions)
                ]);
                
                // Show info message if no more transactions available
                if (empty($this->payableTransactions)) {
                    session()->flash('info', 'All payable transactions for this partner have been fully paid.');
                }
            }
        } catch (\Exception $e) {
            logger()->error('Error updating partner details', [
                'partner_id' => $this->selectedPartnerId,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function resetPaymentForm()
    {
        $this->selectedPayableTransactions = [];
        $this->totalPayable = 0;
        $this->disburseAt = now()->format('m/d/Y');
        $this->amount = '';
        $this->modeOfPayment = 'Cash';
        $this->bankName = '';
        $this->checkNumber = '';
        $this->particulars = '';
        $this->reference = '';
        $this->remarks = '';
        $this->showBankFields = false;
    }

    public function clearPartner()
    {
        $this->selectedPartnerId = '';
        $this->selectedPartnerType = '';
        $this->partnerSearch = '';
        $this->partnerDetails = [];
        $this->payableTransactions = [];
        $this->showPartnerDetails = false;
        $this->selectedPayableTransactions = [];
        $this->totalPayable = 0;
        $this->searchResults = [];
        $this->resetPaymentForm();
    }

    public function testPartnerSelection($partnerId, $partnerType)
    {
        // Debug method to test partner selection
        logger()->info('Partner selection test', [
            'partner_id' => $partnerId,
            'partner_type' => $partnerType,
            'search_results' => $this->searchResults
        ]);
        
        session()->flash('success', "Test: Partner ID {$partnerId} of type {$partnerType} clicked!");
    }

    public function render()
    {
        return view('livewire.disbursement.create-disbursement');
    }
}