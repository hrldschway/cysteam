<div>
    <div class="modal-header bg-primary">
        <h5 class="modal-title text-white">Income-to-Payment Ratio Details</h5>
        <button type="button" class="close text-white" wire:click="$emit('closeModal')">
            <span>&times;</span>
        </button>
    </div>

    <div class="modal-body">
        <div class="row mb-4">
            <div class="col-12">
                <h4 class="font-weight-bold">{{ $borrowerApplication->loan->borrower->customer->name }}</h4>
                @if($borrowerApplication->loan->borrower->customer->company)
                    <p class="text-muted">{{ $borrowerApplication->loan->borrower->customer->company }}</p>
                @endif
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card card-custom mb-5">
                    <div class="card-header">
                        <div class="card-title">
                            <h4 class="card-label">
                                Ratio Assessment
                                <span class="badge badge-{{ $ratioAssessment['class'] }} ml-2">
                                    {{ explode(' ', $ratioAssessment['description'])[1] ?? '' }}
                                </span>
                            </h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="mb-4">{{ $ratioAssessment['tooltip'] }}</p>

                        @if($incomeDetails)
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <th class="bg-light" width="40%">Monthly Income</th>
                                                    <td>@money($incomeDetails['income'], 'PHP')</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Monthly Payment</th>
                                                    <td>@money($incomeDetails['payment'], 'PHP')</td>
                                                </tr>
                                                <tr>
                                                    <th class="bg-light">Income-to-Payment Ratio</th>
                                                    <td>
                                                        <span class="font-weight-bold">{{ number_format($incomeDetails['ratio'], 2) }}</span>
                                                        @if($incomeDetails['ratio'] > 20)
                                                            <i class="la la-exclamation-circle text-info ml-2" data-toggle="tooltip" title="This ratio is unusually high and may need review."></i>
                                                        @endif
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    @if($incomeDetails['ratio'] > 20)
                                        <div class="alert alert-info mt-4">
                                            <i class="la la-exclamation-circle mr-2"></i>
                                            <strong>Notice:</strong> This ratio is unusually high. Please verify the income and payment information for accuracy.
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="col-md-5">
                                    <div class="card card-custom card-stretch">
                                        <div class="card-header">
                                            <div class="card-title">
                                                <h5 class="card-label font-weight-bold">Ratio Reference Guide</h5>
                                            </div>
                                        </div>
                                        <div class="card-body p-0">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    Excellent (3.5+)
                                                    <span class="badge badge-success badge-pill">Very Low Risk</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    Good (2.5 - 3.49)
                                                    <span class="badge badge-success badge-pill">Low Risk</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    Moderate (1.5 - 2.49)
                                                    <span class="badge badge-warning badge-pill">Moderate Risk</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    Poor (Below 1.5)
                                                    <span class="badge badge-danger badge-pill">High Risk</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card card-custom">
                                        <div class="card-header">
                                            <div class="card-title">
                                                <h5 class="card-label font-weight-bold">What This Means</h5>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <p>The Income-to-Payment ratio is a crucial metric that helps assess a borrower's ability to repay a loan. It compares the borrower's monthly income to their expected monthly loan payment.</p>
                                            
                                            @if($incomeDetails['ratio'] >= 3.5)
                                                <p class="mb-0 text-success">With a ratio of <strong>{{ number_format($incomeDetails['ratio'], 2) }}</strong>, this borrower has <strong>excellent repayment capacity</strong> with significant financial cushion for unexpected expenses.</p>
                                            @elseif($incomeDetails['ratio'] >= 2.5)
                                                <p class="mb-0 text-success">With a ratio of <strong>{{ number_format($incomeDetails['ratio'], 2) }}</strong>, this borrower has <strong>good repayment capacity</strong> with adequate financial cushion for most situations.</p>
                                            @elseif($incomeDetails['ratio'] >= 1.5)
                                                <p class="mb-0 text-warning">With a ratio of <strong>{{ number_format($incomeDetails['ratio'], 2) }}</strong>, this borrower has <strong>moderate repayment capacity</strong> but limited financial flexibility for unexpected expenses.</p>
                                            @else
                                                <p class="mb-0 text-danger">With a ratio of <strong>{{ number_format($incomeDetails['ratio'], 2) }}</strong>, this borrower has <strong>poor repayment capacity</strong> and high risk of payment difficulties. Careful consideration is advised.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="la la-exclamation-triangle mr-2"></i>
                                Income or payment details are not available for this application.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" wire:click="$emit('closeModal')">Close</button>
    </div>
</div>
