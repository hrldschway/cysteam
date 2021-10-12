<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Payable Transactions
            </h3>
        </div>
        <div class="card-toolbar d-flex flex-column align-items-end">
            <div class="mt-3" wire:ignore>
                <div class="input-group">
                    <select wire:model="dueDateType" id="filterByDueDate"
                        class="form-control searchable-select">
                        @foreach($dueDateTypes as $dueDateType)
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
            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                <thead>
                    <tr>
                        <th class="text-left">Partner</th>
                        <th class="text-left">Transaction</th>
                        <th class="text-left">Particulars</th>
                        <th class="text-left">Amount</th>
                        <th class="text-left">Balance</th>
                        <th class="text-left">Due Date</th>
                        <th class="text-left">Remarks</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($payableTransactions as $payableTransaction)
                        <tr>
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
                                    @endswitch
                                @elseif (!$payableTransaction->payable)
                                    @php
                                        $supplier = App\Models\Supplier::find($payableTransaction->partner_id)    
                                    @endphp

                                    <a href="{{ route('suppliers.show', $supplier->id) }}"
                                        target="_blank">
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
                                                
                                                @if ($purchaseOrder->terms == App\Enums\PaymentTerms::COD())
                                                    (COD)
                                                @else
                                                    (CBS)
                                                @endif
                                            @endif
                                        </a>
                                        @break
                                    @case(App\Models\Disbursement::class)
                                        <a href="{{ route('payables.transactions', $payableTransaction->payable_id) }}"
                                            target="_blank">
                                            Disbursement
                                        </a>
                                        @break
                                @endswitch
                            </td>

                            <td>
                                @switch($payableTransaction->source_type)
                                    @case(App\Models\BadOrder::class)
                                        @php
                                            $badOrder = App\Models\BadOrder::find($payableTransaction->source_id);
                                        @endphp

                                        {{ $badOrder->remarks }}
                                        @break
                                    @case(App\Models\Refund::class)
                                        @php
                                            $refund = App\Models\Refund::find($payableTransaction->source_id);
                                        @endphp

                                        {{ $refund->remarks }}
                                        @break
                                    @case(App\Models\Expense::class)
                                        @php
                                            $expense = App\Models\Expense::find($payableTransaction->source_id);
                                        @endphp

                                        {{ $expense->particulars }}
                                        @break
                                    @case(App\Models\Disbursement::class)
                                        @php
                                            $disbursement = App\Models\Disbursement::find($payableTransaction->source_id);
                                        @endphp

                                        {{ $disbursement->particulars }}
                                        @break
                                    @case(App\Models\PurchaseOrder::class)
                                        @php
                                            $purchaseOrder = App\Models\PurchaseOrder::find($payableTransaction->source_id);
                                        @endphp

                                        {{ $purchaseOrder->name }} ({{ $purchaseOrder->purchase_order_no }})
                                        @break
                                @endswitch
                            </td>

                            <td>
                                @money($payableTransaction->amount ?? 0, 'PHP')
                            </td>

                            <td>
                                @money($payableTransaction->balance ?? 0, 'PHP')
                            </td>

                            <td>
                                @if($payableTransaction->due_date_at)
                                    {{ Carbon\Carbon::parse($payableTransaction->due_date_at)->format('F j, Y') }}
                                @endif
                            </td>

                            <td>
                                {{ $payableTransaction->remarks }}
                            </td> 
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if(method_exists($payableTransactions, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $payableTransactions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#filterByDueDate').on('change', function (e) {
            @this.set('dueDateType', e.target.value);
        });
    </script>
@endpush
