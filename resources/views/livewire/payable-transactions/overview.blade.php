<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Payable Transactions
            </h3>
        </div>
        <div class="card-toolbar d-flex align-items-center">
            <div class="mt-3" wire:ignore>
                <div class="input-group">
                    <select wire:model="dueDateType" id="filterByDueDate" class="form-control searchable-select">
                        @foreach ($dueDateTypes as $dueDateType)
                            <option value="{{ $dueDateType }}">
                                {{ str_replace('_', ' ', Str::title($dueDateType)) }}
                            </option>
                        @endforeach
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">
                            <i class="la la-filter"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-3 ml-3" wire:ignore>
                <div class="input-group">
                    <div class="input-daterange input-group" id="date_range_picker">
                        <input type="text" class="form-control" name="start" />
                        <div class="input-group-append">
                            <span class="input-group-text">
                                to
                            </span>
                        </div>
                        <input type="text" class="form-control" name="end" />
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">
                                <i class="la la-filter">
                                </i>
                                Due Date
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="form-group w-100">
            <div class="input-group">
                <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                <div class="input-group-append">
                    <button class="btn btn-secondary" type="submit">Search</button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="col-md-12 table-responsive">
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr class="text-nowrap">
                                <th class="text-left">Partner</th>
                                <th class="text-left">Transaction</th>
                                <th class="text-left">Particulars</th>
                                <th class="text-left">Amount</th>
                                <th class="text-left">Balance</th>
                                <th class="text-left">Due Date</th>
                                <th class="text-left">Remarks</th>
                                <th class="text-left">Date Created</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($payableTransactions as $payableTransaction)
                                <tr class="text-nowrap">
                                    <td class="text-left">
                                        @if ($payableTransaction->payable)
                                            @switch($payableTransaction->payable->partner_type)
                                                @case(App\Models\Customer::class)
                                                    <a href="{{ route('customers.show', $payableTransaction->payable->partner_id) }}"
                                                        target="_blank">
                                                        {{ $payableTransaction->payable->partner->name }}
                                                    </a>
                                                @break

                                                @case(App\Models\Employee::class)
                                                    <a href="{{ route('employees.show', $payableTransaction->payable->partner_id) }}"
                                                        target="_blank">
                                                        {{ $payableTransaction->payable->partner->full_name }}
                                                    </a>
                                                @break

                                                @case(App\Models\Supplier::class)
                                                    <a href="{{ route('suppliers.show', $payableTransaction->payable->partner_id) }}"
                                                        target="_blank">
                                                        {{ $payableTransaction->payable->partner->name }}
                                                    </a>
                                                @break

                                                @case(App\Models\EmployeeBenefitType::class)
                                                    <a href="{{ route('employeeBenefitTypes.show', $payableTransaction->payable->partner_id) }}"
                                                        target="_blank">
                                                        {{ $payableTransaction->payable->partner->name }}
                                                    </a>
                                                @break

                                                @case(App\Models\CompanyDetail::class)
                                                    <a href="{{ route('companyDetails.index') }}" target="_blank">
                                                        {{ $payableTransaction->payable->partner->name }}
                                                    </a>
                                                @break

                                                @default
                                                    {{ $payableTransaction->payable->partner->name }}
                                            @endswitch
                                        @elseif (!$payableTransaction->payable)
                                            @php
                                                $supplier = App\Models\Supplier::find($payableTransaction->partner_id);
                                            @endphp

                                            <a href="{{ route('suppliers.show', $supplier->id) }}" target="_blank">
                                                {{ $supplier->name }}
                                            </a>
                                        @endif
                                        </a>
                                    </td>

                                    <td>
                                        @switch($payableTransaction->source_type)
                                            @case(App\Models\Expense::class)
                                                <a href="{{ route('expenses.show', $payableTransaction->source_id) }}"
                                                    target="_blank">
                                                    Expense
                                                </a>
                                            @break

                                            @case(App\Models\PurchaseOrder::class)
                                                <a href="{{ route('purchaseOrders.show', $payableTransaction->source_id) }}"
                                                    target="_blank">
                                                    Purchase Order

                                                    @if ($payableTransaction->type == 'purchase_order')
                                                        @php
                                                            $purchaseOrder = App\Models\PurchaseOrder::find($payableTransaction->source_id);
                                                        @endphp

                                                        <span class="badge badge-warning">Delivery</span>
                                                    @endif
                                                </a>
                                            @break

                                            @case(App\Models\Disbursement::class)
                                                <a href="{{ route('payables.transactions', $payableTransaction->payable_id) }}"
                                                    target="_blank">
                                                    Disbursement
                                                </a>
                                            @break

                                            @case(App\Models\Refund::class)
                                                <a
                                                    href="{{ route('cart.details', $payableTransaction->source->cartItem->cart_id) }}">
                                                    <span> Refund </span>
                                                </a>
                                            @break

                                            @case(App\Models\Payroll::class)
                                                <a href="{{ route('payrolls.show', $payableTransaction->source->id) }}"
                                                    target="_blank">
                                                    Payroll
                                                </a>
                                            @break

                                            @case(App\Models\EmployeeLoan::class)
                                                <a href="{{ route('employeeLoans.show', $payableTransaction->source->id) }}">
                                                    <span> Loan </span>
                                                </a>
                                            @break

                                            @case(App\Models\CashAdvanceTransaction::class)
                                                <a href="{{ route('cashAdvances.show', $payableTransaction->source->id) }}">
                                                    <span> Cash Advance </span>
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

                                            @case(App\Models\EmployeeLoan::class)
                                                {{ $payableTransaction->source->title }}
                                            @break

                                            @case(App\Models\CashAdvanceTransaction::class)
                                                {{ $payableTransaction->source->description }}
                                            @break

                                            @default
                                                {{ $payableTransaction->source->particulars }}
                                        @endswitch
                                    </td>

                                    <td>
                                        @money($payableTransaction->amount ?? 0, 'PHP')
                                    </td>

                                    <td>
                                        @money($payableTransaction->balance ?? 0, 'PHP')
                                    </td>

                                    <td>
                                        @if ($payableTransaction->due_date_at)
                                            {{ Carbon\Carbon::parse($payableTransaction->due_date_at)->format('M j, Y') }}
                                        @endif
                                    </td>

                                    <td>
                                        {{ $payableTransaction->remarks }}
                                    </td>

                                    <td>
                                        {{ Carbon\Carbon::parse($payableTransaction->created_at)->format('M j, Y') }}
                                    </td>

                                    <td class="text-right">
                                        @if ($payableTransaction->source_type != App\Models\Disbursement::class)
                                            <div class="dropdown dropdown-inline">
                                                <a href="#"
                                                    class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>

                                                @if (!is_null($payableTransaction->payable_id))
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a wire:click="$emit('openModal', 'modal.due-date', {{ json_encode(['payableTransactionId' => $payableTransaction->id]) }})"
                                                                    wire:key="payable-transaction-{{ $payableTransaction->id }}-overview-due-date"
                                                                    class="navi-link cursor-pointer">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-calendar"></i></span>
                                                                    <span class="navi-text">Set Due Date</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a wire:click="$emit('openModal', 'modal.remarks', {{ json_encode(['payableTransactionId' => $payableTransaction->id]) }})"
                                                                    wire:key="payable-transaction-{{ $payableTransaction->id }}-overview-remarks"
                                                                    class="navi-link cursor-pointer">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-pen"></i></span>
                                                                    <span class="navi-text">Remarks</span>
                                                                </a>
                                                            </li>

                                                            @if ($payableTransaction->balance > 0)
                                                                <li class="navi-item">
                                                                    <a wire:click="confirm('{{ $payableTransaction->payable_id }}', '{{ $payableTransaction->id }}')"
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
                                                @elseif (is_null($payableTransaction->payable_id))
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a href="{{ route('purchaseOrders.edit', $payableTransaction->id) }}"
                                                                    class="navi-link" target="_blank">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-calendar"></i></span>
                                                                    <span class="navi-text">Set Due Date</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a href="{{ route('purchaseOrders.addDescription', $purchaseOrder->id) }}"
                                                                    class="navi-link" target="_blank">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-pen"></i></span>
                                                                    <span class="navi-text">Description</span>
                                                                </a>
                                                            </li>

                                                            @php
                                                                $purchaseOrder = App\Models\PurchaseOrder::find($payableTransaction->id);
                                                            @endphp

                                                            @if ($purchaseOrder &&
                                                                $purchaseOrder->state == 'In Progress' &&
                                                                $purchaseOrder->purchaseOrderItems()->whereHas('inventories')->count() <= 0 &&
                                                                $purchaseOrder->terms == App\Enums\PaymentTerms::COD)
                                                                <li class="navi-item">
                                                                    <a wire:click="confirmCancelPurchaseOrder({{ $purchaseOrder->id }})"
                                                                        class="navi-link" type="submit">
                                                                        <span class="navi-icon">
                                                                            <i class="las la-window-close"></i>
                                                                        </span>
                                                                        <span class="navi-text">Cancel Purchase
                                                                            Order</span>
                                                                    </a>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if (method_exists($payableTransactions, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $payableTransactions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#filterByDueDate').on('change', function(e) {
            @this.set('dueDateType', e.target.value);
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

    <script>
        window.addEventListener('swal:confirmCancelPurchaseOrder', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Cancel Purchase Order!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Confirm!",
                cancelButtonText: "Cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.cancelPurchaseOrder(event.detail.purchaseOrderId);
                }
            });
        });

        $(function() {
            let userTarget = "";
            let exit = false;
            const dateRange = $('#date_range_picker').datepicker({
                rtl: KTUtil.isRTL(),
                autoclose: true,
                clearBtn: true,
                todayHighlight: true,
                templates: {
                    leftArrow: '<i class="la la-angle-right"></i>',
                    rightArrow: '<i class="la la-angle-left"></i>'
                },
                format: {
                    toDisplay: function(date, format, language) {
                        console.log('date display: ', date);
                        return moment(date).format('MMMM DD, YYYY');
                    },
                    toValue: function(date, format, language) {
                        return moment(date).format('YYYY-MM-DD');
                    }
                }
            });
            $('#date_range_picker').focusin(function(e) {
                userTarget = e.target.name;
            });
            $('#date_range_picker').on('changeDate', function(e) {
                if (exit) return;
                if (e.target.name != userTarget) {
                    exit = true;
                    $(e.target).datepicker('clearDates');
                } else {
                    const dateValue = moment(new Date(e.target.value)).format('YYYY-MM-DD');
                    switch (e.target.name) {
                        case 'start':
                            @this.set('startDate', dateValue);
                            break;
                        case 'end':
                            @this.set('endDate', dateValue);
                            break;
                    }
                }
                exit = false;
            });
        });
    </script>
@endpush
