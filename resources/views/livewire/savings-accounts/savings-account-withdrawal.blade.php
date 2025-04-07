<div>
    <!-- Withdrawal Modal -->
    <div wire:ignore.self class="modal fade" id="withdrawalModal" tabindex="-1" role="dialog" aria-labelledby="withdrawalModalLabel" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="withdrawalModalLabel">Make a Withdrawal</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeModal">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    @if($account)
                    <div class="alert alert-light-info mb-5">
                        <div class="d-flex align-items-center">
                            <span class="symbol symbol-45 mr-5">
                                <span class="symbol-label bg-light-info">
                                    <i class="flaticon-piggy-bank text-info"></i>
                                </span>
                            </span>
                            <div class="d-flex flex-column flex-grow-1">
                                <span class="font-weight-bold mb-1">Account: {{ $account->account_number }}</span>
                                <span class="text-muted">Current Balance: <strong>@money($account->current_balance ?? 0, 'PHP')</strong></span>
                            </div>
                        </div>
                    </div>
                    
                    @if($isLoanRestricted)
                    <div class="alert alert-warning mb-5">
                        <div class="d-flex align-items-center">
                            <span class="svg-icon svg-icon-warning mr-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3" d="M12 22C13.6569 22 15 20.6569 15 19C15 17.3431 13.6569 16 12 16C10.3431 16 9 17.3431 9 19C9 20.6569 10.3431 22 12 22Z" fill="currentColor"></path>
                                    <path d="M19 15V18C19 18.6 18.6 19 18 19H6C5.4 19 5 18.6 5 18V15C6.1 15 7 14.1 7 13V10C7 7.6 8.7 5.6 11 5.1V3C11 2.4 11.4 2 12 2C12.6 2 13 2.4 13 3V5.1C15.3 5.6 17 7.6 17 10V13C17 14.1 17.9 15 19 15ZM11 10C11 9.4 11.4 9 12 9C12.6 9 13 8.6 13 8C13 7.4 12.6 7 12 7C10.3 7 9 8.3 9 10C9 10.6 9.4 11 10 11C10.6 11 11 10.6 11 10Z" fill="currentColor"></path>
                                </svg>
                            </span>
                            <div class="d-flex flex-column">
                                <span class="text-dark font-weight-bold">Withdrawal Restriction</span>
                                <span class="text-white">You have active loans. Maximum withdrawal is limited to 50% of your current balance.</span>
                                <span class="font-weight-bold text-danger mt-2">Maximum withdrawal: @money($maxWithdrawalAmount ?? 0, 'PHP')</span>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endif
                    
                    <form id="withdrawalForm" wire:submit.prevent="makeWithdrawal">
                        <div class="form-group">
                            <label>Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₱</span>
                                </div>
                                <input type="number" step="0.01" min="1" max="{{ $maxWithdrawalAmount }}" 
                                    class="form-control @error('amount') is-invalid @enderror" 
                                    wire:model.debounce.300ms="amount" placeholder="Enter withdrawal amount">
                            </div>
                            @error('amount') <div class="text-danger mt-2">{{ $message }}</div> @enderror
                            
                            @if($account)
                            <div class="text-muted mt-2">
                                <small>Available for withdrawal: <strong>@money($maxWithdrawalAmount ?? 0, 'PHP')</strong></small>
                            </div>
                            @endif
                        </div>
                        
                        <div class="form-group">
                            <label>Reference Number</label>
                            <input type="text" class="form-control" wire:model.defer="reference" 
                                placeholder="Optional reference number">
                        </div>
                        
                        <div class="form-group">
                            <label>Description</label>
                            <textarea class="form-control" wire:model.defer="description" 
                                placeholder="Optional description" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" wire:click="closeModal" data-dismiss="modal">Cancel</button>
                    <button type="submit" form="withdrawalForm" class="btn btn-danger font-weight-bold" 
                        @if(!isset($account) || $maxWithdrawalAmount <= 0) disabled @endif>
                        <i class="la la-money-bill"></i> Process Withdrawal
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        window.addEventListener('livewire:load', function () {
            Livewire.on('openWithdrawalModal', function() {
                $('#withdrawalModal').modal('show');
            });
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            window.addEventListener('closeWithdrawalModal', function() {
                $('#withdrawalModal').modal('hide');
            });
            
            $('#withdrawalModal').on('hidden.bs.modal', function () {
                @this.closeModal();
            });
        });
    </script>
    @endpush
</div>
