<div>
    <!-- Deposit Modal -->
    <div wire:ignore.self class="modal fade" id="depositModal" tabindex="-1" role="dialog" aria-labelledby="depositModalLabel" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="depositModalLabel">Make a Deposit</h5>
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
                    @endif
                    
                    <form id="depositForm" wire:submit.prevent="makeDeposit">
                        <div class="form-group">
                            <label>Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₱</span>
                                </div>
                                <input type="number" step="0.01" min="1" class="form-control @error('amount') is-invalid @enderror" 
                                    wire:model.debounce.300ms="amount" placeholder="Enter deposit amount">
                            </div>
                            @error('amount') <div class="text-danger mt-2">{{ $message }}</div> @enderror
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
                    <button type="submit" form="depositForm" class="btn btn-primary font-weight-bold" 
                        @if(!isset($account)) disabled @endif>
                        <i class="la la-check-circle"></i> Process Deposit
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        window.addEventListener('livewire:load', function () {
            Livewire.on('openDepositModal', function() {
                $('#depositModal').modal('show');
            });
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            window.addEventListener('closeDepositModal', function() {
                $('#depositModal').modal('hide');
            });
            
            $('#depositModal').on('hidden.bs.modal', function () {
                @this.closeModal();
            });
        });
    </script>
    @endpush
</div>
