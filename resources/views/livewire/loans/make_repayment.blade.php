<div>
    <!-- Improved Search and Loan Details Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fa fa-search me-2 text-primary"></i>Find Loan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Enhanced Search Input -->
                        <div class="col-md-5">
                            <div class="search-container mb-3">
                                <div class="input-group">
                                    <div class="input-group-text bg-white border-end-0">
                                        <i class="fa fa-search text-muted"></i>
                                    </div>
                                    <input 
                                        type="text" 
                                        wire:model.debounce.300ms="searchTerm" 
                                        class="form-control border-start-0 ps-0" 
                                        placeholder="Enter loan number or customer name..."
                                        autocomplete="off"
                                    >
                                    @if($searchTerm)
                                        <button class="btn btn-outline-secondary border-start-0" wire:click="$set('searchTerm', '')">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    @endif
                                </div>
                                
                                <!-- Improved Search Results Display -->
                                @if($searchTerm)
                                    <div wire:loading.delay wire:target="searchTerm" class="mt-2">
                                        <div class="d-flex align-items-center text-primary">
                                            <div class="spinner-border spinner-border-sm me-2" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            Searching...
                                        </div>
                                    </div>
                                    
                                    <div wire:loading.remove wire:target="searchTerm">
                                        @if(count($loans) > 0)
                                            <div class="search-results mt-2 shadow-sm border rounded">
                                                @foreach($loans as $loan)
                                                    <button 
                                                        type="button" 
                                                        class="search-result-item d-flex justify-content-between align-items-center p-3 w-100 text-start border-bottom {{ $selectedLoanId == $loan->id ? 'bg-light' : 'bg-white' }}"
                                                        wire:click="selectLoan({{ $loan->id }})"
                                                    >
                                                        <div>
                                                            <div class="fw-bold text-primary">#{{ $loan->loan_number }}</div>
                                                            <div>{{ $loan->borrower->customer->name ?? 'Unknown' }}</div>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="badge bg-{{ $loan->state === 'open' ? 'success' : 'warning' }} mb-1">{{ $loan->state }}</span>
                                                            <div class="fw-bold">₱{{ number_format($loan->balance, 2) }}</div>
                                                        </div>
                                                    </button>
                                                @endforeach
                                            </div>
                                        @elseif($searchTerm && strlen($searchTerm) >= 2)
                                            <div class="alert alert-warning mt-2">
                                                <i class="fa fa-exclamation-triangle me-2"></i>
                                                No loans found matching "{{ $searchTerm }}"
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Search Tips -->
                            @if(!$selectedLoan && (!$searchTerm || strlen($searchTerm) < 2))
                                <div class="search-tips mt-3 p-3 bg-light rounded">
                                    <h6><i class="fa fa-lightbulb text-warning me-2"></i>Search Tips</h6>
                                    <ul class="mb-0 ps-3">
                                        <li>Enter at least 2 characters to start searching</li>
                                        <li>Search by loan number (e.g., "L00123")</li>
                                        <li>Search by borrower name (e.g., "Smith")</li>
                                    </ul>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Enhanced Loan Details Display -->
                        <div class="col-md-7">
                            @if($selectedLoan)
                                <div class="loan-details-container">
                                    <!-- Loading indicator while loan details are loading -->
                                    <div wire:loading wire:target="selectLoan" class="text-center p-5">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden"></span>
                                        </div>
                                        <div class="mt-2">Loading loan details...</div>
                                    </div>
                                    
                                    <!-- Loan details content -->
                                    <div wire:loading.remove wire:target="selectLoan">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body p-4">
                                                <div class="d-flex justify-content-between mb-3">
                                                    <h5 class="mb-0">
                                                        <i class="fa fa-file-invoice-dollar text-primary me-2"></i>
                                                        Loan #{{ $selectedLoan->loan_number }}
                                                    </h5>
                                                    <span class="badge bg-{{ $selectedLoan->state === 'open' ? 'success' : 'warning' }} fs-6">
                                                        {{ $selectedLoan->state }}
                                                    </span>
                                                </div>
                                                
                                                <hr>
                                                
                                                <div class="row g-4">
                                                    <!-- Borrower Information -->
                                                    <div class="col-md-6">
                                                        <div class="detail-group">
                                                            <div class="detail-label text-muted">
                                                                <i class="fa fa-user me-1"></i> Borrower
                                                            </div>
                                                            <div class="detail-value fs-5 fw-bold">
                                                                {{ $selectedLoan->borrower->customer->name ?? 'Unknown' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Amount Information -->
                                                    <div class="col-md-6">
                                                        <div class="detail-group">
                                                            <div class="detail-label text-muted">
                                                                <i class="fa fa-money-bill me-1"></i> Original Amount
                                                            </div>
                                                            <div class="detail-value fs-5 fw-bold">
                                                                ₱{{ number_format($selectedLoan->amount, 2) }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Balance Information -->
                                                    <div class="col-md-6">
                                                        <div class="detail-group">
                                                            <div class="detail-label text-muted">
                                                                <i class="fa fa-balance-scale me-1"></i> Current Balance
                                                            </div>
                                                            <div class="detail-value fs-5 fw-bold {{ $selectedLoan->balance > 0 ? 'text-danger' : 'text-success' }}">
                                                                ₱{{ number_format($selectedLoan->balance, 2) }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Terms Information -->
                                                    <div class="col-md-6">
                                                        <div class="detail-group">
                                                            <div class="detail-label text-muted">
                                                                <i class="fa fa-calendar-alt me-1"></i> Terms
                                                            </div>
                                                            <div class="detail-value">
                                                                {{ $selectedLoan->terms }} {{ $selectedLoan->terms_type }}
                                                                @if($selectedLoan->interest_rate)
                                                                <span class="badge bg-secondary ms-2">{{ $selectedLoan->interest_rate }}% interest</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                @if($collectionTransactions && count($collectionTransactions) > 0)
                                                    <div class="mt-3 pt-3 border-top">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <span class="text-muted">
                                                                <i class="fa fa-clock me-1"></i> 
                                                                Pending transactions: {{ count($collectionTransactions) }}
                                                            </span>
                                                            <span class="badge bg-success">
                                                                Select transactions below to make a payment
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center p-5 bg-light rounded">
                                    <div class="mb-3 text-muted">
                                        <i class="fa fa-search fa-3x"></i>
                                    </div>
                                    <h5>Search for a loan to get started</h5>
                                    <p class="text-muted">Enter loan number or borrower name in the search box</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Rest of the content -->
    @if($selectedLoan)
        <!-- Improved balance inconsistency warning with finance-friendly styling -->
        @if($hasBalanceInconsistencies)
            <div class="alert mb-4 border-0" style="background-color: #F8F9FA; border-left: 4px solid #6C757D !important; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="alert-heading text-dark mb-2">
                            <i class="fa fa-exclamation-circle me-2 text-secondary"></i>Balance Verification Required
                        </h5>
                        <p class="mb-1 text-dark" style="font-size: 0.95rem;">
                            Some transactions have inconsistencies between their total balance and the sum of their components 
                            (principal, interest, and VAT).
                        </p>
                        <p class="mb-0 text-secondary" style="font-size: 0.9rem;">
                            <strong>Potential causes:</strong> Manual adjustments, cancelled payments, or system updates.
                            <br>
                            <strong>Impact:</strong> These inconsistencies may affect payment distribution calculations.
                        </p>
                    </div>
                    <button class="btn btn-outline-secondary border-1 px-3" wire:click="fixBalanceInconsistencies">
                        <i class="fa fa-wrench me-1"></i> Reconcile Balances
                    </button>
                </div>
                
                <!-- Collapsible details section with improved styling -->
                <details class="mt-3">
                    <summary class="text-primary cursor-pointer fw-semibold">View transaction details</summary>
                    <div class="table-responsive mt-2 border rounded">
                        <table class="table table-sm mb-0">
                            <thead style="background-color: #f1f3f4;">
                                <tr>
                                    <th class="ps-3">Collection ID</th>
                                    <th>Due Date</th>
                                    <th>Current Balance</th>
                                    <th>Calculated Balance</th>
                                    <th class="pe-3">Difference</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inconsistentTransactions as $item)
                                    <tr class="{{ $loop->even ? 'bg-light' : '' }}">
                                        <td class="ps-3">{{ $item['collection_id'] }}</td>
                                        <td>{{ $item['due_date'] }}</td>
                                        <td>₱{{ number_format($item['current_balance'], 2) }}</td>
                                        <td>₱{{ number_format($item['calculated_balance'], 2) }}</td>
                                        <td class="pe-3 {{ $item['difference'] > 0 ? 'text-danger' : 'text-success' }}">
                                            {{ $item['difference'] > 0 ? '+' : '' }}₱{{ number_format($item['difference'], 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </details>
            </div>
        @endif
        
        <div class="row">
            <!-- Collection transactions list -->
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Collection Transactions</h5>
                        <div>
                            <button class="btn btn-sm btn-outline-primary" wire:click="selectAllTransactions">
                                {{ count($selectedTransactions) === count($collectionTransactions) ? 'Deselect All' : 'Select All' }}
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(count($collectionTransactions) > 0)
                            <div class="transaction-list">
                                @foreach($collectionTransactions as $transaction)
                                    <div class="transaction-item card mb-3 {{ in_array($transaction['id'], $selectedTransactions) ? 'border-primary' : 'border-light' }} {{ in_array($transaction['id'], $problematicTransactionIds) ? 'border-warning' : '' }}">
                                        <div class="card-header py-2 d-flex justify-content-between align-items-center {{ in_array($transaction['id'], $selectedTransactions) ? 'bg-light' : '' }}">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                    wire:click="toggleTransaction({{ $transaction['id'] }})"
                                                    {{ in_array($transaction['id'], $selectedTransactions) ? 'checked' : '' }}>
                                                <label class="form-check-label">
                                                    <span class="badge {{ $transaction['source_type'] === 'App\Models\AmortizationSchedule' ? 'bg-primary' : 'bg-warning' }}">
                                                        {{ $transaction['source_type'] === 'App\Models\AmortizationSchedule' ? 'Amortization' : 'Penalty' }}
                                                    </span>
                                                    {{ \Carbon\Carbon::parse($transaction['due_date_at'])->format('M d, Y') }}
                                                    <small class="text-muted ms-2">#{{ $transaction['collection_id'] }}</small>
                                                    @if(in_array($transaction['id'], $problematicTransactionIds))
                                                        <i class="fa fa-exclamation-triangle text-warning ms-2" data-bs-toggle="tooltip" title="This transaction has balance inconsistencies"></i>
                                                    @endif
                                                </label>
                                            </div>
                                            <div>
                                                <span class="fw-bold">₱{{ number_format($transaction['balance'], 2) }}</span>
                                            </div>
                                        </div>
                                        
                                        @if(in_array($transaction['id'], $selectedTransactions))
                                            <div class="card-body py-2 {{ in_array($transaction['id'], $problematicTransactionIds) ? 'bg-warning bg-opacity-10' : '' }}">
                                                <div class="mb-2">
                                                    <small class="text-muted">
                                                        {{ $transaction['source_type'] === 'App\Models\AmortizationSchedule' ? 'Loan Amortization Schedule' : ($transaction['remarks'] ?? 'Loan Penalty') }}
                                                    </small>
                                                </div>
                                                
                                                @if($transaction['source_type'] === 'App\Models\AmortizationSchedule')
                                                    <div class="row mb-2">
                                                        <div class="col-md-4">
                                                            <label class="form-label mb-0">Principal:</label>
                                                            <div class="d-flex justify-content-between small">
                                                                <span>₱{{ number_format($transaction['principal_balance'], 2) }}</span>
                                                                @if(isset($paymentDistribution[$transaction['id']]['principal']))
                                                                    <span class="text-success">
                                                                        Paying: ₱{{ number_format($paymentDistribution[$transaction['id']]['principal'], 2) }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            @if(isset($paymentDistribution[$transaction['id']]['principal']) && $transaction['principal_balance'] > 0)
                                                                <div class="progress mt-1" style="height: 5px;">
                                                                    <div class="progress-bar bg-success" role="progressbar" 
                                                                        style="width: {{ min(100, ($paymentDistribution[$transaction['id']]['principal'] / $transaction['principal_balance']) * 100) }}%" 
                                                                        aria-valuenow="{{ $paymentDistribution[$transaction['id']]['principal'] }}" 
                                                                        aria-valuemin="0" 
                                                                        aria-valuemax="{{ $transaction['principal_balance'] }}"></div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label mb-0">Interest:</label>
                                                            <div class="d-flex justify-content-between small">
                                                                <span>₱{{ number_format($transaction['interest_balance'], 2) }}</span>
                                                                @if(isset($paymentDistribution[$transaction['id']]['interest']))
                                                                    <span class="text-success">
                                                                        Paying: ₱{{ number_format($paymentDistribution[$transaction['id']]['interest'], 2) }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            @if(isset($paymentDistribution[$transaction['id']]['interest']) && $transaction['interest_balance'] > 0)
                                                                <div class="progress mt-1" style="height: 5px;">
                                                                    <div class="progress-bar bg-success" role="progressbar" 
                                                                        style="width: {{ min(100, ($paymentDistribution[$transaction['id']]['interest'] / $transaction['interest_balance']) * 100) }}%" 
                                                                        aria-valuenow="{{ $paymentDistribution[$transaction['id']]['interest'] }}" 
                                                                        aria-valuemin="0" 
                                                                        aria-valuemax="{{ $transaction['interest_balance'] }}"></div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label mb-0">VAT:</label>
                                                            <div class="d-flex justify-content-between small">
                                                                <span>₱{{ number_format($transaction['vat_balance'], 2) }}</span>
                                                                @if(isset($paymentDistribution[$transaction['id']]['vat']))
                                                                    <span class="text-success">
                                                                        Paying: ₱{{ number_format($paymentDistribution[$transaction['id']]['vat'], 2) }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            @if(isset($paymentDistribution[$transaction['id']]['vat']) && $transaction['vat_balance'] > 0)
                                                                <div class="progress mt-1" style="height: 5px;">
                                                                    <div class="progress-bar bg-success" role="progressbar" 
                                                                        style="width: {{ min(100, ($paymentDistribution[$transaction['id']]['vat'] / $transaction['vat_balance']) * 100) }}%" 
                                                                        aria-valuenow="{{ $paymentDistribution[$transaction['id']]['vat'] }}" 
                                                                        aria-valuemin="0" 
                                                                        aria-valuemax="{{ $transaction['vat_balance'] }}"></div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @else
                                                    <!-- Penalty display -->
                                                    <div>
                                                        <label class="form-label mb-0">Penalty Amount:</label>
                                                        <div class="d-flex justify-content-between small">
                                                            <span>₱{{ number_format($transaction['balance'], 2) }}</span>
                                                            @if(isset($paymentDistribution[$transaction['id']]['penalty']))
                                                                <span class="text-success">
                                                                    Paying: ₱{{ number_format($paymentDistribution[$transaction['id']]['penalty'], 2) }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                        @if(isset($paymentDistribution[$transaction['id']]['penalty']) && $transaction['balance'] > 0)
                                                            <div class="progress mt-1" style="height: 5px;">
                                                                <div class="progress-bar bg-success" role="progressbar" 
                                                                    style="width: {{ min(100, ($paymentDistribution[$transaction['id']]['penalty'] / $transaction['balance']) * 100) }}%" 
                                                                    aria-valuenow="{{ $paymentDistribution[$transaction['id']]['penalty'] }}" 
                                                                    aria-valuemin="0" 
                                                                    aria-valuemax="{{ $transaction['balance'] }}"></div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            @if(isset($paymentDistribution[$transaction['id']]))
                                                <div class="card-footer py-2 text-end bg-light">
                                                    <span class="text-success fw-bold">
                                                        Total Payment: ₱{{ number_format($paymentDistribution[$transaction['id']]['total'], 2) }}
                                                    </span>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-info">
                                No unpaid collection transactions found for this loan.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Payment form -->
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header">
                        <h5>Payment Details</h5>
                    </div>
                    <div class="card-body">
                        @if (session()->has('message'))
                            <div class="alert alert-success">
                                {{ session('message') }}
                            </div>
                        @endif
                        
                        @if (session()->has('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                        
                        @if (session()->has('info'))
                            <div class="alert alert-info">
                                {{ session('info') }}
                            </div>
                        @endif
                        
                        @if (session()->has('savings_success'))
                            <div class="alert alert-success">
                                {{ session('savings_success') }}
                            </div>
                        @endif

                        <form wire:submit.prevent="makeRepayment">
                            <!-- Fix the amount input field to properly handle changes -->
                            <div class="form-group mb-3">
                                <label for="amount" class="form-label">Payment Amount</label>
                                <div class="input-group">
                                    <span class="input-group-text">₱</span>
                                    <input 
                                        type="number" 
                                        wire:model="amount" 
                                        id="amount" 
                                        class="form-control" 
                                        step="any"
                                        min="0.01"
                                        autocomplete="off"
                                    >
                                </div>
                                @error('amount') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- Add improved debugging info in development mode -->
                            @if(app()->environment('local') || app()->environment('development'))
                                <div class="card mb-3">
                                    <div class="card-header bg-light">Debug Information</div>
                                    <div class="card-body p-2">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <small>Selected Transactions: {{ count($selectedTransactions) }}</small><br>
                                                <small>Amount Value: {{ $amount }}</small>
                                            </div>
                                            <div class="col-md-6">
                                                <small>Distribution Records: {{ count($paymentDistribution) }}</small><br>
                                                <small>Excess Amount: {{ number_format($excessAmount, 2) }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="form-group mb-3">
                                <label for="payment_date" class="form-label">Payment Date</label>
                                <input type="date" wire:model="payment_date" id="payment_date" class="form-control">
                                @error('payment_date') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="payment_method" class="form-label">Payment Method</label>
                                <select wire:model="payment_method" id="payment_method" class="form-control">
                                    <option value="cash">Cash</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="check">Check</option>
                                    <option value="online">Online Payment</option>
                                </select>
                                @error('payment_method') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="reference_number" class="form-label">Reference Number</label>
                                <input type="text" wire:model="reference_number" id="reference_number" class="form-control">
                                @error('reference_number') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea wire:model="remarks" id="remarks" class="form-control" rows="2"></textarea>
                                @error('remarks') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- Excess to Savings Option -->
                            @if(count($savingsAccounts) > 0)
                                <div class="form-group mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" wire:model="depositExcessToSavings" id="depositExcessToSavings">
                                        <label class="form-check-label" for="depositExcessToSavings">
                                            Deposit excess payment to savings
                                        </label>
                                    </div>
                                </div>
                                
                                @if($depositExcessToSavings)
                                    <div class="form-group mb-3">
                                        <label for="selectedSavingsAccountId" class="form-label">Select Savings Account</label>
                                        <select wire:model="selectedSavingsAccountId" id="selectedSavingsAccountId" class="form-control">
                                            @foreach($savingsAccounts as $account)
                                                <option value="{{ $account['id'] }}">
                                                    {{ $account['account_number'] }} - Balance: ₱{{ number_format($account['current_balance'], 2) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('selectedSavingsAccountId') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            @endif

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary" {{ empty($selectedTransactions) ? 'disabled' : '' }}>
                                    Process Payment
                                </button>
                            </div>

                            @if(!empty($paymentDistribution))
                                <div class="mt-3">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Payment Distribution Summary:</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>VAT:</span>
                                                        <span class="fw-bold">₱{{ number_format(collect($paymentDistribution)->sum(function($item) { return $item['vat'] ?? 0; }), 2) }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Interest:</span>
                                                        <span class="fw-bold">₱{{ number_format(collect($paymentDistribution)->sum(function($item) { return $item['interest'] ?? 0; }), 2) }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Principal:</span>
                                                        <span class="fw-bold">₱{{ number_format(collect($paymentDistribution)->sum(function($item) { return $item['principal'] ?? 0; }), 2) }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Penalty:</span>
                                                        <span class="fw-bold">₱{{ number_format(collect($paymentDistribution)->sum(function($item) { return $item['penalty'] ?? 0; }), 2) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="d-flex justify-content-between">
                                                <span class="fs-5">Total Distributed:</span>
                                                <span class="fs-5 fw-bold text-success">₱{{ number_format(collect($paymentDistribution)->sum(function($item) { return $item['total'] ?? 0; }), 2) }}</span>
                                            </div>
                                            
                                            @if($excessAmount > 0)
                                                <div class="alert {{ $depositExcessToSavings ? 'alert-success' : 'alert-warning' }} mt-3">
                                                    <div class="d-flex justify-content-between">
                                                        <strong>Excess Amount:</strong>
                                                        <strong>₱{{ number_format($excessAmount, 2) }}</strong>
                                                    </div>
                                                    <div class="small mt-1">
                                                        @if($depositExcessToSavings)
                                                            This amount will be deposited to the selected savings account.
                                                        @elseif(count($savingsAccounts) > 0)
                                                            <div class="form-check form-switch mt-2">
                                                                <input class="form-check-input" type="checkbox" wire:model="depositExcessToSavings" id="depositExcessToSavingsInline">
                                                                <label class="form-check-label" for="depositExcessToSavingsInline">
                                                                    Deposit excess to savings account
                                                                </label>
                                                            </div>
                                                        @else
                                                            This amount will be returned as change.
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            <!-- Savings account selection - Show when there's excess AND the option is enabled -->
                                            @if($excessAmount > 0 && $depositExcessToSavings && count($savingsAccounts) > 0)
                                                <div class="mt-3 border p-3 rounded bg-light">
                                                    <div class="mb-2">
                                                        <strong>Select savings account for deposit:</strong>
                                                    </div>
                                                    <select wire:model="selectedSavingsAccountId" class="form-select">
                                                        @foreach($savingsAccounts as $account)
                                                            <option value="{{ $account['id'] }}">
                                                                {{ $account['account_number'] }} - Balance: ₱{{ number_format($account['current_balance'], 2) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    <style>
        .transaction-list {
            max-height: 600px;
            overflow-y: auto;
        }
        
        .transaction-item.border-primary {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        .savings-account-selection {
            transition: all 0.3s ease;
        }
        .savings-account-selection:hover {
            box-shadow: 0 0 10px rgba(25, 135, 84, 0.2);
        }
        .excess-options {
            position: relative;
        }
        
        /* New styles for improved UI */
        .search-container {
            position: relative;
        }
        
        .search-results {
            max-height: 350px;
            overflow-y: auto;
            z-index: 1000;
            background: white;
        }
        
        .search-result-item {
            transition: all 0.2s;
            border: none;
            background: transparent;
        }
        
        .search-result-item:hover {
            background-color: rgba(13, 110, 253, 0.05) !important;
        }
        
        .search-result-item:last-child {
            border-bottom: none !important;
        }
        
        .detail-group {
            margin-bottom: 0.5rem;
        }
        
        .detail-label {
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }
        
        .detail-value {
            font-weight: 500;
        }

        summary.cursor-pointer {
            cursor: pointer;
        }
        
        /* ...existing styles... */
        
        summary.cursor-pointer {
            cursor: pointer;
            outline: none;
        }
        
        summary.cursor-pointer::-webkit-details-marker {
            color: #0d6efd;
        }
        
        .table-responsive {
            scrollbar-width: thin;
        }
        
        .table-responsive::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        .table-responsive::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 3px;
        }
    </style>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>