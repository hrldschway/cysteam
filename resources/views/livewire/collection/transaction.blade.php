<div>
    <x-jet-dialog-modal wire:model="isModal">
        <x-slot name="title">
            Attach Collection Group
        </x-slot>
        <x-slot name="content">
            @include('livewire.collection.attach-collection-group')
        </x-slot>
    </x-jet-dialog-modal>
    <h1>Statement of Account</h1>
    <div class="card-toolbar text-right m-2 offset-md-4 d-flex justify-content-end">
        <div class="card-toolbar">
            <a href="{{ route('collections.collectionGroups', $collection->customer->id) }}" class="btn btn-primary mr-5">
                <span class="navi-icon">
                    <i class="la la-plus"></i>
                </span>
                <span class="navi-text">
                    Create Collection Group
                </span>
            </a>
            <div class="dropdown dropdown-inline">
                <a href="#" class="btn btn-white no-printme m-1 dropdown-toggle" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    Quick Actions
                </a>
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 350px">
                    <!--begin::Navigation-->
                    <ul class="navi navi-hover">
                        <li class="navi-header pb-1">
                            <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                                Select Action:
                            </span>
                        </li>
                        <li class="navi-item">
                            <a href="{{ route('collections.export', [
                                $collection->id,
                                $selectedFilter,
                                $selectedCollectionGroup,
                                'startDate' => $startDateRange,
                                'endDate' => $endDateRange,
                            ]) }}"
                                class="navi-link">
                                <span class="navi-icon">
                                    <i class="la la-download"></i>
                                </span>
                                <span class="navi-text">Export</span>
                            </a>
                        </li>

                        <li class="navi-item">
                            <a wire:click="checkIfCanGenerateStatementOfAccountExport" class="navi-link cursor-pointer">
                                <span class="navi-icon">
                                    <i class="la la-download"></i>
                                </span>
                                <span class="navi-text">
                                    Export Itemized Statement of Account
                                </span>
                            </a>
                        </li>

                        <li class="navi-item">
                            <a href="{{ route('documentHistories.index', ['documentType' => Str::slug(App\Enums\DocumentHistoryTypeEnum::STATEMENT_OF_ACCOUNT), 'source' => $collection->customer_id]) }}"
                                class="navi-link" target="_blank">
                                <span class="navi-icon">
                                    <i class="la la-file-excel"></i>
                                </span>
                                <span class="navi-text">
                                    View Statement Of Account Excel Exports
                                </span>
                            </a>
                        </li>

                        <li class="navi-item">
                            <a href="{{ route('medias.show', ['customers', $collection->customer->id]) }}"
                                class="navi-link">
                                <span class="navi-icon">
                                    <i class="la la-eye"></i>
                                </span>
                                <span class="navi-text">
                                    View Documents
                                </span>
                            </a>
                        </li>

                        <li class="navi-item">
                            <a href="{{ route('debts.index', ['from' => url()->current(), 'customerId' => $collection->customer->id]) }}"
                                class="navi-link">
                                <span class="navi-icon">
                                    <i class="la la-plus"></i>
                                </span>
                                <span class="navi-text">
                                    Create Debt
                                </span>
                            </a>
                        </li>
                    </ul>
                    <!--end::Navigation-->
                </div>
            </div>

            <div class="mt-2">
                @if ($pendingDocumentHistoryId && !$pendingDocumentHistoryFilePath)
                    <div wire:poll="checkPendingDocumentHistory({{ $pendingDocumentHistoryId }})">
                    </div>
                @endif

                @if ($pendingDocumentHistoryFilePath)
                    <div class="alert alert-success cursor-pointer" role="alert">
                        Your requested statement of account document is now ready!
                        <a href="{{ $completedDocumentHistoryDocumentLink }}" class="alert-link">
                            Download
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card card-custom mb-10">
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">
                                            Customer
                                        </span>
                                    </td>
                                    <td class="align-top">
                                        <a class="d-flex flex-col"
                                            href="{{ route('customers.show', $collection->customer->id) }}">
                                            @switch(1)
                                                @case(env('LENDING'))
                                                    <span class="text-md font-weight-bolder">
                                                        {{ $collection->customer->name }}
                                                    </span>
                                                    @if ($collection->customer->company)
                                                        <span class="text-sm text-muted">
                                                            {{ $collection->customer->company }}
                                                        </span>
                                                    @endif
                                                @break

                                                @case(env('RETAIL'))
                                                    <span class="text-md font-weight-bolder">
                                                        {{ $collection->customer->name }}
                                                    </span>
                                                    @if ($collection->customer->company)
                                                        <span class="text-sm text-muted">
                                                            {{ $collection->customer->company }}
                                                        </span>
                                                    @endif
                                                @break

                                                @default
                                                    @if (env('DISTRIBUTOR_POS'))
                                                        <span class="text-md font-weight-bolder">
                                                            {{ $collection->customer->company }}
                                                        </span>
                                                        @if ($collection->customer->extension_name)
                                                            <span class="text-sm text-muted">
                                                                {{ $collection->customer->extension_name }}
                                                            </span>
                                                        @endif
                                                    @else
                                                        <span class="text-md font-weight-bolder">
                                                            {{ $collection->customer->personnel_name }}
                                                        </span>
                                                        @if ($collection->customer->company)
                                                            <span class="text-sm text-muted">
                                                                {{ $collection->customer->company }}
                                                            </span>
                                                        @endif
                                                    @endif
                                            @endswitch
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Balance</span>
                                    </td>
                                    <td class="align-top">
                                        {{-- @money($collection->balance ?? 0, 'PHP') --}}
                                        @money($totalBalance ?? 0, 'PHP')
                                    </td>
                                </tr>

                                @if (env('LENDING'))
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Total Principal Amount Paid</span>
                                        </td>
                                        <td class="align-top">
                                            @money($totalPrincipalAmountPaid ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Total Interest Amount Paid</span>
                                        </td>
                                        <td class="align-top">
                                            @money($totalInterestAmountPaid ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Total VAT Amount Paid</span>
                                        </td>
                                        <td class="align-top">
                                            @money($totalVatAmountPaid ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Total Penalty Amount Paid</span>
                                        </td>
                                        <td class="align-top">
                                            @money($totalPenaltyAmountPaid ?? 0, 'PHP')
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Total Amount Paid</span>
                                    </td>
                                    <td class="align-top">
                                        @money($totalAmountPaid ?? 0, 'PHP')
                                    </td>
                                </tr>

                                @if ($loans->isNotEmpty())
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">
                                                Loans
                                            </span>
                                        </td>
                                        <td class="align-top">
                                            @foreach ($loans as $loan)
                                                <a href="{{ route('loans.show', $loan->id) }}" target="_blank"
                                                    class="label label-lg label-light-primary font-weight-bold label-inline whitespace-no-wrap">
                                                    {{ $loan->loan_number }}
                                                </a>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endif
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Transactions
                </h3>
            </div>
            <div class="card-toolbar d-flex justify-content-end align-items-center col-md-8 px-0">
                <div class="d-flex mr-7">
                    <label class="checkbox checkbox-square">
                        <input wire:model="isIncludedFullyPaid" type="checkbox" name="Checkboxes13_1">
                        <span class="mr-2"></span>Include fully paid</label>
                </div>
                <div class="d-flex rounded border border-gray-500 p-1">
                    <div wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model.lazy="dateFilter" id="date-filter" name="date-filter"
                                class="form-control searchable-select">
                                <option value="due_date_at">Filter by due date</option>
                                <option value="created_at">Filter by date created</option>
                            </select>
                        </div>
                    </div>
                    <div wire:ignore>
                        <a class="btn btn-sm font-weight-bold" id="kt_dashboard_daterangepicker"
                            data-toggle="tooltip" title="Select Due Date daterange" data-placement="left">
                            <span class="text-muted font-size-base font-weight-bold"
                                id="kt_dashboard_daterangepicker_title">Custom Date</span>
                            <span class="text-primary font-size-base font-weight-bolder"
                                id="kt_dashboard_daterangepicker_date">
                                @if (request()->start)
                                    {{ date('M j', strtotime(request()->start)) . ' - ' }}
                                @endif

                                @if (request()->end)
                                    {{ date('M j', strtotime(request()->end)) }}
                                @endif
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 d-flex mt-5">
            <div class="col-md-4">
                <div wire:ignore>
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model="selectedCollectionGroup" name="collectionGroupFilter"
                            id="collectionGroupFilter" class="form-control searchable-select">
                            <option value="All">All</option>
                            @foreach ($collectionGroups as $collectionGroup)
                                <option value="{{ $collectionGroup->id }}">{{ $collectionGroup->name }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Collection Group
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div wire:ignore>
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model="selectedFilter" name="filter" id="filter"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            @if(env('LENDING'))
                                <option value="amortization">Amortization</option>
                                <option value="principal">Principal</option>
                                <option value="interest">Interest</option>
                                <option value="vat">VAT</option>
                                <option value="loan-charges">Loan Charges</option>
                                <option value="loan-penalty">Loan Penalty</option>
                            @endif
                            <option value="payment">Payment</option>
                            <option value="unpaid">Unpaid</option>
                            <option value='partiallyPaid'>Partially Paid</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Filter
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div wire:ignore>
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model="sortBy" name="sort" id="sort"
                            class="form-control searchable-select">
                            <optgroup label="Due date">
                                <option value="due-date-at-asc">Due date ascending</option>
                                <option value="due-date-at-desc">Due date descending</option>
                            </optgroup>
                            <optgroup label="Created at">
                                <option value="created-at-asc">Created at ascending</option>
                                <option value="created-at-desc">Created at descending</option>
                            </optgroup>
                            <optgroup label="Payment at">
                                <option value="payment-at-asc">Payment at ascending</option>
                                <option value="payment-at-desc">Payment at descending</option>
                            </optgroup>
                            <optgroup label="Balance">
                                <option value="balance-asc">Balance ascending</option>
                                <option value="balance-desc">Balance descending</option>
                            </optgroup>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Sort by<i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body pt-0">
            <div wire:loading class="col-md-12 my-3">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    @if ($collectionTransactions->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Transaction</th>
                                    <th>Group</th>
                                    <th>Amount</th>
                                    <th>Balance</th>
                                    <th>Due Date At</th>
                                    <th>Payment At</th>
                                    <th>Remarks</th>
                                    <th>Created At</th>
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
                                                    @endswitch
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-top">
                                            @if ($collectionTransaction->collection_group_name)
                                                <span
                                                    class="label label-lg label-light-primary font-weight-bold label-inline whitespace-no-wrap">
                                                    {{ $collectionTransaction->collection_group_name }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="align-top">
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
                                                        <div class="d-flex flex-col bg-gray-100 p-2 rounded-sm">
                                                            <div class="d-flex flex-col mb-1 line-height-sm">
                                                                <span class="text-dark-50 text-xs whitespace-no-wrap">Principal
                                                                    Amount</span>
                                                                <span class="text-dark-75 text-xs">@money($collectionTransaction->amortization_principal_amount ?? 0, 'PHP')</span>
                                                            </div>
                                                            <div class="d-flex flex-col mb-1 line-height-sm">
                                                                <span class="text-dark-50 text-xs">Interest:</span>
                                                                <span class="text-dark-75 text-xs">@money($collectionTransaction->amortization_interest ?? 0, 'PHP')</span>
                                                            </div>
                                                            <div class="d-flex flex-col mb-1 line-height-sm">
                                                                <span class="text-dark-50 text-xs">VAT:</span>
                                                                <span class="text-dark-75 text-xs">@money($collectionTransaction->amortization_vat ?? 0, 'PHP')</span>
                                                            </div>
                                                        </div>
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
                                                {{ date('F j, Y', strtotime($collectionTransaction->due_date_at)) }}
                                            @endif
                                        </td>
                                        <td class="align-top">
                                            @if ($collectionTransaction->due_date_at && $collectionTransaction->is_payment)
                                                {{ date('F j, Y', strtotime($collectionTransaction->due_date_at)) }}
                                            @endif
                                        </td>
                                        <td class="align-top">
                                            {{ $collectionTransaction->remarks }}
                                        </td>
                                        <td class="align-top">
                                            {{ date('F j, Y', strtotime($collectionTransaction->created_at)) }}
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

                                                                @if ($collectionTransaction->balance > 0)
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

                                                @case(App\Models\LoanPenalty::class)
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
                                                                    <a href="{{ route('payments.penaltyPayment', [$collection->id, $collectionTransaction->id]) }}"
                                                                        class="navi-link">
                                                                        <span class="navi-icon"><i
                                                                                class="la la-credit-card"></i></span>
                                                                        <span class="navi-text">Make Penalty Payment</span>
                                                                    </a>
                                                                </li>

                                                                @if ($collectionTransaction->source_type == App\Models\Payment::class)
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
                                                                                        class="la la-plus"></i></span>
                                                                                <span class="navi-text">Add Receipt</span>
                                                                            </a>
                                                                        </li>
                                                                    @endif
                                                                @endif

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
                                                                    <a href="{{ route('collections.paymentDetails', [$collection->id, $collectionTransaction->id]) }}"
                                                                        class="navi-link">
                                                                        <span class="navi-icon"><i
                                                                                class="la la-eye"></i></span>
                                                                        <span class="navi-text">View Details</span>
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
                                                                            <span class="navi-text">View Receipts</span>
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
                                                                                        class="la la-plus"></i></span>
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
                        @if (method_exists($collectionTransactions, 'links'))
                            <div class="w-100 d-flex justify-content-center">
                                {{ $collectionTransactions->links() }}
                            </div>
                        @endif
                    @else
                        <div class="w-100 d-flex justify-content-center">
                            <div class="d-flex flex-col align-items-center">
                                <span class="svg-icon svg-icon-primary svg-icon-8x">
                                    <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24" />
                                            <path
                                                d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                                fill="#000000" opacity="0.3" />
                                            <path
                                                d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                                fill="#000000" />
                                        </g>
                                    </svg>
                                    <!--end::Svg Icon-->
                                </span>
                                <span class="text-lg text-dark mt-5">No results found.</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderCollectionGroupSelect();
            renderFilterSelect();
            renderSortSelect();
            renderDateFilterSelect();

            window.addEventListener('void-cart-password-input', function(event) {
                Swal.fire({
                    title: 'Cancel Transaction?',
                    icon: 'warning',
                    type: 'warning',
                    html: '<input id="void-cart-password" type="password" placeholder="Enter password." class="swal2-input">',
                    customClass: 'swal2-overflow',
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'Cancel',
                    showCancelButton: true,
                    showCloseButton: false,
                    reverseButtons: true,
                    preConfirm: function() {
                        return new Promise((resolve, reject) => {
                            const cartId = event.detail.cart.id;
                            @this.validateVoidPassword(
                                cartId, {
                                    'password': $('#void-cart-password').val()
                                }
                            ).then(validationMessage => {
                                if (validationMessage) {
                                    swal.showValidationMessage(
                                        validationMessage);
                                    Swal.enableButtons();
                                } else {
                                    swal.resetValidationMessage();
                                    resolve({
                                        'password': $(
                                                '#void-cart-password')
                                            .val(),
                                    });
                                }
                            });
                        });
                    },
                }).then(function(result) {
                    if (result.value) {
                        @this.cancelTransaction(event.detail.cart)
                    }
                });
            });

            window.addEventListener('bounce-check-password-input', function(event) {
                Swal.fire({
                    title: 'Bounce Check?',
                    icon: 'warning',
                    type: 'warning',
                    html: '<input id="bounce-check-password" type="password" placeholder="Enter password." class="swal2-input">',
                    customClass: 'swal2-overflow',
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'Cancel',
                    showCancelButton: true,
                    showCloseButton: false,
                    reverseButtons: true,
                    preConfirm: function() {
                        return new Promise((resolve, reject) => {
                            const collectionTransactionId = event.detail
                                .collectionTransactionId;
                            @this.validateBounceCheckPassword(
                                collectionTransactionId, {
                                    'password': $('#bounce-check-password').val()
                                }
                            ).then(validationMessage => {
                                if (validationMessage) {
                                    swal.showValidationMessage(
                                        validationMessage);
                                    Swal.enableButtons();
                                } else {
                                    swal.resetValidationMessage();
                                    resolve({
                                        'password': $(
                                            '#bounce-check-password'
                                        ).val(),
                                    });
                                }
                            });
                        });
                    },
                }).then(function(result) {
                    if (result.value) {
                        @this.bounceCheck(event.detail.collectionTransactionId)
                    }
                });
            });
        });

        function renderCollectionGroupSelect() {
            $('#collectionGroupFilter').select2({
                placeholder: 'Select payment status.',
                width: "100%",
            });

            $('#collectionGroupFilter').on('change', function(e) {
                @this.set('selectedCollectionGroup', e.target.value);
            });
        }

        function renderFilterSelect() {
            $('#filter').select2({
                placeholder: 'Select payment status.',
                width: "100%",
            });

            $('#filter').on('change', function(e) {
                @this.set('selectedFilter', e.target.value);
            });
        }

        function renderSortSelect() {
            $('#sort').select2({
                placeholder: 'Select payment status.',
                width: "100%",
            });

            $('#sort').on('change', function(e) {
                @this.set('sortBy', e.target.value);
            });
        }

        function renderDateFilterSelect() {
            $('#date-filter').select2({
                placeholder: 'Select payment status.',
                width: "100%",
            });

            $('#date-filter').on('change', function(e) {
                @this.set('dateFilter', e.target.value);
            });
        }

        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Cancel Transaction!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Confirm!",
                cancelButtonText: "Cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmCancel(event.detail.customerId, event.detail.collectionTransactionId);
                }
            });
        });

        window.addEventListener('swal:confirmDetach', event => {
            Swal.fire({
                title: "Detach Collection Group!",
                text: "Are you sure you want to do this?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Confirm!",
                cancelButtonText: "Cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDetach(event.detail.collectionTransactionId);
                }
            });
        });

        $(function() {
            var start = moment("{{ request()->start ?? now() }}");
            var end = moment("{{ request()->end ?? now() }}");
            var startDate = "";
            var endDate = "";

            function cb(start, end, label) {
                var title = '';
                var range = '';

                if ((end - start) < 100 || label == 'Today') {
                    title = 'Today:';
                    range = start.format('MMM D');
                } else {
                    range = start.format('MMM D') + ' - ' + end.format('MMM D');
                }

                $('#kt_dashboard_daterangepicker_date').html(range);
                $('#kt_dashboard_daterangepicker_title').html(title);
            }

            $('#kt_dashboard_daterangepicker').daterangepicker({
                startDate: start,
                endDate: end,
                opens: 'left',
                buttonClasses: ['btn btn-default'],
                applyClass: 'btn-small btn-primary',
                cancelClass: 'btn-small',
                format: 'YYYY-MM-DD',
                separator: ' to ',
                locale: {
                    applyLabel: 'Submit',
                    fromLabel: 'From',
                    toLabel: 'To',
                    customRangeLabel: 'Custom Range',
                    monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August',
                        'September', 'October', 'November', 'December'
                    ],
                    firstDay: 1
                }
            }, function(start, end, label) {
                startDate = start;
                endDate = end;
                @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
                @this.set('endDateRange', endDate.format('YYYY-MM-DD'));
                cb(start, end, '');
            });

            $(document).on('click', '.daterangepicker .applyBtn', function(e) {
                @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
                @this.set('endDateRange', endDate.format('YYYY-MM-DD'));
                if (!startDate) {
                    @this.set('endDateRange', start.format('YYYY-MM-DD'));
                }
            });
        });

        window.addEventListener('revert-payment-input', function(event) {
            Swal.fire({
                title: 'Revert Payment?',
                icon: 'warning',
                type: 'warning',
                html: '<input id="revert-payment-password-input" type="password" placeholder="Enter password." class="swal2-input" autofocus>',
                customClass: 'swal2-overflow',
                confirmButtonText: 'Revert',
                cancelButtonText: 'Cancel',
                showCancelButton: true,
                showCloseButton: false,
                reverseButtons: true,
                preConfirm: function() {
                    return new Promise((resolve, reject) => {
                        const collectionTransactionId = event.detail.collectionTransactionId;
                        @this.validateRevertPaymentPassword(
                            collectionTransactionId, {
                                'password': $('#revert-payment-password-input').val()
                            }
                        ).then(validationMessage => {
                            if (validationMessage) {
                                swal.showValidationMessage(validationMessage);
                                Swal.enableButtons();
                            } else {
                                swal.resetValidationMessage();
                                resolve({
                                    'password': $(
                                            '#revert-payment-password-input')
                                        .val(),
                                });
                            }
                        });
                    });
                },
            }).then(function(result) {
                if (result.value) {
                    @this.revertCollectionTransactionPayment(
                        event.detail.collectionTransactionId,
                        result.value
                    );
                }
            });
        });
    </script>
@endpush
