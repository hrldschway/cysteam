<div>
    <!-- Bootstrap Modal for Loan Disbursement -->
    <div class="modal fade" id="loanDisbursementModal" tabindex="-1" role="dialog" 
        aria-labelledby="loanDisbursementModalTitle" aria-hidden="true" 
        wire:ignore.self x-data="{ show: @entangle('showModal') }"
        x-on:show.bs.modal.window="$event.target.id === 'loanDisbursementModal' && show"
        x-on:hidden.bs.modal.window="$event.target.id === 'loanDisbursementModal' && $wire.closeModal()"
        x-on:close.window="$event.target.id === 'loanDisbursementModal' && $('#loanDisbursementModal').modal('hide')">
        
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loanDisbursementModalTitle">Loan Disbursement Summary</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Amortization Schedule Warning -->
                    @if(!$hasAmortizationSchedule)
                        <div class="alert alert-warning mb-4">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Warning:</strong> This loan doesn't have an amortization schedule. Please generate an amortization schedule before releasing the loan.
                        </div>
                    @endif

                    <!-- Loan Details Section -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between">
                            <h5 class="font-weight-bold">Loan Details:</h5>
                        </div>
                        <table class="table table-bordered">
                            <tr>
                                <td width="40%">Borrower:</td>
                                <td class="font-weight-bold">{{ $loanDetails['borrower_name'] ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Loan Number:</td>
                                <td class="font-weight-bold">{{ $loanDetails['loan_number'] ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Approved Amount:</td>
                                <td class="font-weight-bold">@if(isset($loanDetails['approved_amount'])) @money($loanDetails['approved_amount'], 'PHP') @endif</td>
                            </tr>
                            <tr>
                                <td>Total Deductions:</td>
                                <td class="font-weight-bold text-danger">@money($totalDeductions + $totalSavings, 'PHP')</td>
                            </tr>
                            <tr>
                                <td>Net Proceeds:</td>
                                <td class="font-weight-bold text-success">@money($netProceeds, 'PHP')</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Deductions Section -->
                    @if(count($deductions) > 0)
                    <div class="mb-4">
                        <h5 class="font-weight-bold mb-3">Deductions:</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Type</th>
                                        <th>Name</th>
                                        <th class="text-right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deductions as $deduction)
                                    <tr>
                                        <td>{{ $deduction['type'] }}</td>
                                        <td>{{ $deduction['name'] }}</td>
                                        <td class="text-right">@money($deduction['amount'], 'PHP')</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Savings Section -->
                    @if(count($savingsDeductions) > 0 && config('modules.savings_accounts'))
                        <div class="mb-4">
                            <h5 class="font-weight-bold mb-3">Savings Account:</h5>
                            @if(count($availableSavingsAccounts) > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Type</th>
                                                <th>Amount</th>
                                                <th>Destination Account</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($savingsDeductions as $index => $saving)
                                            <tr>
                                                <td>{{ $saving['type'] }}</td>
                                                <td class="text-right">@money($saving['amount'], 'PHP')</td>
                                                <td>
                                                    <select class="form-control" 
                                                        wire:model="selectedSavingsAccounts.{{ $saving['id'] }}">
                                                        <option value="">-- Select Account --</option>
                                                        @foreach($availableSavingsAccounts as $account)
                                                        <option value="{{ $account['id'] }}">{{ $account['label'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @error('savings_account') <span class="text-danger">{{ $message }}</span> @enderror
                            @else
                                <div class="alert alert-warning">
                                    No active savings accounts found for this borrower. Please create a savings account first.
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Release Date Section -->
                    <div class="form-group">
                        <label for="release-datepicker" class="font-weight-bold">Release Date:</label>
                        <input wire:model="releaseDate" type="date" id="release-datepicker" 
                            class="form-control" min="{{ $minDate }}" max="{{ $maxDate }}">
                        @error('releaseDate') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" 
                            wire:click="releaseLoan"
                            {{ !$hasAmortizationSchedule ? 'disabled' : '' }}>
                        {{ !$hasAmortizationSchedule ? 'Amortization Schedule Missing' : 'Release Loan' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:load', function () {
        // Bootstrap modal handling with Livewire
        Livewire.on('showDisbursementModal', () => {
            $('#loanDisbursementModal').modal('show');
        });
        
        // Watch for showModal changes
        Livewire.hook('element.updated', (el, component) => {
            if (component.fingerprint.name === 'loan-disbursements.disbursement-modal') {
                if (component.data.showModal) {
                    $('#loanDisbursementModal').modal('show');
                } else {
                    $('#loanDisbursementModal').modal('hide');
                }
            }
        });
    });
</script>
@endpush
