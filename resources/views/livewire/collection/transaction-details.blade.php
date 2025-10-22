<div>
    <!-- Enhanced Header Section -->
    <div class="row mb-6">
        <div class="col-12">
            <div class="card card-custom" style="z-index: 10; position: relative;">
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title flex-column">
                        <h3 class="card-label text-dark font-weight-bolder">
                            <i class="fas fa-file-invoice-dollar text-primary mr-2"></i>
                            <span class="text-dark-75">Collection Transaction Details</span>
                        </h3>
                        <div class="text-muted pt-2 font-size-sm d-flex flex-wrap">
                            <span class="mr-5">
                                <i class="fas fa-hashtag text-muted mr-1"></i>
                                Transaction ID: <strong>#{{ $collectionTransaction->id }}</strong>
                            </span>
                            <span class="mr-5">
                                <i class="fas fa-tag text-muted mr-1"></i>
                                Source: <strong>{{ class_basename($collectionTransaction->source_type) }}</strong>
                            </span>
                            <span class="mr-5">
                                <i class="fas fa-user text-muted mr-1"></i>
                                Customer: <strong>{{ $collection->customer->name }}</strong>
                            </span>
                            <span>
                                <i class="fas fa-calendar text-muted mr-1"></i>
                                Date: <strong>{{ date('M j, Y', strtotime($collectionTransaction->created_at)) }}</strong>
                            </span>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <div class="d-flex flex-wrap align-items-center">
                            @if(class_basename($collectionTransaction->source_type) === 'Cart' && $collectionTransaction->source)
                            <a href="{{ route('reports.receiptDetail', $collectionTransaction->source->id) }}" 
                               target="_blank" 
                               class="btn btn-light-info btn-sm mr-3">
                                <i class="fas fa-receipt"></i> 
                                <span class="d-none d-sm-inline">Cart Report</span>
                            </a>
                            @endif
                            <a href="{{ route('customers.show', $collection->customer->id) }}" 
                               target="_blank" 
                               class="btn btn-light-primary btn-sm mr-3">
                                <i class="fas fa-user"></i> View Customer
                            </a>
                            <a href="{{ route('collections.transactions', $collection->customer->id) }}" 
                               class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-left"></i> 
                                <span class="d-none d-sm-inline">Back to Transactions</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 col-lg-7 col-md-12">
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label text-primary">
                            <i class="fas fa-info-circle"></i> Transaction Information
                        </h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6 col-md-12">
                            <div class="form-group mb-8">
                                <label class="text-dark-50 font-weight-bold">Transaction ID:</label>
                                <div class="text-dark-75 font-size-lg font-weight-bolder">#{{ $collectionTransaction->id }}</div>
                            </div>
                            
                            <div class="form-group mb-8">
                                <label class="text-dark-50 font-weight-bold">Transaction Type:</label>
                                <div class="d-flex flex-column">
                                    @if ($collectionTransaction->source_type != App\Models\LoanPenalty::class)
                                        <span class="text-dark-75 font-size-lg">
                                            {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($collectionTransaction->source_type)) }}
                                        </span>
                                    @endif
                                    @switch($collectionTransaction->source_type)
                                        @case(App\Models\Cart::class)
                                            @if ($collectionTransaction->receipt_number)
                                                <span class="text-muted font-size-sm">
                                                    Receipt: {{ $collectionTransaction->receipt_number }}
                                                </span>
                                            @endif
                                        @break

                                        @case(App\Models\LoanPenalty::class)
                                            <span class="text-dark-75 font-size-lg">
                                                Loan {{ $collectionTransaction->extra_parameter }}
                                            </span>
                                        @break

                                        @case(App\Models\Payment::class)
                                            <span class="text-muted font-size-sm">Payment to:
                                                <a href="{{ route('collections.transactionDetails', [$collection->customer->id, $collectionTransaction->reference_id]) }}" target="_blank" class="text-primary">
                                                    #{{ $collectionTransaction->reference_id }}
                                                </a>
                                            </span>
                                            @if ($collectionTransaction->is_bounced_check)
                                                <span class="label label-lg label-light-danger label-inline mt-2">Bounced Check</span>
                                            @endif
                                        @break

                                        @case(App\Models\AdjustmentRequest::class)
                                            <span class="text-dark-75 font-size-lg">
                                                @if ($collectionTransaction->type == 'debit_adjustment')
                                                    Debit Memo
                                                @else
                                                    Credit Memo
                                                @endif
                                            </span>
                                            <span class="text-muted font-size-sm"> Adjusted:
                                                @if ($collectionTransaction->reference)
                                                    <a href="{{ route('collections.histories', [$collection->id, $collectionTransaction->reference->id]) }}" class="text-primary">#{{ $collectionTransaction->reference->id }}</a>
                                                @endif
                                            </span>
                                        @break
                                    @endswitch
                                </div>
                            </div>

                            <div class="form-group mb-8">
                                <label class="text-dark-50 font-weight-bold">Amount:</label>
                                <div class="text-dark-75 font-size-h6 font-weight-bolder">
                                    @switch($collectionTransaction->source_type)
                                        @case('App\Models\Cart')
                                            @money($collectionTransaction->amount ?? 0, 'PHP')
                                        @break

                                        @case('App\Models\Debt')
                                            @money($collectionTransaction->amount ?? 0, 'PHP')
                                        @break

                                        @case('App\Models\LoanPenalty')
                                            @money($collectionTransaction->amount ?? 0, 'PHP')
                                        @break

                                        @case('App\Models\Payment')
                                            <span class="text-success">
                                                {{ $collectionTransaction->amount > 0 ? '-' : '' }}@money(abs($collectionTransaction->amount ?? 0), 'PHP')
                                            </span>
                                        @break

                                        @case('App\Models\CancelTransaction')
                                            <span class="text-danger">-@money($collectionTransaction->amount ?? 0, 'PHP')</span>
                                        @break

                                        @case('App\Models\AdjustmentRequest')
                                            @if ($collectionTransaction->type == 'debit_adjustment')
                                                <span class="text-warning">@money($collectionTransaction->amount ?? 0, 'PHP')</span>
                                            @else
                                                <span class="text-success">-@money($collectionTransaction->amount ?? 0, 'PHP')</span>
                                            @endif
                                        @break

                                        @case('App\Models\AmortizationSchedule')
                                            @money($collectionTransaction->amount ?? 0, 'PHP')
                                        @break

                                        @default
                                            @money($collectionTransaction->amount ?? 0, 'PHP')
                                    @endswitch
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-12">
                            <div class="form-group mb-8">
                                <label class="text-dark-50 font-weight-bold">Current Balance:</label>
                                <div class="text-dark-75 font-size-lg">
                                    @if($collectionTransaction->balance)
                                        @money($collectionTransaction->balance, 'PHP')
                                    @else
                                        @money(0, 'PHP')
                                    @endif
                                </div>
                            </div>

                            <div class="form-group mb-8">
                                <label class="text-dark-50 font-weight-bold">Due Date:</label>
                                <div class="text-dark-75 font-size-lg">
                                    {{ date('F j, Y', strtotime($collectionTransaction->due_date_at)) }}
                                </div>
                            </div>

                            @if ($collectionTransaction->due_date_at && $collectionTransaction->is_payment)
                            <div class="form-group mb-8">
                                <label class="text-dark-50 font-weight-bold">Payment Date:</label>
                                <div class="text-dark-75 font-size-lg">
                                    {{ date('F j, Y', strtotime($collectionTransaction->due_date_at)) }}
                                </div>
                            </div>
                            @endif

                            <div class="form-group mb-8">
                                <label class="text-dark-50 font-weight-bold">Date Created:</label>
                                <div class="text-dark-75 font-size-lg">
                                    {{ date('F j, Y g:i A', strtotime($collectionTransaction->created_at)) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($collectionTransaction->remarks)
                    <div class="separator separator-solid my-6"></div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label class="text-dark-50 font-weight-bold">Remarks:</label>
                                <div class="text-dark-75 font-size-lg bg-light-info p-4 rounded">
                                    {{ $collectionTransaction->remarks }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Supporting Files Section -->
                    <div class="separator separator-solid my-6"></div>
                    <div class="row">
                        <div class="col-lg-4 col-md-12">
                            <div class="form-group mb-0">
                                <label class="text-dark-50 font-weight-bold mb-4">Supporting Files:</label>
                                @livewire(
                                    'uploads.upload-care',
                                    [
                                        'fileId' => $collectionTransaction->id,
                                        'fileType' => get_class($collectionTransaction),
                                        'parentLivewireComponent' => 'collection.transaction-details',
                                        'parentListener' => 'refresh',
                                        'buttonLabel' => 'Upload File',
                                    ],
                                    key('collection-transaction-upload-file-' . $collectionTransaction->id),
                                )
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-12">
                            <div class="d-flex align-items-center flex-wrap">
                                @forelse ($supportingFiles as $file)
                                    <div class="btn btn-light d-flex align-items-center font-weight-bold mr-3 mb-3">
                                        <a href="{{ $file->url }}" target="_blank" class="d-flex align-items-center text-dark-50">
                                            <i class="{{ $file->data['isImage'] ? 'fas fa-image text-info' : 'fas fa-file text-primary' }} mr-2"></i>
                                            <span>{{ $file->name }}</span>
                                        </a>
                                        <i wire:click="edit({{ $file->id }})" wire:loading.remove wire:target="edit({{ $file->id }})" class="fas fa-edit text-warning ml-3 cursor-pointer"></i>
                                        <span wire:loading wire:target="edit({{ $file->id }})" class="spinner spinner-track spinner-warning spinner-sm ml-3" role="status" aria-hidden="true"></span>
                                        <i wire:click="delete({{ $file->id }})" wire:loading.remove wire:target="delete({{ $file->id }})" class="fas fa-trash text-danger ml-2 cursor-pointer"></i>
                                        <span wire:loading wire:target="delete({{ $file->id }})" class="spinner spinner-track spinner-danger spinner-sm ml-2" role="status" aria-hidden="true"></span>
                                    </div>
                                @empty
                                    <div class="text-muted font-style-italic">No supporting files uploaded</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Source-Specific Information Card -->
            @if($collectionTransaction->source_type)
                @php
                    $sourceType = class_basename($collectionTransaction->source_type);
                @endphp

                @if($sourceType === 'Cart')
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label text-info">
                                    <i class="fas fa-shopping-cart"></i> Cart Details
                                </h3>
                            </div>
                            <div class="card-toolbar">
                                <a href="{{ route('reports.receiptDetail', $collectionTransaction->source->id) }}" 
                                   target="_blank" 
                                   class="btn btn-light-info btn-sm">
                                    <i class="fas fa-receipt"></i> View Cart Report
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->source->si_number)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Sales Invoice Number:</label>
                                        <div class="text-dark-75 font-size-lg font-weight-bolder">
                                            {{ $collectionTransaction->source->si_number }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->dr_number)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Delivery Receipt Number:</label>
                                        <div class="text-dark-75 font-size-lg font-weight-bolder">
                                            {{ $collectionTransaction->source->dr_number }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->po_number)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Purchase Order Number:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            {{ $collectionTransaction->source->po_number }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->state)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Cart State:</label>
                                        <span class="label label-lg label-light-info label-inline">
                                            {{ strtoupper($collectionTransaction->source->state) }}
                                        </span>
                                    </div>
                                    @endif
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->source->delivery_date)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Delivery Date:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            {{ date('F j, Y', strtotime($collectionTransaction->source->delivery_date)) }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->discount)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Discount:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            @money($collectionTransaction->source->discount, 'PHP')
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->service_charge_amount)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Service Charge:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            @money($collectionTransaction->source->service_charge_amount, 'PHP')
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->salesman && $collectionTransaction->source->salesman->name)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Salesman:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            {{ $collectionTransaction->source->salesman->name }}
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            @if($collectionTransaction->source->description)
                            <div class="separator separator-solid my-6"></div>
                            <div class="form-group mb-0">
                                <label class="text-dark-50 font-weight-bold">Description:</label>
                                <div class="text-dark-75 font-size-lg bg-light-info p-4 rounded">
                                    {{ $collectionTransaction->source->description }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                @elseif($sourceType === 'Payment')
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label text-success">
                                    <i class="fas fa-money-bill-wave"></i> Payment Details
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->source->receipt_number)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Receipt Number:</label>
                                        <div class="text-dark-75 font-size-lg font-weight-bolder">
                                            {{ $collectionTransaction->source->receipt_number }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->payment_type)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Payment Method:</label>
                                        <span class="label label-lg label-light-success label-inline">
                                            {{ strtoupper($collectionTransaction->source->payment_type) }}
                                        </span>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->bank)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Bank:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            {{ $collectionTransaction->source->bank }}
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->source->check_number)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Check Number:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            {{ $collectionTransaction->source->check_number }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->date)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Payment Date:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            {{ date('F j, Y', strtotime($collectionTransaction->source->date)) }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->is_bounced_check)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Check Status:</label>
                                        <span class="label label-lg label-light-danger label-inline">
                                            BOUNCED CHECK
                                        </span>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            @if($collectionTransaction->source->user)
                            <div class="separator separator-solid my-6"></div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mb-0">
                                        <label class="text-dark-50 font-weight-bold">Processed By:</label>
                                        <div class="d-flex align-items-center mt-3">
                                            <div class="symbol symbol-50 symbol-light-success mr-4">
                                                <span class="symbol-label">
                                                    <i class="fas fa-user-check text-success font-size-h4"></i>
                                                </span>
                                            </div>
                                            <div>
                                                <a href="{{ route('users.show', $collectionTransaction->source->user->id) }}" 
                                                   target="_blank" 
                                                   class="text-dark-75 font-size-lg font-weight-bolder text-hover-primary">
                                                    {{ $collectionTransaction->source->user->name }}
                                                </a>
                                                <div class="text-muted font-size-sm">
                                                    {{ $collectionTransaction->source->user->email }}
                                                </div>
                                                <div class="text-muted font-size-sm">
                                                    <i class="fas fa-clock text-muted mr-1"></i>
                                                    Processed on {{ date('F j, Y g:i A', strtotime($collectionTransaction->source->created_at)) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                @elseif($sourceType === 'Debt')
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label text-warning">
                                    <i class="fas fa-exclamation-circle"></i> Debt Details
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->source->receipt_number)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Receipt Number:</label>
                                        <div class="text-dark-75 font-size-lg font-weight-bolder">
                                            {{ $collectionTransaction->source->receipt_number }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->amount_due)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Amount Due:</label>
                                        <div class="text-warning font-size-lg font-weight-bolder">
                                            @money($collectionTransaction->source->amount_due, 'PHP')
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->source->due_date_at)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Due Date:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            {{ date('F j, Y', strtotime($collectionTransaction->source->due_date_at)) }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->is_submitted !== null)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Status:</label>
                                        <span class="label label-lg {{ $collectionTransaction->source->is_submitted ? 'label-light-success' : 'label-light-warning' }} label-inline">
                                            {{ $collectionTransaction->source->is_submitted ? 'SUBMITTED' : 'PENDING' }}
                                        </span>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            @if($collectionTransaction->source->remarks)
                            <div class="separator separator-solid my-6"></div>
                            <div class="form-group mb-0">
                                <label class="text-dark-50 font-weight-bold">Debt Remarks:</label>
                                <div class="text-dark-75 font-size-lg bg-light-warning p-4 rounded">
                                    {{ $collectionTransaction->source->remarks }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                @elseif($sourceType === 'AdjustmentRequest')
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label text-primary">
                                    <i class="fas fa-edit"></i> Adjustment Request Details
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->source->adjustment_id)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Adjustment ID:</label>
                                        <div class="text-dark-75 font-size-lg font-weight-bolder">
                                            #{{ $collectionTransaction->source->adjustment_id }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->document_type)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Document Type:</label>
                                        <span class="label label-lg label-light-primary label-inline">
                                            {{ strtoupper($collectionTransaction->source->document_type) }}
                                        </span>
                                    </div>
                                    @endif
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->source->amount)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Adjustment Amount:</label>
                                        <div class="text-primary font-size-lg font-weight-bolder">
                                            @money($collectionTransaction->source->amount, 'PHP')
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif($sourceType === 'AmortizationSchedule')
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label text-info">
                                    <i class="fas fa-calendar-alt"></i> Amortization Schedule Details
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->source->principal_amount)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Principal Amount:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            @money($collectionTransaction->source->principal_amount, 'PHP')
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->interest_amount)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Interest Amount:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            @money($collectionTransaction->source->interest_amount, 'PHP')
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->source->penalty_amount)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Penalty Amount:</label>
                                        <div class="text-warning font-size-lg">
                                            @money($collectionTransaction->source->penalty_amount, 'PHP')
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->source->loan && $collectionTransaction->source->loan->borrower)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Borrower:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            {{ $collectionTransaction->source->loan->borrower->name }}
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif($sourceType === 'CancelTransaction')
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label text-danger">
                                    <i class="fas fa-ban"></i> Cancellation Details
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->cancelTransaction->user)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Cancelled By:</label>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-40 symbol-light-danger mr-3">
                                                <span class="symbol-label">
                                                    <i class="fas fa-user-slash text-danger"></i>
                                                </span>
                                            </div>
                                            <div>
                                                <a href="{{route('users.show', $collectionTransaction->cancelTransaction->user->id)}}" class="text-dark-75 font-size-lg font-weight-bolder">
                                                    {{ $collectionTransaction->cancelTransaction->user->name }}
                                                </a>
                                                <div class="text-muted font-size-sm">
                                                    {{ $collectionTransaction->cancelTransaction->user->email }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->amount)
                                        <div class="form-group mb-6">
                                            <label class="text-dark-50 font-weight-bold">Cancelled Amount:</label>
                                            <div class="text-danger font-size-lg font-weight-bolder">
                                                @money($collectionTransaction->amount, 'PHP')
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    @if($collectionTransaction->cancelled_at)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Cancellation Date:</label>
                                        <div class="text-dark-75 font-size-lg">
                                            {{ date('F j, Y g:i A', strtotime($collectionTransaction->cancelled_at)) }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($collectionTransaction->cancelTransaction->source_id)
                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Original Transaction ID:</label>
                                        <div class="text-dark-75 font-size-lg font-weight-bolder">
                                            #{{ $collectionTransaction->cancelTransaction->source_id }}
                                        </div>
                                    </div>
                                    @endif

                                    <div class="form-group mb-6">
                                        <label class="text-dark-50 font-weight-bold">Cancellation ID:</label>
                                        <div class="text-dark-75 font-size-lg font-weight-bolder">
                                            #{{ $collectionTransaction->cancelTransaction->id }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($collectionTransaction->remarks)
                            <div class="separator separator-solid my-6"></div>
                            <div class="form-group mb-0">
                                <label class="text-dark-50 font-weight-bold">Cancellation Reason:</label>
                                <div class="text-dark-75 font-size-lg bg-light-danger p-4 rounded">
                                    {{ $collectionTransaction->remarks }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                @else
                    <!-- Generic source information for other types -->
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label text-dark">
                                    <i class="fas fa-info-circle"></i> {{ $sourceType }} Details
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                This transaction is linked to a <strong>{{ $sourceType }}</strong> record (ID: #{{ $collectionTransaction->source_id }}).
                                Additional details can be viewed in the respective module.
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>

        <!-- Sidebar Information -->
        <div class="col-xl-4 col-lg-5 col-md-12">
            <div class="sticky-top" style="top: 100px; z-index: 1;">
                <!-- Customer Information -->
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
                            <div class="flex-grow-1">
                                <div class="text-dark-75 font-weight-bolder font-size-lg">
                                    {{ $collection->customer->name }}
                                </div>
                                <div class="text-muted font-weight-bold">
                                    Customer ID: #{{ $collection->customer->id }}
                                </div>
                            </div>
                        </div>

                        <div class="separator separator-solid my-6"></div>

                        <div class="d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="text-dark-50 font-weight-bold">Email:</span>
                                <span class="text-dark-75 text-right">
                                    {{ $collection->customer->email ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="text-dark-50 font-weight-bold">Phone:</span>
                                <span class="text-dark-75 text-right">
                                    {{ $collection->customer->phone ?? 'N/A' }}
                                </span>
                            </div>

                            @if($collection->customer->address)
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <span class="text-dark-50 font-weight-bold">Address:</span>
                                <span class="text-dark-75 text-right" style="max-width: 60%;">
                                    {{ $collection->customer->address }}
                                </span>
                            </div>
                            @endif
                        </div>

                        <div class="separator separator-solid my-6"></div>

                        <div class="text-center">
                            <a href="{{ route('customers.show', $collection->customer->id) }}" 
                               class="btn btn-primary btn-block" target="_blank">
                                <i class="fas fa-external-link-alt"></i> View Customer Details
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Transaction Summary Card -->
                <div class="card card-custom gutter-b">
                    <div class="card-header">
                        <div class="card-title">
                            <h3 class="card-label text-dark">
                                <i class="fas fa-chart-bar"></i> Transaction Summary
                            </h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-light-primary rounded">
                                <span class="text-primary font-weight-bold">Transaction Amount:</span>
                                <span class="text-primary font-weight-bolder font-size-h6">
                                    @switch($collectionTransaction->source_type)
                                        @case('App\Models\Payment')
                                            {{ $collectionTransaction->amount > 0 ? '-' : '' }}@money(abs($collectionTransaction->amount ?? 0), 'PHP')
                                        @break
                                        @case('App\Models\CancelTransaction')
                                            -@money($collectionTransaction->amount ?? 0, 'PHP')
                                        @break
                                        @case('App\Models\AdjustmentRequest')
                                            @if ($collectionTransaction->type == 'debit_adjustment')
                                                @money($collectionTransaction->amount ?? 0, 'PHP')
                                            @else
                                                -@money($collectionTransaction->amount ?? 0, 'PHP')
                                            @endif
                                        @break
                                        @default
                                            @money($collectionTransaction->amount ?? 0, 'PHP')
                                    @endswitch
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="text-dark-50 font-weight-bold">Current Balance:</span>
                                <span class="text-dark-75 font-weight-bolder">
                                    @money($collectionTransaction->balance ?? 0, 'PHP')
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="text-dark-50 font-weight-bold">Source Type:</span>
                                <span class="label label-lg label-light-info label-inline font-weight-bolder">
                                    {{ class_basename($collectionTransaction->source_type) }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-dark-50 font-weight-bold">Due Date:</span>
                                <span class="text-dark-75 font-weight-bolder text-right">
                                    {{ date('M j, Y', strtotime($collectionTransaction->due_date_at)) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @if ($payments->isNotEmpty())
            <div class="col-md-12 gutter-t">
                <div class="card card-custom gutter-b">
                    <div class="card-header flex-wrap">
                        <div class="card-title d-flex justify-content-between">
                            <h3 class="card-label">
                                Payments
                            </h3>
                        </div>
                    </div>
                
                    <div class="card-body pt-0">
                        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <div class="row">
                                <div wire:loading class="col-md-12 mt-8">
                                    <div class="w-100 d-flex justify-content-center align-items-center">
                                        <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                                        <span class="text-dark-75 text-xl">Loading...</span>
                                    </div>
                                </div>
                                <div wire:loading.remove class="col-md-12">
                                    <table
                                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                        <thead>
                                            <th>Receipt Number</th>
                                            <th>Mode of Payment</th>
                                            <th>Amount</th>
                                            <th>Payment Date</th>
                                            <th class="text-right">Processed By</th>
                                        </thead>
                                        <tbody>
                                            @foreach ($payments as $payment)
                                                <tr>
                                                    <td>
                                                        @if($payment->receipt_type)
                                                            @switch($payment->receipt_type)
                                                                @case(App\Enums\PaymentReceiptType::SI)
                                                                    SI
                                                                    @break
                                                                @case(App\Enums\PaymentReceiptType::DR)
                                                                    DR
                                                                    @break
                                                                @case(App\Enums\PaymentReceiptType::OR)
                                                                    OR
                                                                    @break
                                                            @endswitch
                                                            #{{ $payment->receipt_number }}
                                                        @else
                                                            <span class="text-dark-50">No receipt attached!</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{ $payment->payment_type }}
                                                    </td>
                                                    <td>
                                                        @money($payment->amount, 'PHP')
                                                    </td>
                                                    <td>
                                                        {{ date('F j, Y', strtotime($payment->date)) }}
                                                    </td>
                                                    <td class="text-right">
                                                        <div class="d-flex align-items-center justify-content-end">
                                                            <div class="symbol symbol-35 symbol-light-success mr-3">
                                                                <span class="symbol-label">
                                                                    <i class="fas fa-user-check text-success"></i>
                                                                </span>
                                                            </div>
                                                            <div class="text-right">
                                                                <a href="{{ route('users.show', $payment->user_id) }}" target="_blank" class="text-dark-75 font-weight-bolder text-hover-primary">
                                                                    {{ $payment->user->name }}
                                                                </a>
                                                                <div class="text-muted font-size-sm">
                                                                    {{ $payment->user->email }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @if(method_exists($payments, 'links'))
                                        <div class="d-flex justify-content-center">
                                            {{ $payments->links() }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif      
    </div>
</div>
