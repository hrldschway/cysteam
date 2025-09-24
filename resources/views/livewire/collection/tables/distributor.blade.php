<table
    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
    <thead>
        <tr>
            <th class="whitespace-no-wrap" style="width: 20%">Transaction</th>
            <th class="whitespace-no-wrap">Group</th>
            <th class="whitespace-no-wrap">Amount</th>
            <th class="whitespace-no-wrap">Balance</th>
            <th class="whitespace-no-wrap">Due Date</th>
            <th class="whitespace-no-wrap">Payment Date</th>
            <th class="whitespace-no-wrap">Remarks</th>
            <th class="whitespace-no-wrap">Date Created</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($collectionTransactions as $collectionTransaction)
            <tr>
                <td class="align-top">
                    <div class="d-flex align-items-center">
                        @if ($collectionTransaction->balance <= 0 &&
                            $collectionTransaction->source_type != App\Models\Payment::class &&
                            $collectionTransaction->source_type != App\Models\CancelTransaction::class)
                            <span class="bullet bullet-bar bg-success align-self-stretch"></span>
                        @endif
                        <div class="d-flex flex-col line-height-md ml-3">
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
                                    <div class="d-flex flex-col">
                                        @if ($collectionTransaction->receipt_number)
                                            <span class="text-dark-75 text-truncate" 
                                            data-toggle="tooltip"
                                            data-title="{{ $collectionTransaction->receipt_number }}" 
                                            style="max-width: 160px">
                                                {{ $collectionTransaction->receipt_number }}
                                            </span>
                                        @endif
                                        @if ($collectionTransaction->source->po_number)
                                            <span class="text-dark-75">
                                                PO #{{ $collectionTransaction->source->po_number }}
                                            </span>
                                        @endif
                                    </div>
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
                                        <span class="text-primary cursor-pointer"
                                            title="Balance: @money($collectionTransaction->parent_collection_transaction_balance, 'PHP')" data-toggle="tooltip">
                                            {{ $collectionTransaction->parent_collection_transaction_id }}
                                        </span>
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

                                @case(App\Models\CancelTransaction::class)
                                    <div class="d-flex flex-col">
                                        <span class="text-dark-75 line-height-sm mt-2">
                                            <span class="text-sm">Processed by:</span> <br/>
                                            <a href="{{ route('users.show', $collectionTransaction->cancelTransaction->user_id) }}" 
                                                class="whitespace-no-wrap text-md" target="_blank">
                                                {{ $collectionTransaction->cancelTransaction->user->name }}
                                            </a>
                                        </span>
                                    </div>
                                @break
                            @endswitch
                        </div>
                    </div>
                </td>
                <td class="align-top">
                    @if ($collectionTransaction->collection_group_name)
                        <span
                            class="label label-lg label-light-primary font-weight-bold label-inline">
                            {{ $collectionTransaction->collection_group_name }}
                        </span>
                    @endif
                </td>
                <td class="align-top whitespace-no-wrap">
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
                            <span
                                class="whitespace-no-wrap">{{ $collectionTransaction->amount > 0 ? '-' : '' }}@money($collectionTransaction->amount ?? 0, 'PHP')</span>

                            <!-- Todo: Improve payment modal -->
                            {{-- @if ($collectionTransaction->source->paymentAmountDetails->isNotEmpty())
                                <button
                                    onclick="Livewire.emit('openModal', 'modal.payment.payment-amount-details', {{ json_encode(['paymentId' => $collectionTransaction->source->id]) }})"
                                    wire:key="payment-{{ $collectionTransaction->source->id }}-amount-details"
                                    class="ml-1">
                                    <i
                                        class="las la-external-link-square-alt text-primary icon-lg"></i>
                                </button>
                            @endif --}}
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
                                {{-- <div class="d-flex flex-col bg-gray-100 p-2 rounded-sm">
                                    <div class="d-flex flex-col mb-1 line-height-sm">
                                        <span class="text-dark-50 text-xs whitespace-no-wrap">Principal
                                            Amount</span>
                                        <span class="text-dark-75 text-xs">@money($collectionTransaction->principal_balance ?? 0, 'PHP')</span>
                                    </div>
                                    <div class="d-flex flex-col mb-1 line-height-sm">
                                        <span class="text-dark-50 text-xs">Interest:</span>
                                        <span class="text-dark-75 text-xs">@money($collectionTransaction->interest_balance ?? 0, 'PHP')</span>
                                    </div>
                                    <div class="d-flex flex-col mb-1 line-height-sm">
                                        <span class="text-dark-50 text-xs">VAT:</span>
                                        <span class="text-dark-75 text-xs">@money($collectionTransaction->vat_balance ?? 0, 'PHP')</span>
                                    </div>
                                </div> --}}
                            </div>
                        @break

                        @default
                    @endswitch
                </td>
                <td class="align-top whitespace-no-wrap">
                    @if (!$collectionTransaction->is_payment)
                        @money($collectionTransaction->balance, 'PHP')
                    @endif
                </td>
                <td class="align-top">
                    @if ($collectionTransaction->due_date_at && !$collectionTransaction->is_payment)
                        {{ date('M-j-y', strtotime($collectionTransaction->due_date_at)) }}
                    @endif
                </td>
                <td class="align-top">
                    @if ($collectionTransaction->due_date_at && $collectionTransaction->is_payment)
                        {{ date('M-j-y', strtotime($collectionTransaction->due_date_at)) }}
                    @endif
                </td>
                <td class="align-top">
                    {{ $collectionTransaction->remarks }}
                </td>
                <td class="align-top">
                    {{ date('M-j-y', strtotime($collectionTransaction->created_at)) }}
                </td>
                <td class="text-right align-top">
                    @php
                        $payment = App\Models\Payment::find($collectionTransaction->source_id);
                    @endphp
                    @switch($collectionTransaction->source_type)
                        @case(App\Models\Cart::class)
                            <div class="dropdown dropdown-inline">
                                <a href="#"
                                    class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="ki ki-bold-more-ver"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                    style="width: 250px">
                                    <ul class="navi navi-hover">
                                        <li class="navi-item">
                                            <a href="{{ route('collections.transactionDetails', [$collection->customer->id, $collectionTransaction->id]) }}"
                                                class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-eye"></i></span>
                                                <span class="navi-text">View Details</span>
                                            </a>
                                        </li>
                                        <li class="navi-item">
                                            <a href="{{ route('reports.receiptDetail', $collectionTransaction->source_id) }}"
                                                class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-receipt"></i></span>
                                                <span class="navi-text">View Receipt</span>
                                            </a>
                                        </li>
                                        @if ($collectionTransaction->balance > 0)
                                            <li class="navi-item">
                                                <a href="{{ route('payments.create', [$collection->id, $collectionTransaction->id]) }}"
                                                    class="navi-link">
                                                    <span class="navi-icon"><i
                                                            class="la la-credit-card"></i></span>
                                                    <span class="navi-text">Make Payment</span>
                                                </a>
                                            </li>
                                        @endif
                                        <li class="navi-item">
                                            <a wire:click="$emit('openModal', 'cart.po-number-form', {{ json_encode(['cartId' => $collectionTransaction->source_id]) }})"
                                                class="navi-link cursor-pointer">
                                                <span class="navi-icon"><i
                                                        class="la la-paperclip"></i></span>
                                                <span class="navi-text">Attach PO No.</span>
                                            </a>
                                        </li>
                                        <li class="navi-item">
                                            <a href="{{ route('collections.histories', [$collection->id, $collectionTransaction->id]) }}"
                                                class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-history"></i></span>
                                                <span class="navi-text">History</span>
                                            </a>
                                        </li>

                                        @if ($collectionTransaction->balance > 0)
                                            <li class="navi-item">
                                                <a href="{{ route('cart.setDueDate', [$collectionTransaction->source_id, $collectionTransaction->id]) }}"
                                                    class="navi-link">
                                                    <span class="navi-icon"><i
                                                            class="la la-calendar"></i></span>
                                                    <span class="navi-text">Set Due Date</span>
                                                </a>
                                            </li>
                                        @endif

                                        <li class="navi-item">
                                            <a wire:click="$emit('openModal', 'modal.remarks', {{ json_encode(['collectionTransactionId' => $collectionTransaction->id]) }})"
                                                wire:key="collection-transaction-{{ $collectionTransaction->id }}-remarks"
                                                class="navi-link cursor-pointer">
                                                <span class="navi-icon"><i
                                                        class="la la-pen"></i></span>
                                                <span class="navi-text">Remarks</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            @if ($collectionTransaction->collection_group_id)
                                                <a wire:click="detach('{{ $collectionTransaction->id }}')"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon"><i
                                                            class="la la-close"></i></span>
                                                    <span class="navi-text">Detach Collection
                                                        Group</span>
                                                </a>
                                            @else
                                                <a wire:click="openCreateModal('{{ $collectionTransaction->id }}')"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon"><i
                                                            class="la la-paperclip"></i></span>
                                                    <span class="navi-text">Attach Collection
                                                        Group</span>
                                                </a>
                                            @endif
                                        </li>

                                        @if ($collectionTransaction->balance > 0 && auth()->user()->hasAnyRole(['Super Admin', 'Approver']))
                                            <li class="navi-item">
                                                <a wire:click="confirmCancelTransaction({{ $collectionTransaction->source_id }})"
                                                    class="navi-link" type="submit">
                                                    <span class="navi-icon">
                                                        <i class="las la-window-close"></i>
                                                    </span>
                                                    <span class="navi-text">Cancel Transaction</span>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        @break

                        @case(App\Models\CancelTransaction::class)
                            <div class="dropdown dropdown-inline">
                                <a href="#"
                                    class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="ki ki-bold-more-ver"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                    style="width: 250px">
                                    <ul class="navi navi-hover">
                                        <li class="navi-item">
                                            <a href="{{ route('collections.transactionDetails', [$collection->customer->id, $collectionTransaction->id]) }}"
                                                class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-eye"></i></span>
                                                <span class="navi-text">View Details</span>
                                            </a>
                                        </li>
                                        @if($collectionTransaction->cancelled_cart_id)
                                            <li class="navi-item">
                                                <a href="{{ route('reports.receiptDetail', $collectionTransaction->cancelled_cart_id) }}"
                                                    class="navi-link">
                                                    <span class="navi-icon"><i
                                                            class="la la-receipt"></i></span>
                                                    <span class="navi-text">View Receipt</span>
                                                </a>
                                            </li>
                                        @endif
                                        <li class="navi-item">
                                            <a href="{{ route('collections.histories', [$collection->id, $collectionTransaction->id]) }}"
                                                class="navi-link" target="_blank">
                                                <span class="navi-icon">
                                                    <i class="la la-history"></i>
                                                </span>
                                                <span class="navi-text">History</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            <a wire:click="$emit('openModal', 'modal.remarks', {{ json_encode(['collectionTransactionId' => $collectionTransaction->id]) }})"
                                                wire:key="collection-transaction-{{ $collectionTransaction->id }}-remarks"
                                                class="navi-link cursor-pointer">
                                                <span class="navi-icon"><i
                                                        class="la la-pen"></i></span>
                                                <span class="navi-text">Remarks</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            @if ($collectionTransaction->collection_group_id)
                                                <a wire:click="detach('{{ $collectionTransaction->id }}')"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon"><i
                                                            class="la la-close"></i></span>
                                                    <span class="navi-text">Detach Collection
                                                        Group</span>
                                                </a>
                                            @else
                                                <a wire:click="openCreateModal('{{ $collectionTransaction->id }}')"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon"><i
                                                            class="la la-paperclip"></i></span>
                                                    <span class="navi-text">Attach Collection
                                                        Group</span>
                                                </a>
                                            @endif
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @break

                        @case(App\Models\AmortizationSchedule::class)
                            <div class="dropdown dropdown-inline">
                                <a href="#"
                                    class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                    data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="ki ki-bold-more-ver"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                    style="width: 250px">
                                    <ul class="navi navi-hover">
                                        <li class="navi-item">
                                            <a href="{{ route('collections.transactionDetails', [$collection->customer->id, $collectionTransaction->id]) }}"
                                                class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-eye"></i></span>
                                                <span class="navi-text">View Details</span>
                                            </a>
                                        </li>
                                        @if ($collectionTransaction->balance > 0 && !$collectionTransaction->is_cancelled)
                                            <li class="navi-item">
                                                <a href="{{ route('payments.repayment', [$collection->id, $collectionTransaction->id]) }}"
                                                    class="navi-link">
                                                    <span class="navi-icon"><i
                                                            class="la la-credit-card"></i></span>
                                                    <span class="navi-text">Make Repayment</span>
                                                </a>
                                            </li>
                                        @endif

                                        <li class="navi-item">
                                            <a wire:click="$emit('openModal', 'collection.due-date-form', {{ json_encode(['collectionTransactionId' => $collectionTransaction->id]) }})"
                                                class="navi-link cursor-pointer">
                                                <span class="navi-icon"><i
                                                        class="la la-calendar"></i></span>
                                                <span class="navi-text">Set Due Date</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            <a wire:click="$emit('openModal', 'modal.remarks', {{ json_encode(['collectionTransactionId' => $collectionTransaction->id]) }})"
                                                wire:key="collection-transaction-{{ $collectionTransaction->id }}-remarks"
                                                class="navi-link cursor-pointer">
                                                <span class="navi-icon"><i
                                                        class="la la-pen"></i></span>
                                                <span class="navi-text">Remarks</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            @if ($collectionTransaction->collection_group_id)
                                                <a wire:click="detach('{{ $collectionTransaction->id }}')"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon"><i
                                                            class="la la-close"></i></span>
                                                    <span class="navi-text">Detach Collection
                                                        Group</span>
                                                </a>
                                            @else
                                                <a wire:click="openCreateModal('{{ $collectionTransaction->id }}')"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon"><i
                                                            class="la la-paperclip"></i></span>
                                                    <span class="navi-text">Attach Collection
                                                        Group</span>
                                                </a>
                                            @endif
                                        </li>

                                        <li class="navi-item">
                                            <a href="{{ route('collections.histories', [$collection->id, $collectionTransaction->id]) }}"
                                                class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-history"></i></span>
                                                <span class="navi-text">History</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @break

                        @case(App\Models\Debt::class)
                            <div class="dropdown dropdown-inline">
                                <a href="#"
                                    class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                    data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="ki ki-bold-more-ver"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                    style="width: 250px">
                                    <ul class="navi navi-hover">
                                        <li class="navi-item">
                                            <a href="{{ route('collections.transactionDetails', [$collection->customer->id, $collectionTransaction->id]) }}"
                                                class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-eye"></i></span>
                                                <span class="navi-text">View Details</span>
                                            </a>
                                        </li>
                                        <li class="navi-item">
                                            <a href="{{ route('payments.create', [$collection->id, $collectionTransaction->id]) }}"
                                                class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-credit-card"></i></span>
                                                <span class="navi-text">Make Payment</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            <a href="" class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-eye"></i></span>
                                                <span class="navi-text">View Details</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            <a wire:click="$emit('openModal', 'collection.due-date-form', {{ json_encode(['collectionTransactionId' => $collectionTransaction->id]) }})"
                                                class="navi-link cursor-pointer">
                                                <span class="navi-icon"><i
                                                        class="la la-calendar"></i></span>
                                                <span class="navi-text">Set Due Date</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            <a wire:click="$emit('openModal', 'modal.remarks', {{ json_encode(['collectionTransactionId' => $collectionTransaction->id]) }})"
                                                wire:key="collection-transaction-{{ $collectionTransaction->id }}-remarks"
                                                class="navi-link cursor-pointer">
                                                <span class="navi-icon"><i
                                                        class="la la-pen"></i></span>
                                                <span class="navi-text">Remarks</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            @if ($collectionTransaction->collection_group_id)
                                                <a wire:click="detach('{{ $collectionTransaction->id }}')"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon"><i
                                                            class="la la-minus"></i></span>
                                                    <span class="navi-text">Detach Collection
                                                        Group</span>
                                                </a>
                                            @else
                                                <a wire:click="openCreateModal('{{ $collectionTransaction->id }}')"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon"><i
                                                            class="la la-paperclip"></i></span>
                                                    <span class="navi-text">Attach Collection
                                                        Group</span>
                                                </a>
                                            @endif
                                        </li>

                                        <li class="navi-item">
                                            <a href="{{ route('collections.histories', [$collection->id, $collectionTransaction->id]) }}"
                                                class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-history"></i></span>
                                                <span class="navi-text">History</span>
                                            </a>
                                        </li>

                                        @if ($collectionTransaction->balance > 0)
                                            <li class="navi-item">
                                                <a wire:click="confirm('{{ $collection->customer->id }}', '{{ $collectionTransaction->id }}')"
                                                    class="navi-link" type="submit">
                                                    <span class="navi-icon">
                                                        <i class="las la-window-close"></i>
                                                    </span>
                                                    <span class="navi-text">Cancel Transaction</span>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        @break

                        @case(App\Models\Payment::class)
                            <div class="dropdown dropdown-inline">
                                <a href="#"
                                    class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                    data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="ki ki-bold-more-ver"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                    style="width: 250px">
                                    <ul class="navi navi-hover">
                                        <li class="navi-item">
                                            <a href="{{ route('collections.transactionDetails', [$collection->customer->id, $collectionTransaction->id]) }}"
                                                class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-eye"></i></span>
                                                <span class="navi-text">View Details</span>
                                            </a>
                                        </li>
                                        @php
                                            $parentCollectionTransaction = App\Models\CollectionTransaction::find($collectionTransaction->parent_collection_transaction_id);
                                            $cartId = $parentCollectionTransaction ? $parentCollectionTransaction->source_id : null;
                                        @endphp
                                        @if($cartId)
                                            <li class="navi-item">
                                                <a href="{{ route('reports.receiptDetail', $cartId) }}"
                                                    class="navi-link">
                                                    <span class="navi-icon"><i
                                                        class="fas fa-receipt"></i></span>
                                                    <span class="navi-text">View Receipt</span>
                                                </a>
                                            </li>
                                        @endif
                                        <li class="navi-item">
                                            <a href="{{ route('collections.paymentDetails', [$collection->id, $collectionTransaction->id]) }}"
                                                class="navi-link">
                                                <span class="navi-icon"><i
                                                        class="la la-eye"></i></span>
                                                <span class="navi-text">View Payment Details</span>
                                            </a>
                                        </li>
                                        @if ($collectionTransaction->loan_id)
                                            <li class="navi-item">
                                                <a href="{{ route('loans.printCashReceipt', [$collectionTransaction->id, $collectionTransaction->loan_id]) }}"
                                                    class="navi-link" target="_blank">
                                                    <span class="navi-icon"><i
                                                            class="la la-receipt"></i></span>
                                                    <span class="navi-text">View Cash Receipt</span>
                                                </a>
                                            </li>
                                        @else
                                            <li class="navi-item">
                                                <a href="{{ route('payments.receipt', [$collection->customer->id, $collectionTransaction->source_id]) }}"
                                                    class="navi-link">
                                                    <span class="navi-icon"><i
                                                            class="la la-receipt"></i></span>
                                                    <span class="navi-text">View Payment Receipt</span>
                                                </a>
                                            </li>
                                        @endif

                                        @if ($collectionTransaction->source_type == App\Models\Payment::class)
                                            <li class="navi-item">
                                                <a wire:click="confirmRevertPayment({{ $collectionTransaction->id }})"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon">
                                                        <i class="la la-undo-alt"></i>
                                                    </span>
                                                    <span class="navi-text">
                                                        Revert Payment
                                                    </span>
                                                </a>
                                            </li>

                                            @if ($payment->receipt_type)
                                                <li class="navi-item">
                                                    <a wire:click="confirmRemoveReceipt({{ $collectionTransaction->id }})"
                                                        class="navi-link cursor-pointer">
                                                        <span class="navi-icon"><i
                                                                class="la la-close"></i></span>
                                                        <span class="navi-text">Remove Receipt</span>
                                                    </a>
                                                </li>
                                            @else
                                                <li class="navi-item">
                                                    <a wire:click="$emit('openModal', 'collection.add-receipt-form', {{ json_encode(['collectionTransactionId' => $collectionTransaction->id]) }})"
                                                        class="navi-link cursor-pointer">
                                                        <span class="navi-icon"><i
                                                                class="flaticon-add icon-md"></i></span>
                                                        <span class="navi-text">Add Receipt</span>
                                                    </a>
                                                </li>
                                            @endif
                                        @endif
                                        @php
                                            $payment = App\Models\Payment::find($collectionTransaction->source_id);
                                        @endphp
                                        @if ($payment->payment_type == App\Enums\PaymentType::CHECK && !$payment->is_bounced_check)
                                            <li class="navi-item">
                                                <a wire:click="confirmBounceCheck({{ $collectionTransaction->id }})"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon">
                                                        <i class="la la-money-check icon-md"></i>
                                                    </span>
                                                    <span class="navi-text">Mark as Bounced
                                                        Check</span>
                                                </a>
                                            </li>
                                        @endif

                                        <li class="navi-item">
                                            @if ($collectionTransaction->collection_group_id)
                                                <a wire:click="detach('{{ $collectionTransaction->id }}')"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon"><i
                                                            class="la la-minus"></i></span>
                                                    <span class="navi-text">Detach Collection
                                                        Group</span>
                                                </a>
                                            @else
                                                <a wire:click="openCreateModal('{{ $collectionTransaction->id }}')"
                                                    class="navi-link cursor-pointer">
                                                    <span class="navi-icon"><i
                                                            class="la la-paperclip"></i></span>
                                                    <span class="navi-text">Attach Collection
                                                        Group</span>
                                                </a>
                                            @endif
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @break

                        @default
                    @endswitch
                </td>
            </tr>
        @endforeach
    </tbody>
</table>