<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Payable Transactions
            </h3>
        </div>
        <div class="card-toolbar">
            <div wire:ignore>
                <div class="input-group">
                    <select wire:model="sourceType" name="filter" id="filter"
                        class="form-control searchable-select">
                        <option value="All">All</option>
                        @foreach($payableTransactionSourceTypes as $payableTransactionSourceType)
                            <option value="{{ class_basename($payableTransactionSourceType) }}">
                                {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($payableTransactionSourceType)) }}
                            </option>
                        @endforeach
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Filter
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
                        <th class="text-center">Source</th>
                        <th class="text-center">Due Date</th>
                        <th class="text-center">Amount</th>
                        <th class="text-center">Balance</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($payableTransactions as $payableTransaction)
                        <tr>
                            <td class="text-left">
                                @if($payableTransaction->payable->partner_type == App\Models\Customer::class)
                                    <a href="{{ route('customers.show', $payableTransaction->payable->partner_id) }}">
                                @elseif($payableTransaction->payable->partner_type == App\Models\Supplier::class)
                                    <a href="{{ route('suppliers.show', $payableTransaction->payable->partner_id) }}">
                                @endif
                                        {{ $payableTransaction->payable->partner->name }}
                                    </a>
                            </td>
                            <td class="text-center">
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

                            <td class="text-center">
                                @if($payableTransaction->due_date_at)
                                    {{ Carbon\Carbon::parse($payableTransaction->due_date_at)->format('F j, Y') }}
                                @endif
                            </td>

                            <td class="text-center">
                                @money($payableTransaction->amount ?? 0, 'PHP')
                            </td>

                            <td class="text-center">
                                @money($payableTransaction->balance ?? 0, 'PHP')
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
        $('#filter').on('change', function (e) {
            @this.set('sourceType', e.target.value);
        });
    </script>
@endpush
