<div>
    <div class="card card-custom gutter-b">
        <div class="card-body">
            <div class="d-flex @if(config('modules.lending')) mb-9 @endif">
                <div class="flex-shrink-0 mr-7 mt-lg-0 mt-3">
                    @if($payable->partner_type == App\Models\Customer::class)
                        @if($payable->partner->file)
                            <a href="{{ $payable->partner->file }}" class="symbol symbol-50 symbol-lg-120" target="_blank">
                                <img src="{{ $payable->partner->file }}" alt="image" style="
                                    max-height: 120px;
                                    min-height: 120px;
                                    max-width: 120px;
                                    min-width: 120px;
                                    object-fit: cover;">
                            </a>
                        @endif
                    @else
                        <div class="symbol symbol-50 symbol-lg-120 symbol-light-primary">
                            <span class="font-size-h1 symbol-label font-weight-boldest">
                                {{ getNameInitials($payable->partner_name) }}
                            </span>
                        </div>
                    @endif
                </div>

                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between flex-wrap mt-1">
                        <div class="w-100 d-flex justify-content-between align-items-start">
                            <div class="d-flex">
                                @switch($payable->partner_type)
                                    @case(App\Models\Customer::class)
                                        <a target="_blank" class="d-flex flex-col"
                                            href="{{ route('customers.show', $payable->partner->id) }}">
                                            <span class="text-dark-75 text-hover-primary line-height-sm font-size-h5 font-weight-bold mr-3">{{ $payable->partner_name }}</span>
                                            <span class="text-muted text-sm font-weight-bold">{{ class_basename($payable->partner_type) }}</span>
                                        </a>
                                        @break

                                    @case(App\Models\Supplier::class)
                                        <a target="_blank" class="d-flex flex-col"
                                            href="{{ route('suppliers.show', $payable->partner->id) }}">
                                            <span class="text-dark-75 text-hover-primary line-height-sm font-size-h5 font-weight-bold mr-3">{{ $payable->partner_name }}</span>
                                            <span class="text-muted text-sm font-weight-bold">{{ class_basename($payable->partner_type) }}</span>
                                        </a>
                                        @break

                                    @case(App\Models\Employee::class)
                                        <a target="_blank" class="d-flex flex-col"
                                            href="{{ route('employees.show', $payable->partner->id) }}">
                                            <span class="text-dark-75 text-hover-primary line-height-sm font-size-h5 font-weight-bold mr-3">{{ $payable->partner_name }}</span>
                                            <span class="text-muted text-sm font-weight-bold">{{ class_basename($payable->partner_type) }}</span>
                                        </a>
                                        @break

                                    @case(App\Models\Asset::class)
                                        <a target="_blank" class="d-flex flex-col"
                                            href="{{ route('assets.show', $payable->partner->id) }}">
                                            <span class="text-dark-75 text-hover-primary line-height-sm font-size-h5 font-weight-bold mr-3">{{ $payable->partner_name }}</span>
                                            <span class="text-muted text-sm font-weight-bold">{{ class_basename($payable->partner_type) }}</span>
                                        </a>
                                        @break
                                @endswitch
                                <a href="#">
                                    <i class="flaticon2-correct text-success font-size-h5"></i>
                                </a>
                            </div>
                            <div class="d-flex align-items-start">
                                <div class="dropdown dropdown-inline">
                                    <a href="#" class="btn btn-primary font-weight-bolder no-printme m-1 dropdown-toggle"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Quick Actions</a>
                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 350px">
                                        <!--begin::Navigation-->
                                        <ul class="navi navi-hover">
                                            <li class="navi-header pb-1">
                                                <span class="text-primary text-uppercase font-weight-bold font-size-sm">Select Action:</span>
                                            </li>
                                            <li class="navi-item">
                                                <a href="{{ route('payables.exportPayableTransaction', ['payableId' => $payable->id]) }}"
                                                    class="navi-link">
                                                    <span class="navi-icon">
                                                        <i class="la la-download"></i>
                                                    </span>
                                                    <span class="navi-text">Export</span>
                                                </a>
                                            </li>
                                            <li class="navi-item">
                                                <a href="{{ route('expenses.create', ['payable' => $payable->id]) }}"
                                                    class="navi-link">
                                                    <span class="navi-icon">
                                                        <i class="flaticon-add icon-md"></i>
                                                    </span>
                                                    <span class="navi-text">Create Expenses</span>
                                                </a>
                                            </li>
                                        </ul>
                                        <!--end::Navigation-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-wrap justify-content-between mt-1" style="width: 65%">
                        <div class="d-flex flex-column flex-grow-1 pr-8">
                            <div class="d-flex flex-wrap mb-4">
                                @if($payable->partner->email)
                                    <span class="text-dark-50 font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <i class="flaticon2-new-email mr-2 font-size-lg"></i>
                                        {{ $payable->partner->email }}
                                    </span>
                                @endif
                                @if($payable->partner->contacts)
                                    <span class="text-dark-50 font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                        <i class="flaticon2-phone mr-2 font-size-lg"></i>
                                        {{ $payable->partner->contacts }}
                                    </span>
                                @endif
                                @if($payable->partner->address)
                                    <span class="text-dark-50 font-weight-bold">
                                        <i class="flaticon2-placeholder mr-2 font-size-lg"></i>
                                        {{ $payable->partner->address }}
                                    </span>
                                @endif
                            </div>
                            <div class="d-flex">
                                <div class="d-flex align-items-center mr-10 mb-2">
                                    <span class="mr-4">
                                        <i class="flaticon-piggy-bank display-4 text-muted font-weight-bold"></i>
                                    </span>
                                    <div class="d-flex flex-column text-dark-75">
                                        <span class="font-weight-bolder font-size-sm">Balance</span>
                                        <span class="font-weight-bolder font-size-h5">
                                        <span class="text-dark-50 font-weight-bold">@money($payable->balance ?? 0, 'PHP')
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mr-5 mb-2">
                                    <span class="mr-4">
                                        <i class="la la-money-bill-alt display-4 text-muted font-weight-bold"></i>
                                    </span>
                                    <div class="d-flex flex-column text-dark-75">
                                        <span class="font-weight-bolder font-size-sm">Total Amount Paid</span>
                                        <span class="font-weight-bolder font-size-h5">
                                        <span class="text-dark-50 font-weight-bold">@money($totalAmountPaid ?? 0, 'PHP')
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Transactions
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedPayableTransaction" name="payableTransaction"
                            id="payableTransaction" class="form-control searchable-select input-group-text">
                            <option value="All">All</option>
                            <option value="outstandingBalance">Outstanding Balance</option>
                            <option value="isDisbursement">Disbursement</option>
                            <option value="isExpense">Expenses</option>
                            <option value="isLoan">Loans</option>
                            <option value="isPayroll">Payrolls</option>
                            <option value="isPurchaseOrder">Purchase Order</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Filter
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            
                <div wire:ignore>
                    <a class="btn btn-sm font-weight-bold" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                        title="Select Due Date daterange" data-placement="left">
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

        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <table
                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <thead>
                        <tr class="text-nowrap">
                            <th>Transaction</th>
                            <th>Particulars</th>
                            <th>Amount</th>
                            <th>Balance</th>
                            <th>Bank Details</th>
                            <th>Due Date At</th>
                            <th>Remarks</th>
                            <th>Created At</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payableTransactions as $payableTransaction)
                            <tr>
                                <td>
                                    @switch($payableTransaction->source_type)
                                        @case(App\Models\PurchaseOrder::class)
                                            <a
                                                href="{{ route('purchaseOrders.show', $payableTransaction->source->id) }}">
                                                <span> Purchase Order </span>
                                            </a>
                                        @break

                                        @case(App\Models\Expense::class)
                                            <a href="{{ route('expenses.show', $payableTransaction->source->id) }}">
                                                <span> Expenses </span>
                                            </a>
                                        @break

                                        @case(App\Models\AssetMaintenance::class)
                                            @php
                                                $assetMaintenance = App\Models\AssetMaintenance::find($payable->partner->id);
                                            @endphp
                                            <a href="{{ route('assets.maintenanceDetails', [$assetMaintenance->asset_id, $payable->partner->id]) }}">
                                                <span> Asset Maintenance </span>
                                            </a>
                                        @break

                                        @case(App\Models\Disbursement::class)
                                            <span> Disbursement </span><br>
                                            <span class="text-muted"> Payment to:
                                                <span class="text-info">
                                                    @switch($payableTransaction->source->payableTransaction->source_type)
                                                        @case(App\Models\PurchaseOrder::class)
                                                            {{ $payableTransaction->source->payableTransaction->source->name }}
                                                            ({{ $payableTransaction->source->payableTransaction->source->purchase_order_no }})
                                                        @break

                                                        @case(App\Models\Liquidation::class)
                                                            {{ $payableTransaction->source->payableTransaction->source->pettyCash->purpose }}
                                                            ({{ $payableTransaction->source->payableTransaction->source->series_id }})
                                                        @break

                                                        @case(App\Models\EmployeeLoan::class)
                                                            {{ $payableTransaction->source->payableTransaction->source->title }}
                                                        @break

                                                        @default
                                                            {{ $payableTransaction->source->payableTransaction->source->particulars }}
                                                    @endswitch
                                                </span>
                                            </span>
                                        @break

                                        @case(App\Models\BadOrder::class)
                                            <a
                                                href="{{ route('cart.details', $payableTransaction->source->cartItem->cart_id) }}">
                                                <span> Bad Order </span>
                                            </a>
                                        @break

                                        @case(App\Models\Refund::class)
                                            <a
                                                href="{{ route('cart.details', $payableTransaction->source->cartItem->cart_id) }}">
                                                <span> Refund </span>
                                            </a>
                                        @break

                                        @case(App\Models\CancelTransaction::class)
                                            <span> Cancel </span><br>
                                            <span class="text-muted"> Cancelled:
                                                <span class="text-info">
                                                    @if ($payableTransaction->reference->source_type == 'App\Models\PurchaseOrder')
                                                        {{ $payableTransaction->reference->source->name }}
                                                        ({{ $payableTransaction->reference->source->purchase_order_no }})
                                                    @else
                                                        {{ $payableTransaction->reference->source->particulars }}
                                                    @endif
                                                </span>
                                            </span>
                                        @break

                                        @case(App\Models\Liquidation::class)
                                            <a
                                                href="{{ route('pettyCashes.show', $payableTransaction->source->pettyCash->id) }}">
                                                <span> Petty Cash </span>
                                            </a>
                                        @break

                                        @case(App\Models\Payroll::class)
                                            <a href="{{ route('payrolls.show', $payableTransaction->source_id) }}">
                                                <span> Payroll </span>
                                            </a>
                                        @break

                                        @case(App\Models\CashAdvanceTransaction::class)
                                            <a href="{{ route('cashAdvances.show', $payableTransaction->source->cash_advance_id) }}"
                                                target="_blank">
                                                <span> Cash Advance </span>
                                            </a>
                                        @break

                                        @case(App\Models\EmployeeLoan::class)
                                            <a href="{{ route('employeeLoans.show', $payableTransaction->source->id) }}">
                                                <span> Loan </span>
                                            </a>
                                            @break
                                    @endswitch
                                </td>

                                <td>
                                    @switch($payableTransaction->source_type)
                                        @case(App\Models\BadOrder::class)
                                            {{ $payableTransaction->source->remarks }}
                                        @break

                                        @case(App\Models\Refund::class)
                                            {{ $payableTransaction->source->remarks }}
                                        @break

                                        @case(App\Models\Expense::class)
                                            {{ $payableTransaction->source->particulars }}
                                        @break

                                        @case(App\Models\Disbursement::class)
                                            {{ $payableTransaction->source->particulars }}
                                        @break

                                        @case(App\Models\PurchaseOrder::class)
                                            {{ $payableTransaction->source->name }}
                                            ({{ $payableTransaction->source->purchase_order_no }})
                                        @break

                                        @case(App\Models\Liquidation::class)
                                            {{ $payableTransaction->source->pettyCash->purpose }}
                                            ({{ $payableTransaction->source->series_id }})
                                        @break

                                        @case(App\Models\CashAdvanceTransaction::class)
                                            {{ $payableTransaction->source->description }}
                                        @break

                                        @case(App\Models\AssetMaintenance::class)
                                            {{ $payableTransaction->source->description }}
                                        @break

                                        @case(App\Models\EmployeeLoan::class)
                                            {{ $payableTransaction->source->title }}
                                        @break

                                        @default
                                            {{ $payableTransaction->source->particulars }}
                                        @break
                                    @endswitch
                                </td>

                                <td>
                                    @if ($payableTransaction->source_type != 'App\Models\Disbursement' && $payableTransaction->source_type != 'App\Models\CancelTransaction')
                                        @money($payableTransaction->amount ?? 0, 'PHP')
                                    @else
                                        -@money($payableTransaction->amount ?? 0, 'PHP')
                                    @endif
                                </td>

                                <td>
                                    @if ($payableTransaction->source_type != 'App\Models\Disbursement' && $payableTransaction->source_type != 'App\Models\CancelTransaction')
                                        @money($payableTransaction->balance ?? 0, 'PHP')
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex flex-column">
                                        <span>{{ $payableTransaction->source->bank_name }}</span>
                                        <span>{{ $payableTransaction->source->check_number }}</span>
                                    </div>
                                </td>

                                <td>
                                    @if ($payableTransaction->due_date_at)
                                        {{ Carbon\Carbon::parse($payableTransaction->due_date_at)->format('M j, Y') }}
                                    @endif
                                </td>

                                <td>
                                    @if ($payableTransaction->created_at)
                                        {{ $payableTransaction->remarks }}
                                    @endif
                                </td>

                                <td>
                                    {{ Carbon\Carbon::parse($payableTransaction->created_at)->format('M j, Y') }}
                                </td>

                                <td class="text-right">
                                    @if ($payableTransaction->type != 'cancel')
                                        <div class="dropdown dropdown-inline">
                                            <a href="#"
                                                class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                style="">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('payables.transactionDetails', [$payable->id, $payableTransaction->id]) }}"
                                                            class="navi-link">
                                                            <span class="navi-icon"><i
                                                                    class="la la-eye"></i></span>
                                                            <span class="navi-text">
                                                                View Details
                                                            </span>
                                                        </a>
                                                    </li>
                                                    @if ($payableTransaction->source_type != 'App\Models\Disbursement')
                                                        <li class="navi-item">
                                                            <a href="{{ route('payables.histories', [$payable->id, $payableTransaction->id]) }}"
                                                                class="navi-link">
                                                                <span class="navi-icon"><i
                                                                        class="la la-history"></i></span>
                                                                <span class="navi-text">Payment
                                                                    History</span>
                                                            </a>
                                                        </li>

                                                        @if ($payableTransaction->balance > 0)
                                                            <li class="navi-item">
                                                                <a wire:click="$emit('openModal', 'modal.due-date', {{ json_encode(['payableTransactionId' => $payableTransaction->id]) }})"
                                                                    wire:key="payable-transaction-{{ $payableTransaction->id }}-due-date"
                                                                    class="navi-link cursor-pointer">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-calendar"></i></span>
                                                                    <span class="navi-text">Set Due
                                                                        Date</span>
                                                                </a>
                                                            </li>
                                                        @endif
                                                    @endif

                                                    <li class="navi-item">
                                                        <a wire:click="$emit('openModal', 'modal.remarks', {{ json_encode(['payableTransactionId' => $payableTransaction->id]) }})"
                                                            wire:key="payable-transaction-{{ $payableTransaction->id }}-remarks"
                                                            class="navi-link cursor-pointer">
                                                            <span class="navi-icon"><i
                                                                    class="la la-pen"></i></span>
                                                            <span class="navi-text">Remarks</span>
                                                        </a>
                                                    </li>

                                                    @if ($payableTransaction->balance > 0)
                                                        <li class="navi-item">
                                                            <a wire:click="confirm('{{ $payable->id }}', '{{ $payableTransaction->id }}')"
                                                                class="navi-link" type="submit">
                                                                <span class="navi-icon">
                                                                    <i class="las la-window-close"></i>
                                                                </span>
                                                                <span class="navi-text">Cancel
                                                                    Transaction</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if (method_exists($payableTransactions, 'links'))
                    <div class="w-100 d-flex justify-content-center">
                        {{ $payableTransactions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#payableTransaction').on('change', function(e) {
            @this.set('selectedPayableTransaction', e.target.value);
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
    </script>

    <script>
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
                    @this.confirmCancel(event.detail.payableId, event.detail.payableTransactionId);
                }
            });
        });
    </script>
@endpush
