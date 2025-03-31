<div>
    @if($showModal)
    <div class="modal fade show" id="createLoanModal" tabindex="-1" role="dialog" aria-labelledby="createLoanModalLabel" 
        style="display: block; padding-right: 17px;" aria-modal="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createLoanModalLabel">Create New Loan</h5>
                    <button type="button" class="close" wire:click="closeModal">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <form wire:submit.prevent="saveLoan">
                    <div class="modal-body">
                        <!-- Basic Loan Information -->
                        <div class="form-group row">
                            <div class="col-lg-6">
                                <label>Loan Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">₱</span></div>
                                    <input type="text" wire:model="amount" class="form-control @error('amount') is-invalid @enderror" placeholder="Enter loan amount">
                                </div>
                                @error('amount') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-lg-6">
                                <label>Terms (months) <span class="text-danger">*</span></label>
                                <input type="number" wire:model="terms" class="form-control @error('terms') is-invalid @enderror" placeholder="Enter terms in months">
                                @error('terms') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-lg-6">
                                <label>Repayment Frequency <span class="text-danger">*</span></label>
                                <select wire:model="repayment_frequency" class="form-control @error('repayment_frequency') is-invalid @enderror">
                                    <option value="">Select frequency</option>
                                    <option value="Daily">Daily</option>
                                    <option value="Weekly">Weekly</option>
                                    <option value="Bi-Monthly">Bi-Monthly</option>
                                    <option value="Monthly">Monthly</option>
                                </select>
                                @error('repayment_frequency') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-lg-6">
                                <label>Loan Type <span class="text-danger">*</span></label>
                                <select wire:model="loan_type" class="form-control @error('loan_type') is-invalid @enderror">
                                    <option value="">Select loan type</option>
                                    <option value="salary">Salary</option>
                                    <option value="sme">SME</option>
                                </select>
                                @error('loan_type') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Salary Loan Details -->
                        @if($loan_type === 'salary')
                        <div class="separator separator-dashed my-8"></div>
                        <h5 class="font-weight-bold mb-6">Salary Loan Details</h5>
                        <div class="form-group row">
                            <div class="col-lg-6">
                                <label>Employer Name <span class="text-danger">*</span></label>
                                <input type="text" wire:model="employer_name" class="form-control @error('employer_name') is-invalid @enderror" placeholder="Enter employer name">
                                @error('employer_name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-lg-6">
                                <label>Job Title <span class="text-danger">*</span></label>
                                <input type="text" wire:model="job_title" class="form-control @error('job_title') is-invalid @enderror" placeholder="Enter job title">
                                @error('job_title') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-lg-6">
                                <label>Employment Length <span class="text-danger">*</span></label>
                                <input type="text" wire:model="employment_length" class="form-control @error('employment_length') is-invalid @enderror" placeholder="e.g., 2 years">
                                @error('employment_length') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-lg-6">
                                <label>Monthly Income <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">₱</span></div>
                                    <input type="text" wire:model="monthly_income" class="form-control @error('monthly_income') is-invalid @enderror" placeholder="Enter monthly income">
                                </div>
                                @error('monthly_income') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        @endif

                        <!-- SME Loan Details -->
                        @if($loan_type === 'sme')
                        <div class="separator separator-dashed my-8"></div>
                        <h5 class="font-weight-bold mb-6">SME Loan Details</h5>
                        <div class="form-group row">
                            <div class="col-lg-6">
                                <label>Business Name <span class="text-danger">*</span></label>
                                <input type="text" wire:model="business_name" class="form-control @error('business_name') is-invalid @enderror" placeholder="Enter business name">
                                @error('business_name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-lg-6">
                                <label>Annual Income <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">₱</span></div>
                                    <input type="text" wire:model="annual_income" class="form-control @error('annual_income') is-invalid @enderror" placeholder="Enter annual income">
                                </div>
                                @error('annual_income') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-lg-6">
                                <label>Net Profit <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">₱</span></div>
                                    <input type="text" wire:model="net_profit" class="form-control @error('net_profit') is-invalid @enderror" placeholder="Enter net profit">
                                </div>
                                @error('net_profit') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Business Address <span class="text-danger">*</span></label>
                            <textarea wire:model="business_address" class="form-control @error('business_address') is-invalid @enderror" rows="3" placeholder="Enter business address"></textarea>
                            @error('business_address') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        @endif
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold" wire:click.prevent="closeModal">Cancel</button>
                        <button type="submit" class="btn btn-primary font-weight-bold">Create Loan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal-backdrop fade show"></div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Listen for the modal-opened event
        window.addEventListener('modal-opened', event => {
            console.log('Modal opened event received');
            
            // Hide spinners only but don't block other functionality
            let spinners = document.querySelectorAll('.spinner');
            spinners.forEach(el => {
                el.style.display = 'none';
            });
        });
        
        // Simplify the script to handle basic opening and closing
        Livewire.on('openCreateLoanModal', borrowerId => {
            console.log('openCreateLoanModal event received with borrowerId:', borrowerId);
        });
    });
</script>
@endpush
