<div>
    <form wire:submit.prevent="submit">
        <div class="modal-header">
            <h5 class="modal-title">Fund Transaction</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="$emit('closeModal')">
                <i aria-hidden="true" class="ki ki-close"></i>
            </button>
        </div>

        <div class="modal-body">
            <div class="form-group">
                <label for="loan_fund_id" class="font-weight-bolder">Loan Fund</label>
                <select wire:model="loan_fund_id" id="loan_fund_id" class="form-control @error('loan_fund_id') is-invalid @enderror">
                    <option value="">Select a Loan Fund</option>
                    @foreach($loanFunds as $fund)
                        <option value="{{ $fund->id }}">{{ $fund->name }} (@money($fund->available_amount, 'PHP') Available)</option>
                    @endforeach
                </select>
                @error('loan_fund_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="loan_search" class="font-weight-bolder">Associated Loan (Optional)</label>
                
                @if($selectedLoan)
                <div class="card card-custom gutter-b">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Loan #{{ $selectedLoan->loan_number }}</strong> - {{ $selectedLoan->borrower->customer->name }}
                                <div class="text-muted small">@money($selectedLoan->amount, 'PHP')</div>
                            </div>
                            <button type="button" class="btn btn-sm btn-light-danger" wire:click="clearSelectedLoan">
                                <i class="fa fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @else
                <div class="input-group">
                    <input 
                        type="text" 
                        wire:model.debounce.300ms="loanSearch" 
                        class="form-control @error('loan_id') is-invalid @enderror" 
                        placeholder="Search by loan # or customer name"
                    >
                    @if($loanSearch)
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="button" wire:click="$set('loanSearch', '')">
                                <i class="fa fa-times"></i>
                            </button>
                        </div>
                    @endif
                </div>
                @endif

                <input type="hidden" wire:model="loan_id">
                
                @if($loans && count($loans) > 0 && !$selectedLoan)
                <div class="position-relative">
                    <div class="position-absolute bg-white shadow-lg rounded w-100 mt-1 py-2 z-index-3" style="max-height: 200px; overflow-y: auto; z-index: 1000;">
                        @foreach($loans as $loan)
                            <div class="px-3 py-2 border-bottom cursor-pointer hover-bg-light-primary" wire:click="selectLoan({{ $loan->id }})">
                                <strong>Loan #{{ $loan->loan_number }}</strong> - {{ $loan->borrower->customer->name }}
                                <div class="text-muted small">@money($loan->amount, 'PHP')</div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @elseif($loanSearch && strlen($loanSearch) >= 2 && count($loans) == 0)
                <div class="text-muted mt-2">
                    No loans found matching "{{ $loanSearch }}"
                </div>
                @endif
                
                <small class="form-text text-muted">Link this transaction to a loan for better tracking (optional)</small>
                @error('loan_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex form-group">
                <label class="checkbox checkbox-square">
                    <input wire:model="isUpdateTotalAmount" type="checkbox" name="Checkboxes13_1">
                    <span class="mr-2"></span>Update total amount</label>
            </div>

            <div class="form-group">
                <label class="font-weight-bolder">Transaction Type</label>
                <div class="radio-inline">
                    <label class="radio">
                        <input type="radio" wire:model="type" value="credit" name="type">
                        <span></span>Credit (Deposit)
                    </label>
                    <label class="radio">
                        <input type="radio" wire:model="type" value="debit" name="type">
                        <span></span>Debit (Withdrawal)
                    </label>
                </div>
                @error('type')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="amount" class="font-weight-bolder">Amount</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">PHP</span>
                    </div>
                    <input wire:model="amount" type="text" id="amount" class="form-control @error('amount') is-invalid @enderror text-right" step="0.01" min="0.01">
                </div>
                @error('amount')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description" class="font-weight-bolder">Description</label>
                <input wire:model="description" type="text" id="description" class="form-control @error('description') is-invalid @enderror" placeholder="Enter transaction description">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-light-primary" wire:click="$emit('closeModal')">Cancel</button>
            <button type="submit" class="btn btn-primary">
                <span wire:loading wire:target="submit" class="spinner spinner-white mr-2"></span>
                Complete Transaction
            </button>
        </div>
    </form>
</div>
