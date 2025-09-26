<div class="container-fluid py-0 disbursement-container">
    
    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-4" style="z-index: 10000; margin-top: 20px;">
        @if (session()->has('success'))
            <div class="toast show align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3000">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="toast show align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3000">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ session('error') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if (session()->has('info'))
            <div class="toast show align-items-center text-bg-info border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3000">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        {{ session('info') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if (session()->has('warning'))
            <div class="toast show align-items-center text-bg-warning border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3000">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        {{ session('warning') }}
                    </div>
                    <button type="button" class="btn-close btn-close-dark me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif
    </div>

    <div class="row">
        <!-- Left Column - Form -->
        <div class="col-lg-6 col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0 fw-bold text-primary">
                        <i class="fas fa-money-bill-wave me-2"></i>
                        Create Disbursement
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Partner Search -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Partner <span class="text-danger">*</span></label>
                        <div class="position-relative partner-search-container">
                            <div class="d-flex align-item-center">
                                <input type="text" @if ($selectedPartnerId) readonly data-title="{{ $partnerDetails['name'] }}" data-toggle="tooltip" @endif
                                    wire:model.debounce.300ms="partnerSearch" 
                                    class="form-control form-control-lg @error('selectedPartnerId') is-invalid @enderror"
                                    placeholder="Search for partner..."
                                    autocomplete="off"
                                    @if($isSelectingPartner) disabled @endif>

                                @if($selectedPartnerId && $showPartnerDetails)
                                    <button type="button" 
                                            wire:click="clearPartner" 
                                            class="ml-3 translate-middle-y me-3 btn btn-sm btn-light rounded-circle p-2 border-0 shadow-sm"
                                            style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"
                                            title="Clear selected partner">
                                        <i class="fas fa-times text-danger" style="font-size: 12px;"></i>
                                    </button>
                                @endif
                            </div>

                            @if(!$showPartnerDetails)
                                <div wire:loading wire:target="searchPartners" class="position-absolute top-50 end-0 translate-middle-y me-3">
                                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            @endif

                            <!-- Search Results Dropdown -->
                            <div wire:loading wire:target="selectPartner" class="col-md-12 mt-8">
                                <div class="w-100 d-flex justify-content-center align-items-center">
                                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                                    <span class="text-dark-75 text-xl">Selecting partner...</span>
                                </div>
                            </div>
                            <div wire:loading wire:target="partnerSearch" class="col-md-12 mt-8">
                                <div class="w-100 d-flex justify-content-center align-items-center">
                                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                                    <span class="text-dark-75 text-xl">Searching partner...</span>
                                </div>
                            </div>
                            @if(!empty($searchResults) && !$showPartnerDetails && !$isSelectingPartner)
                                <div wire:loading.remove wire:target="searchPartners, selectPartner, partnerSearch" class="position-absolute w-100 mt-1 bg-white border rounded-3 shadow-lg z-3" style="max-height: 300px; overflow-y: auto;">
                                    @foreach($searchResults as $index => $partner)
                                        <div class="dropdown-item-custom p-3 border-bottom cursor-pointer hover-bg-light position-relative" 
                                             wire:click="selectPartner({{ $index }})"
                                             style="cursor: pointer;"
                                             data-partner-id="{{ $partner['id'] }}"
                                             data-partner-type="{{ $partner['type'] }}">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="position-relative">
                                                    <div class="fw-semibold text-dark">
                                                        {{ $partner['name'] }}
                                                    </div>
                                                    @if($partner['tin'])
                                                        <small class="text-muted">TIN: {{ $partner['tin'] }}</small><br>
                                                    @endif
                                                    @if(isset($partner['has_transactions']))
                                                        @if($partner['has_transactions'])
                                                            <small class="text-success"><i class="fas fa-check-circle me-1"></i>Has outstanding transactions</small>
                                                        @else
                                                            <small class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i>No outstanding transactions</small>
                                                        @endif
                                                    @endif
                                                </div>
                                                <div class="text-end">
                                                    <div class="badge bg-primary">₱{{ number_format($partner['total_payable'], 2) }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Partner Selection Loading Dropdown -->
                            @if($isSelectingPartner)
                                <div class="position-absolute w-100 mt-1 bg-white border rounded-3 shadow-lg z-3">
                                    <div class="p-4 text-center">
                                        <div class="d-flex align-items-center justify-content-center mb-2">
                                            <div class="spinner-border spinner-border-sm text-primary me-2" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <span class="text-muted fw-semibold">Selecting partner...</span>
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Loading partner details and transactions
                                        </small>
                                    </div>
                                </div>
                            @endif

                            <!-- No Results Found Message -->
                            @if(empty($searchResults) && !empty($partnerSearch) && strlen($partnerSearch) >= 1 && !$showPartnerDetails)
                                <div wire:loading.remove wire:target="searchPartners" class="position-absolute w-100 mt-1 bg-white border rounded-3 shadow-lg z-3">
                                    <div class="p-4 text-center">
                                        <div class="text-muted mb-2">
                                            <i class="fas fa-search fa-2x mb-2 opacity-50"></i>
                                        </div>
                                        <div class="fw-semibold text-muted mb-1">No partners found</div>
                                        <small class="text-muted">
                                            No partners match your search query "<strong>{{ $partnerSearch }}</strong>"
                                        </small>
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                <i class="fas fa-lightbulb me-1"></i>
                                                Try searching with a different keyword or check the spelling
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @error('selectedPartnerId')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Partner Details -->
                    @if($showPartnerDetails)
                        <div class="partner-details-card mb-4">
                            <div class="card bg-light border-0">
                                <div class="card-body p-5">
                                    <h6 class="card-title mb-3 text-primary fw-bold">
                                        <i class="fas fa-user-tie me-2"></i>Partner Details
                                    </h6>
                                    <div class="row g-2">
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">Name</small>
                                            <div class="fw-semibold">{{ $partnerDetails['name'] ?? 'N/A' }}</div>
                                        </div>
                                        @if($partnerDetails['tin'])
                                            <div class="col-sm-6">
                                                <small class="text-muted d-block">TIN</small>
                                                <div class="fw-semibold">{{ $partnerDetails['tin'] }}</div>
                                            </div>
                                        @endif
                                        @if($partnerDetails['withholding_tax'])
                                            <div class="col-sm-6">
                                                <small class="text-muted d-block">Withholding Tax</small>
                                                <div class="fw-semibold">{{ $partnerDetails['withholding_tax'] }}</div>
                                            </div>
                                        @endif
                                        @if($partnerDetails['vat_type'])
                                            <div class="col-sm-6">
                                                <small class="text-muted d-block">VAT Type</small>
                                                <div class="fw-semibold">{{ $partnerDetails['vat_type'] }}</div>
                                            </div>
                                        @endif
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">Total Payable</small>
                                            <div class="fw-bold text-primary">@money($partnerDetails['total_payable'], 'PHP')</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Section -->
                        <div class="payment-section">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="card-title mb-0 fw-bold">
                                        <i class="fas fa-credit-card me-2"></i>Payment Details
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <!-- Selected Amount Display -->
                                    <div class="mb-4">
                                        <div class="alert alert-info border-0" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(29, 78, 216, 0.05) 100%);">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div>
                                                    <label class="form-label fw-semibold mb-1 text-primary">Total Selected Amount</label>
                                                    <div class="h3 mb-0 text-primary fw-bold" wire:loading.class="opacity-50" wire:target="selectedPayableTransactions">
                                                        ₱{{ number_format($totalPayable ?: 0, 2) }}
                                                    </div>
                                                </div>
                                                <div class="text-primary opacity-75">
                                                    @if(count($selectedPayableTransactions) > 0)
                                                        <small class="fw-semibold">{{ count($selectedPayableTransactions) }} transaction(s) selected</small>
                                                    @else
                                                        <small class="fw-semibold">No transactions selected</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Disburse Date -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Disburse Date <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               wire:model="disburseAt" 
                                               class="form-control datepicker w-100 @error('disburseAt') is-invalid @enderror"
                                               placeholder="mm/dd/yyyy">
                                        @error('disburseAt')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Amount -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Amount <span class="text-danger">*</span>
                                            <small class="text-muted fw-normal">(Auto-calculated from selections)</small>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" 
                                                   wire:model="amount" 
                                                   class="form-control @error('amount') is-invalid @enderror"
                                                   placeholder="0.00"
                                                   step="0.01"
                                                   min="0.01"
                                                   wire:loading.attr="readonly" 
                                                   wire:target="selectedPayableTransactions">
                                            @error('amount')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-text text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            This amount automatically updates based on your selected transactions
                                        </div>
                                    </div>

                                    <!-- Mode of Payment -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Mode of Payment <span class="text-danger">*</span></label>
                                        <select wire:model="modeOfPayment" class="form-select @error('modeOfPayment') is-invalid @enderror">
                                            <option value="Cash">Cash</option>
                                            <option value="Check">Check</option>
                                            <option value="Online">Online</option>
                                        </select>
                                        @error('modeOfPayment')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Bank Details (Show only for Check) -->
                                    @if($showBankFields)
                                        <div class="bank-fields mb-3">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Bank Name <span class="text-danger">*</span></label>
                                                    <input type="text" 
                                                           wire:model="bankName" 
                                                           class="form-control @error('bankName') is-invalid @enderror"
                                                           placeholder="Enter bank name">
                                                    @error('bankName')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Check Number <span class="text-danger">*</span></label>
                                                    <input type="text" 
                                                           wire:model="checkNumber" 
                                                           class="form-control @error('checkNumber') is-invalid @enderror"
                                                           placeholder="Enter check number">
                                                    @error('checkNumber')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Additional Details -->
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Particulars</label>
                                            <input type="text" 
                                                   wire:model="particulars" 
                                                   class="form-control @error('particulars') is-invalid @enderror"
                                                   placeholder="Enter particulars">
                                            @error('particulars')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Reference</label>
                                            <input type="text" 
                                                   wire:model="reference" 
                                                   class="form-control @error('reference') is-invalid @enderror"
                                                   placeholder="Enter reference">
                                            @error('reference')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Remarks -->
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Remarks</label>
                                        <textarea wire:model="remarks" 
                                                  class="form-control @error('remarks') is-invalid @enderror"
                                                  rows="3"
                                                  placeholder="Enter any additional remarks..."></textarea>
                                        @error('remarks')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="w-100 d-flex justify-content-end">
                                        <button type="button" 
                                                wire:click="createDisbursement"
                                                wire:loading.attr="disabled"
                                                wire:target="createDisbursement"
                                                class="btn btn-primary btn-lg fw-semibold"
                                                {{ $isSubmitting || empty($selectedPayableTransactions) ? 'disabled' : '' }}>
                                            <span wire:loading wire:target="createDisbursement">
                                                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                                Processing Disbursement...
                                            </span>
                                            <span wire:loading.remove wire:target="createDisbursement">
                                                @if($isSubmitting)
                                                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                                    Creating Disbursement...
                                                @else
                                                    <i class="fas fa-paper-plane me-2"></i>
                                                    Create Disbursement
                                                @endif
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Payable Transactions -->
        @if($showPartnerDetails)
            <div class="col-lg-6 col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pb-0">
                        <h5 class="card-title mb-0 fw-bold text-primary">
                            <i class="fas fa-list-check me-2"></i>
                            Payable Transactions
                        </h5>
                        <small class="text-muted">Select transactions to pay</small>
                    </div>
                    <div class="card-body">
                        <!-- Loading state for transactions -->
                        <div wire:loading wire:target="selectPartner" class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading partner data...</span>
                            </div>
                            <div class="mt-2 text-muted">Loading partner details and transactions...</div>
                        </div>
                        
                        @if(!empty($payableTransactions))
                            <div class="payable-transactions-list" wire:loading.remove wire:target="selectPartner">
                                @foreach($payableTransactions as $transaction)
                                    <div class="transaction-item p-3 border rounded mb-2 {{ in_array($transaction['id'], $selectedPayableTransactions) ? 'selected border-success bg-success bg-opacity-10' : 'border-light' }} hover-shadow-sm transition-all" 
                                         style="cursor: pointer; transition: all 0.2s ease-in-out;"
                                         wire:loading.class="opacity-75" wire:target="selectedPayableTransactions">
                                        <div class="form-check d-flex align-items-center">
                                            <input class="form-check-input transaction-checkbox" 
                                                   type="checkbox" 
                                                   wire:model.live="selectedPayableTransactions" 
                                                   value="{{ $transaction['id'] }}"
                                                   id="transaction_{{ $transaction['id'] }}"
                                                   wire:loading.attr="disabled">
                                            <label class="form-check-label w-100 mb-0 ml-3" for="transaction_{{ $transaction['id'] }}">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex align-items-center justify-content-between">
                                                            <div class="fw-bold text-dark mb-0" style="font-size: 1rem;">
                                                                {{ $this->getParticular($transaction) }}
                                                            </div>
                                                            <div class="text-success fw-bold mb-0" style="font-size: 1rem;">
                                                                ₱{{ number_format($transaction['balance'], 2) }}
                                                            </div>
                                                        </div>
                                                        @if(isset($transaction['due_date_at']) && $transaction['due_date_at'])
                                                            <div class="d-flex align-items-center justify-content-between mt-1">
                                                                <small class="text-muted" style="font-size: 0.75rem;">
                                                                    <i class="fas fa-calendar-alt me-1"></i>
                                                                    Due: {{ \Carbon\Carbon::parse($transaction['due_date_at'])->format('M d, Y') }}
                                                                </small>
                                                                @if(in_array($transaction['id'], $selectedPayableTransactions))
                                                                    <span class="badge selected-badge">
                                                                        <i class="fas fa-check-circle me-1"></i>Selected
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        @else
                                                            @if(in_array($transaction['id'], $selectedPayableTransactions))
                                                                <div class="d-flex justify-content-end mt-1">
                                                                    <span class="badge selected-badge">
                                                                        <i class="fas fa-check-circle me-1"></i>Selected
                                                                    </span>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            @error('selectedPayableTransactions')
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        {{ $message }}
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @enderror
                        @else
                            <div class="text-center py-5" wire:loading.remove wire:target="selectPartner">
                                <i class="fas fa-inbox fa-lg text-muted mb-3"></i>
                                <p class="text-muted">No payable transactions found for this partner.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
.disbursement-container {
    padding: 1rem 0;
}

.card {
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    transition: all 0.2s ease;
}

.dropdown-item-custom {
    transition: all 0.2s ease;
    cursor: pointer;
}

.dropdown-item-custom:hover,
.hover-bg-light:hover {
    background-color: #f8f9fa !important;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.btn-primary {
    border-radius: 8px;
    padding: 10px 20px;
    transition: all 0.2s ease;
}

.btn-primary:hover {
    transform: translateY(-1px);
}

.transaction-item {
    transition: all 0.2s ease-in-out;
    cursor: pointer;
    border: 1px solid #e9ecef;
    background: #ffffff;
    min-height: auto;
}

.transaction-item:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    border-color: #dee2e6;
}

.transaction-item.selected {
    border-color: #198754 !important;
    background: rgba(25, 135, 84, 0.05) !important;
    box-shadow: 0 2px 8px rgba(25, 135, 84, 0.15);
}

.transition-all {
    transition: all 0.2s ease-in-out;
}

.hover-shadow-sm:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.partner-details-card .card {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.z-3 {
    z-index: 1030;
}

.text-primary {
    color: #667eea !important;
}

.bg-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.border-primary {
    border-color: #667eea !important;
}

.transaction-checkbox {
    width: 1.25rem !important;
    height: 1.25rem !important;
    margin-right: 1rem !important;
    border-radius: 4px;
    border: 2px solid #dee2e6;
    transition: all 0.2s ease-in-out;
}

.transaction-checkbox:checked {
    background-color: #667eea !important;
    border-color: #667eea !important;
    transform: scale(1.05);
}

.transaction-checkbox:hover {
    border-color: #667eea;
    box-shadow: 0 0 0 0.1rem rgba(102, 126, 234, 0.25);
}

.selected-badge {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
    color: white !important;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.35rem 0.65rem;
    border-radius: 12px;
    border: none;
    box-shadow: 0 2px 6px rgba(40, 167, 69, 0.3);
    text-transform: none;
    letter-spacing: 0.5px;
    transition: all 0.2s ease-in-out;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}

.selected-badge:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(40, 167, 69, 0.4);
}

.selected-badge i {
    font-size: 0.8rem;
    opacity: 0.9;
}

/* Amount field animation */
input[wire\:model="amount"] {
    transition: all 0.3s ease-in-out;
}

input[wire\:model="amount"]:focus {
    transform: scale(1.02);
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
}

/* Subtle highlight when amount updates */
.amount-updated {
    animation: highlightAmount 0.6s ease-in-out;
}

@keyframes highlightAmount {
    0% { background-color: rgba(102, 126, 234, 0.1); }
    50% { background-color: rgba(102, 126, 234, 0.2); }
    100% { background-color: transparent; }
}

/* Toast Styling */
.toast-container {
    z-index: 10000 !important;
    top: 20px !important;
    right: 20px !important;
}

.toast {
    min-width: 350px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    border-radius: 8px;
    backdrop-filter: blur(10px);
    margin-bottom: 0.75rem;
}

.toast.show {
    animation: slideInRight 0.3s ease-out;
}

.toast-body {
    padding: 1rem;
    font-weight: 500;
}

.toast .btn-close {
    padding: 0.5rem;
}

/* Toast animations */
@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Enhanced toast colors */
.text-bg-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
}

.text-bg-danger {
    background: linear-gradient(135deg, #dc3545 0%, #e91e63 100%) !important;
}

.text-bg-info {
    background: linear-gradient(135deg, #17a2b8 0%, #007bff 100%) !important;
}

.text-bg-warning {
    background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%) !important;
    color: #212529 !important;
}

@media (max-width: 768px) {
    .disbursement-container {
        padding: 1rem 0;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .toast {
        min-width: 300px;
        margin: 0 1rem 0.75rem 0;
    }
    
    .toast-container {
        padding: 1rem !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all toast messages
    var toastElList = [].slice.call(document.querySelectorAll('.toast'))
    var toastList = toastElList.map(function (toastEl) {
        return new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 3000 // 3 seconds for all toasts
        })
    });
    
    // Show all toasts
    toastList.forEach(function(toast) {
        toast.show();
    });
});

// Listen for Livewire events to show toasts dynamically
document.addEventListener('livewire:load', function () {
    Livewire.on('showToast', function (type, message) {
        showToast(type, message);
    });
});

function showToast(type, message) {
    const toastContainer = document.querySelector('.toast-container');
    const iconMap = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle', 
        info: 'fas fa-info-circle',
        warning: 'fas fa-exclamation-triangle'
    };
    
    const bgMap = {
        success: 'text-bg-success',
        error: 'text-bg-danger',
        info: 'text-bg-info', 
        warning: 'text-bg-warning'
    };
    
    const closeButtonClass = type === 'warning' ? 'btn-close-dark' : 'btn-close-white';
    const delay = 3000; // 3 seconds for all toast types
    
    const toastHtml = `
        <div class="toast align-items-center ${bgMap[type]} border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="${delay}">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center">
                    <i class="${iconMap[type]} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close ${closeButtonClass} me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    const newToast = toastContainer.lastElementChild;
    const toast = new bootstrap.Toast(newToast, {
        autohide: true,
        delay: 3000 // 3 seconds
    });
    toast.show();
    
    // Remove the toast element after it's hidden
    newToast.addEventListener('hidden.bs.toast', function() {
        newToast.remove();
    });
}
</script>