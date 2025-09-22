<div>
    @if($transaction)
        <!-- Header Section -->
        <div class="row mb-6">
            <div class="col-12">
                <div class="card card-custom">
                    <div class="card-header">
                        <div class="card-title">
                            <h3 class="card-label">
                                <span class="text-dark-75">Cancelled Transaction Details</span>
                                <small class="text-muted d-block font-weight-bold">Transaction ID: #{{ $transaction->id }}</small>
                            </h3>
                        </div>
                        <div class="card-toolbar">
                            <button wire:click="goBack" class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Transaction Information -->
            <div class="col-lg-8">
                <div class="card card-custom gutter-b">
                    <div class="card-header">
                        <div class="card-title">
                            <h3 class="card-label text-danger">
                                <i class="fas fa-times-circle"></i> Transaction Information
                            </h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-8">
                                    <label class="text-dark-50 font-weight-bold">Transaction ID:</label>
                                    <div class="text-dark-75 font-size-lg font-weight-bolder">#{{ $transaction->id }}</div>
                                </div>
                                
                                <div class="form-group mb-8">
                                    <label class="text-dark-50 font-weight-bold">Amount:</label>
                                    <div class="text-dark-75 font-size-lg font-weight-bolder text-danger">
                                        @money($transaction->amount, 'PHP')
                                    </div>
                                </div>

                                <div class="form-group mb-8">
                                    <label class="text-dark-50 font-weight-bold">Type:</label>
                                    <span class="label label-lg label-light-danger label-inline font-weight-bolder">
                                        {{ strtoupper($transaction->type) }}
                                    </span>
                                </div>

                                <div class="form-group mb-8">
                                    <label class="text-dark-50 font-weight-bold">Balance:</label>
                                    <div class="text-dark-75 font-size-lg">
                                        @money($transaction->balance ?? 0, 'PHP')
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-8">
                                    <label class="text-dark-50 font-weight-bold">Due Date:</label>
                                    <div class="text-dark-75 font-size-lg">
                                        {{ $transaction->due_date_at ? date('F j, Y g:i A', strtotime($transaction->due_date_at)) : 'N/A' }}
                                    </div>
                                </div>

                                @if($transaction->cancelled_at)
                                <div class="form-group mb-8">
                                    <label class="text-dark-50 font-weight-bold">Cancelled Date:</label>
                                    <div class="text-danger font-size-lg font-weight-bolder">
                                        {{ date('F j, Y g:i A', strtotime($transaction->cancelled_at)) }}
                                    </div>
                                </div>
                                @endif

                                <div class="form-group mb-8">
                                    <label class="text-dark-50 font-weight-bold">Transaction Code:</label>
                                    <div class="text-dark-75 font-size-lg">
                                        {{ $transaction->transaction_code ?? 'N/A' }}
                                    </div>
                                </div>

                                <div class="form-group mb-8">
                                    <label class="text-dark-50 font-weight-bold">Payment Type:</label>
                                    <div class="text-dark-75 font-size-lg">
                                        {{ $transaction->payment_type ?? 'N/A' }}
                                    </div>
                                </div>

                                @if($transaction->cancelled_cart_id)
                                <div class="form-group mb-8">
                                    <label class="text-dark-50 font-weight-bold">Cancelled Cart:</label>
                                    <div class="d-flex align-items-center">
                                        <span class="text-dark-75 font-size-lg mr-3">#{{ $transaction->cancelled_cart_id }}</span>
                                        <a href="{{ route('reports.receiptDetail', $transaction->cancelled_cart_id) }}" 
                                           target="_blank" 
                                           class="btn btn-light-primary btn-sm">
                                            <i class="fas fa-receipt"></i> View Details
                                        </a>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="separator separator-solid my-6"></div>

                        <!-- Date Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-8">
                                    <label class="text-dark-50 font-weight-bold">Created Date:</label>
                                    <div class="text-dark-75 font-size-lg">
                                        {{ date('F j, Y g:i A', strtotime($transaction->created_at)) }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-8">
                                    <label class="text-dark-50 font-weight-bold">Last Updated:</label>
                                    <div class="text-dark-75 font-size-lg">
                                        {{ date('F j, Y g:i A', strtotime($transaction->updated_at)) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($transaction->remarks)
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group mb-0">
                                    <label class="text-dark-50 font-weight-bold">Remarks:</label>
                                    <div class="text-dark-75 font-size-lg bg-light-danger p-4 rounded">
                                        {{ $transaction->remarks }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Customer & Cancellation Details -->
            <div class="col-lg-4">
                <!-- Customer Information -->
                @if($transaction->collection && $transaction->collection->customer)
                <div class="card card-custom gutter-b">
                    <div class="card-header">
                        <div class="card-title">
                            <h3 class="card-label text-primary">
                                <i class="fas fa-user"></i> Customer Information
                            </h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-6">
                            <div class="symbol symbol-60 symbol-light-primary mr-4">
                                <span class="symbol-label">
                                    <i class="fas fa-user text-primary font-size-h3"></i>
                                </span>
                            </div>
                            <div>
                                <div class="text-dark-75 font-weight-bolder font-size-lg">
                                    {{ $transaction->collection->customer->name }}
                                </div>
                                <div class="text-muted font-weight-bold">
                                    Customer ID: #{{ $transaction->collection->customer->id }}
                                </div>
                            </div>
                        </div>

                        <div class="separator separator-solid my-6"></div>

                        <div class="form-group mb-4">
                            <label class="text-dark-50 font-weight-bold">Email:</label>
                            <div class="text-dark-75">
                                {{ $transaction->collection->customer->email ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="text-dark-50 font-weight-bold">Phone:</label>
                            <div class="text-dark-75">
                                {{ $transaction->collection->customer->phone ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="text-center mt-6">
                            <a href="{{ route('collections.transactionDetails', [$transaction->collection->customer->id, $transaction->id]) }}" 
                               class="btn btn-primary btn-sm" target="_blank">
                                <i class="fas fa-external-link-alt"></i> View Customer Transactions
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Cancellation Details -->
                @if($cancelDetails)
                <div class="card card-custom gutter-b">
                    <div class="card-header">
                        <div class="card-title">
                            <h3 class="card-label text-warning">
                                <i class="fas fa-exclamation-triangle"></i> Cancellation Details
                            </h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-6">
                            <div class="symbol symbol-60 symbol-light-warning mr-4">
                                <span class="symbol-label">
                                    <i class="fas fa-user-slash text-warning font-size-h3"></i>
                                </span>
                            </div>
                            <div>
                                <div class="text-dark-75 font-weight-bolder font-size-lg">
                                    {{ $cancelDetails->user->name }}
                                </div>
                                <div class="text-muted font-weight-bold">
                                    Cancelled by
                                </div>
                            </div>
                        </div>

                        <div class="separator separator-solid my-6"></div>

                        <div class="form-group mb-4">
                            <label class="text-dark-50 font-weight-bold">User Email:</label>
                            <div class="text-dark-75">
                                {{ $cancelDetails->user->email }}
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="text-dark-50 font-weight-bold">Cancellation ID:</label>
                            <div class="text-dark-75">
                                #{{ $cancelDetails->id }}
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label class="text-dark-50 font-weight-bold">Cancelled Date:</label>
                            <div class="text-warning font-weight-bolder">
                                {{ date('F j, Y g:i A', strtotime($cancelDetails->created_at)) }}
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>


    @else
        <div class="d-flex justify-content-center align-items-center" style="min-height: 400px;">
            <div class="text-center">
                <i class="fas fa-exclamation-triangle text-warning" style="font-size: 4rem;"></i>
                <h3 class="text-dark-75 mt-4">Transaction Not Found</h3>
                <p class="text-muted">The requested cancelled transaction could not be found.</p>
                <button wire:click="goBack" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </button>
            </div>
        </div>
    @endif
</div>
