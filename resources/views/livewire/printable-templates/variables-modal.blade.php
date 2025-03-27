<div style="z-index: 9999;">
    <!-- Deposit Modal -->
    <div wire:ignore.self class="modal fade" id="variableModal" tabindex="-1" role="dialog" aria-labelledby="variableModalLabel" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="variableModalLabel">Variables</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeModal()">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="w-100 d-flex flex-col">
                        <div class="mb-3 pb-3 border-b border-muted">
                            <span class="font-weight-bold">
                                1. <u>$name</u>&nbsp;
                            </span>
                            <span class="">
                                - The full legal name of the loan borrower.
                            </span>
                        </div>
                        <div class="mb-3 pb-3 border-b border-muted">
                            <span class="font-weight-bold">
                                2. <u>$loanNumber</u>&nbsp;
                            </span>
                            <span class="">
                                - The unique identification number assigned to the loan.
                            </span>
                        </div>
                        <div class="mb-3 pb-3 border-b border-muted">
                            <span class="font-weight-bold">
                                3. <u>$loanAmount</u>&nbsp;
                            </span>
                            <span class="">
                                - The total principal amount of the loan, displayed in PHP currency format.
                            </span>
                        </div>
                        <div class="mb-3 pb-3 border-b border-muted">
                            <span class="font-weight-bold">
                                4. <u>$date</u>&nbsp;
                            </span>
                            <span class="">
                                - The system's current date, representing the date the document was generated.
                            </span>
                        </div>
                        <div class="mb-3 pb-3 border-b border-muted">
                            <span class="font-weight-bold">
                                5. <u>$firstDueDate</u>&nbsp;
                            </span>
                            <span class="">
                                - The scheduled date for the borrower's initial loan repayment.
                            </span>
                        </div>
                        <div class="mb-3 pb-3 border-b border-muted">
                            <span class="font-weight-bold">
                                6. <u>$maturityDate</u>&nbsp;
                            </span>
                            <span class="">
                                - The final scheduled date for the complete repayment of the loan.
                            </span>
                        </div>
                        <div class="mb-3 pb-3 border-b border-muted">
                            <span class="font-weight-bold">
                                7. <u>$company</u>&nbsp;
                            </span>
                            <span class="">
                                - The official registered company name of the loan borrower (if applicable).
                            </span>
                        </div>
                        <div class="mb-3 pb-3 border-b border-muted">
                            <span class="font-weight-bold">
                                8. <u>$businessName</u>&nbsp;
                            </span>
                            <span class="">
                                - The legal business name of the lending company/institution.
                            </span>
                        </div>
                        <div class="mb-3 pb-3 border-b border-muted">
                            <span class="font-weight-bold">
                                9. <u>$address</u>&nbsp;
                            </span>
                            <span class="">
                                - The complete physical address of the loan borrower.
                            </span>
                        </div>
                        <div class="mb-3 pb-3 border-b border-muted">
                            <span class="font-weight-bold">
                                10. <u>$manager</u>&nbsp;
                            </span>
                            <span class="">
                                - The full name of the authorized manager or representative of the lending company.
                            </span>
                        </div>
                        <div class="mb-3 pb-3 border-b border-muted">
                            <span class="font-weight-bold">
                                11. <u>$amount</u>&nbsp;
                            </span>
                            <span class="">
                                - The total principal loan amount expressed in words, followed by the numerical amount in PHP currency format within parentheses.
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        window.addEventListener('livewire:load', function () {
            Livewire.on('openVariableModal', function() {
                $('#variableModal').modal('show');
            });
        });
    </script>
    @endpush
</div>
