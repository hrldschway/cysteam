<div>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Collection Transaction Details
                        </h3>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Customer</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('customers.show', $collection->customer->id) }}" target="_blank">
                                                    {{ $collection->customer->name }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Transaction</span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-col">
                                                    @if ($collectionTransaction->source_type != App\Models\LoanPenalty::class)
                                                        <span class="text-dark-75">
                                                            {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($collectionTransaction->source_type)) }}
                                                        </span>
                                                        <span class="font-weight-bolder text-muted">
                                                            #<span class="text-dark-75">
                                                                {{ $collectionTransaction->id }}
                                                            </span>
                                                        </span>
                                                    @endif
                                                    @switch($collectionTransaction->source_type)
                                                        @case(App\Models\Cart::class)
                                                            @if ($collectionTransaction->receipt_number)
                                                                <span class="text-dark-75">
                                                                    {{ $collectionTransaction->receipt_number }}
                                                                </span>
                                                            @endif
                                                        @break
    
                                                        @case(App\Models\LoanPenalty::class)
                                                            <span class="text-dark-75">
                                                                Loan&nbsp;{{ $collectionTransaction->extra_parameter }}
                                                            </span>
                                                            <span class="font-weight-bolder text-muted">
                                                                #<span class="text-dark-75">
                                                                    {{ $collectionTransaction->id }}
                                                                </span>
                                                            </span>
                                                        @break
    
                                                        @case(App\Models\Payment::class)
                                                            <span class="text-muted">Payment to:
                                                                <a href="{{ route('collections.transactionDetails', [$collection->customer->id, $collectionTransaction->reference_id]) }}" target="_blank">
                                                                    {{ $collectionTransaction->reference_id }}
                                                                </a>
                                                            </span>
                                                            @if ($collectionTransaction->is_bounced_check)
                                                                <span class="text-danger font-weight-bold">Bounced Check</span>
                                                            @endif
                                                        @break
    
                                                        @case(App\Models\AdjustmentRequest::class)
                                                            <span class="text-dark-75">
                                                                @if ($collectionTransaction->type == 'debit_adjustment')
                                                                    Debit Memo
                                                                @else
                                                                    Credit Memo
                                                                @endif
                                                            </span>
                                                            <span class="text-muted"> Adjusted:
                                                                @if ($collectionTransaction->reference)
                                                                    <a
                                                                        href="{{ route('collections.histories', [$collection->id, $collectionTransaction->reference->id]) }}">{{ $collectionTransaction->reference->id }}</a>
                                                                @endif
                                                            </span>
                                                        @break
                                                    @endswitch
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Amount</span>
                                            </td>
                                            <td>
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
                                                        <span class="whitespace-no-wrap">
                                                            {{ $collectionTransaction->amount > 0 ? '-' : '' }}@money($collectionTransaction->amount ?? 0, 'PHP')
                                                        </span>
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

                                                    @case('App\Models\AmortizationSchedule')
                                                        <div class="d-flex flex-col">
                                                            <span class="text-dark-75 mb-1">@money($collectionTransaction->amount ?? 0, 'PHP')</span>
                                                        </div>
                                                    @break

                                                    @default
                                                @endswitch
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Balance</span>
                                            </td>
                                            <td>
                                                @if($collectionTransaction->balance)
                                                    @money($collectionTransaction->balance, 'PHP')
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Due Date</span>
                                            </td>
                                            <td>
                                                {{ date('F j, Y', strtotime($collectionTransaction->due_date_at)) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Payment Date</span>
                                            </td>
                                            <td>
                                                @if ($collectionTransaction->due_date_at && $collectionTransaction->is_payment)
                                                    {{ date('M-j-y', strtotime($collectionTransaction->due_date_at)) }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Remarks</span>
                                            </td>
                                            <td>
                                                {{ $collectionTransaction->remarks }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Date Created</span>
                                            </td>
                                            <td>
                                                {{ date('F j, Y', strtotime($collectionTransaction->created_at)) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="align-top">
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
                                            </td>
                                            <td class="align-top" colspan="2">
                                                <div class="d-flex align-items-center flex-wrap">
                                                    @foreach ($supportingFiles as $file)
                                                        <button class="btn btn-light d-flex align-items-center font-weight-bold mr-2 mb-2">
                                                            <a href="{{ $file->url }}" target="_blank">
                                                                <i class="{{ $file->data['isImage'] ? 'flaticon2-photograph' : 'flaticon-file-2' }}"></i>
                                                                <span class="text-dark-50">
                                                                    {{ $file->name }}
                                                                </span>
                                                            </a>
                                                            <i wire:click="edit({{ $file->id }})" wire:loading.remove wire:target="edit({{ $file->id }})" class="flaticon-edit text-warning ml-5"></i>
                                                            <span wire:loading wire:target="edit({{ $file->id }})" class="spinner spinner-track spinner-warning spinner-sm ml-5 mr-6" role="status" aria-hidden="true"></span>
                                                            <i wire:click="delete({{ $file->id }})" wire:loading.remove wire:target="delete({{ $file->id }})" class="flaticon-delete text-danger ml-1"></i>
                                                            <span wire:loading wire:target="delete({{ $file->id }})" class="spinner spinner-track spinner-danger spinner-sm ml-1 mr-6" role="status" aria-hidden="true"></span>
                                                        </button>
                                                    @endforeach
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @if ($payments->isNotEmpty())
            <div class="col-md-12">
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
                                            <th class="text-right">Processed by</th>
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
                                                        <a href="{{ route('users.show', $payment->user_id) }}" target="_blank">
                                                            {{ $payment->user->name }}
                                                        </a>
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
