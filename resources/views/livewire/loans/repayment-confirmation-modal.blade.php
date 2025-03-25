<!-- Payment Confirmation Modal -->
<div class="modal fade" id="paymentConfirmationModal" tabindex="-1" aria-labelledby="paymentConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="paymentConfirmationModalLabel">
                    <i class="fa fa-check-circle text-primary me-2"></i>Confirm Payment
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <h6 class="border-bottom pb-2">Payment Summary</h6>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p><strong>Loan #:</strong> {{ $selectedLoan->loan_number ?? 'N/A' }}</p>
                            <p><strong>Borrower:</strong> {{ $selectedLoan->borrower->customer->name ?? 'N/A' }}</p>
                            <p><strong>Payment Method:</strong> {{ ucfirst($payment_method) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Total Amount:</strong> ₱{{ number_format($amount, 2) }}</p>
                            <p><strong>Payment Date:</strong> {{ \Carbon\Carbon::parse($payment_date)->format('M d, Y') }}</p>
                            <p><strong>Reference #:</strong> {{ $reference_number ?: 'Not provided' }}</p>
                        </div>
                    </div>

                    @if(!empty($paymentDistribution))
                        <h6 class="border-bottom pb-2 mt-4">Transaction Details</h6>
                        <div class="table-responsive mt-3">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Due Date</th>
                                        <th>Principal</th>
                                        <th>Interest</th>
                                        <th>VAT</th>
                                        <th>Penalty</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($collectionTransactions as $transaction)
                                        @if(isset($paymentDistribution[$transaction['id']]))
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($transaction['due_date_at'])->format('M d, Y') }}</td>
                                                <td>₱{{ number_format($paymentDistribution[$transaction['id']]['principal'] ?? 0, 2) }}</td>
                                                <td>₱{{ number_format($paymentDistribution[$transaction['id']]['interest'] ?? 0, 2) }}</td>
                                                <td>₱{{ number_format($paymentDistribution[$transaction['id']]['vat'] ?? 0, 2) }}</td>
                                                <td>₱{{ number_format($paymentDistribution[$transaction['id']]['penalty'] ?? 0, 2) }}</td>
                                                <td class="text-end fw-bold">₱{{ number_format($paymentDistribution[$transaction['id']]['total'] ?? 0, 2) }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="5" class="text-end">Total Payment:</th>
                                        <th class="text-end">₱{{ number_format(collect($paymentDistribution)->sum(function($item) { return $item['total'] ?? 0; }), 2) }}</th>
                                    </tr>
                                    @if($excessAmount > 0)
                                        <tr>
                                            <th colspan="5" class="text-end {{ $depositExcessToSavings ? 'text-success' : 'text-warning' }}">
                                                {{ $depositExcessToSavings ? 'Deposit to Savings:' : 'Excess Amount:' }}
                                            </th>
                                            <th class="text-end {{ $depositExcessToSavings ? 'text-success' : 'text-warning' }}">
                                                ₱{{ number_format($excessAmount, 2) }}
                                            </th>
                                        </tr>
                                    @endif
                                </tfoot>
                            </table>
                        </div>
                        
                        @if($excessAmount > 0 && $depositExcessToSavings)
                            <div class="alert alert-success mt-2">
                                <i class="fa fa-info-circle me-2"></i>
                                Excess amount will be deposited to savings account: 
                                @foreach($savingsAccounts as $account)
                                    @if($account['id'] == $selectedSavingsAccountId)
                                        <strong>{{ $account['account_number'] }}</strong>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cancelPayment()" id="cancelPaymentBtn">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmPaymentBtn" onclick="confirmPayment()" 
                    wire:loading.attr="disabled" 
                    wire:target="makeRepayment">
                    <span wire:loading.remove wire:target="makeRepayment">
                        <i class="fa fa-check me-1"></i> Confirm Payment
                    </span>
                    <span wire:loading wire:target="makeRepayment">
                        <span class="spinner-border spinner-border-sm me-1" role="status"></span> Processing...
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Processing Modal -->
<div class="modal fade" id="processingModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="processingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status">
                    <span class="visually-hidden"></span>
                </div>
                <h5 id="processingModalLabel">Processing Payment</h5>
                <p class="text-muted">Please wait while we process your payment...</p>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modal-specific CSS */
    .modal {
        z-index: 1055 !important;
    }
    
    .modal-backdrop {
        z-index: 1050 !important;
    }
    
    #processingModal {
        z-index: 1060 !important;
    }
</style>

<script>
    // Function to show payment confirmation modal
    function showPaymentConfirmation() {
        // First clean up any existing modal artifacts
        cleanupModalArtifacts();
        
        // Then show the confirmation modal
        var confirmModal = document.getElementById('paymentConfirmationModal');
        var bsModal = new bootstrap.Modal(confirmModal);
        bsModal.show();
    }
    
    // Function to confirm payment
    function confirmPayment() {
        // Disable confirm button to prevent multiple submissions
        document.getElementById('confirmPaymentBtn').disabled = true;
        
        try {
            // Hide the confirmation modal - use a more compatible approach
            var confirmModal = document.getElementById('paymentConfirmationModal');
            hideModal(confirmModal);
            
            // Show the processing modal
            var processingModal = document.getElementById('processingModal');
            var bsProcessingModal = new bootstrap.Modal(processingModal, {
                backdrop: 'static',
                keyboard: false
            });
            bsProcessingModal.show();
            
            // Submit the payment via Livewire
            Livewire.emit('confirmPayment');
        } 
        catch (error) {
            console.error('Error during payment confirmation:', error);
            alert('There was an error processing your request. Please try again.');
            
            // Re-enable the button in case of error
            document.getElementById('confirmPaymentBtn').disabled = false;
            
            // Clean up any modal artifacts
            cleanupModalArtifacts();
        }
    }
    
    // Helper function to hide a modal that works across Bootstrap versions
    function hideModal(modalElement) {
        // Try multiple approaches to hide the modal
        try {
            // First try Bootstrap 5 approach
            if (typeof bootstrap !== 'undefined' && typeof bootstrap.Modal !== 'undefined' && typeof bootstrap.Modal.getInstance === 'function') {
                var modalInstance = bootstrap.Modal.getInstance(modalElement);
                if (modalInstance) {
                    modalInstance.hide();
                    return;
                }
            }
            
            // If that didn't work, try jQuery approach (Bootstrap 4)
            if (typeof $ !== 'undefined' && typeof $.fn.modal !== 'undefined') {
                $(modalElement).modal('hide');
                return;
            }
            
            // Last resort: manual approach
            modalElement.classList.remove('show');
            modalElement.setAttribute('aria-hidden', 'true');
            modalElement.style.display = 'none';
            
            // Remove backdrop manually
            var backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(function(backdrop) {
                backdrop.remove();
            });
            
            // Reset body
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        } catch (e) {
            console.error('Error hiding modal:', e);
        }
    }
    
    // Function to clean up modal artifacts
    function cleanupModalArtifacts() {
        // Remove any lingering backdrops
        document.querySelectorAll('.modal-backdrop').forEach(function(backdrop) {
            backdrop.remove();
        });
        
        // Reset body classes and styles that Bootstrap modals add
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
        // Hide any open modals
        document.querySelectorAll('.modal.show').forEach(function(modal) {
            hideModal(modal);
        });
    }
    
    // Fixed function to handle payment cancellation that works across Bootstrap versions
    function cancelPayment() {
		console.log('Canceling payment out...');
        try {
            // Remove debug alert
            // alert(1); - removing this debug code
			console.log('Canceling payment...');
            $('#paymentConfirmationModal').modal('hide');
            // Get modal element
            var modalElement = document.getElementById('paymentConfirmationModal');
            
            // Try multiple methods to close the modal
            
            // Method 1: Use jQuery if available (most reliable for Bootstrap 4)
            if (typeof $ !== 'undefined') {
                $('#paymentConfirmationModal').modal('hide');
                setTimeout(function() {
                    cleanupModalArtifacts();
                }, 300);
                return;
            }
            
            // Method 2: For Bootstrap 5, but using a safer approach
            if (typeof bootstrap !== 'undefined') {
                // Some Bootstrap 5 versions use Modal.getInstance, others don't
                try {
                    var bsModal = bootstrap.Modal.getInstance(modalElement);
                    if (bsModal) {
                        bsModal.hide();
                        setTimeout(function() {
                            cleanupModalArtifacts();
                        }, 300);
                        return;
                    }
                } catch (e) {
                    console.log('Bootstrap Modal.getInstance not available');
                }
            }
            
            // Method 3: Direct DOM manipulation as last resort
            modalElement.classList.remove('show');
            modalElement.style.display = 'none';
            modalElement.setAttribute('aria-hidden', 'true');
            
            // Remove modal backdrop elements safely
            document.querySelectorAll('.modal-backdrop').forEach(function(backdrop) {
                backdrop.remove();
            });
            
            // Reset body styles
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
            
            // Cleanup any remaining artifacts
            cleanupModalArtifacts();
            
        } catch (error) {
            console.error('Error canceling payment:', error);
            
            // Last resort brute force approach
            document.querySelectorAll('.modal-backdrop').forEach(function(el) {
                el.remove();
            });
            document.body.classList.remove('modal-open');
            document.body.style.overflow = 'auto';
        }
    }
    
    // Initialize when included
    document.addEventListener('DOMContentLoaded', function() {
        // Clean up any existing modal artifacts
        cleanupModalArtifacts();
        
        // Remove Bootstrap's built-in handler and use our custom one instead
        var cancelBtn = document.getElementById('cancelPaymentBtn');
        if (cancelBtn) {
            cancelBtn.removeAttribute('data-bs-dismiss');
        }
    });

    // Listen for Livewire events
    document.addEventListener('livewire:load', function() {
        // When payment processing is complete
        Livewire.on('paymentProcessed', function() {
            cleanupModalArtifacts();
        });
    });

    // Add emergency escape key handler
    document.addEventListener('keydown', function(event) {
        // If Escape key is pressed and we're not in a processing modal
        if (event.key === 'Escape') {
            var processingModal = document.getElementById('processingModal');
            if (!processingModal || !processingModal.classList.contains('show')) {
                cleanupModalArtifacts();
            }
        }
    });
</script>
