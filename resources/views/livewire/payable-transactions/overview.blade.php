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

            {{-- <div class="mt-4 mb-2" wire:ignore>
                <div>
                    <div class="input-group">
                        <span>
                            View Purchase Order with COD
                        </span>

                        <div class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in ml-3">
                            <input wire:model="isPurchaseOrderCod" type="checkbox" name="toggle" id="toggle" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"/>
                            <label for="toggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                        </div>
                    </div>
                </div>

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
                        <span class="input-group-text" type="submit">Filter By Source
                            <i class="la la-filter"></i>
                        </span>
                    </div>
                </div>
            </div> --}}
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
                        <th></th>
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
                                                (COD)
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

                            <td class="text-right">
                                @if ($payableTransaction->source_type != App\Models\Disbursement::class)
                                    <div class="dropdown dropdown-inline">
                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <i class="ki ki-bold-more-ver"></i>
                                        </a>

                                        @if (!is_null($payableTransaction->payable_id))
                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('payables.setDueDate', [$payableTransaction->payable_id, $payableTransaction->id]) }}"
                                                            class="navi-link" target="_blank">
                                                            <span class="navi-icon"><i class="la la-calendar"></i></span>
                                                            <span class="navi-text">Set Due Date</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <a href="{{ route('payables.addRemarks', [$payableTransaction->payable_id, $payableTransaction->id]) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-pen"></i></span>
                                                            <span class="navi-text">Remarks</span>
                                                        </a>
                                                    </li>

                                                    @if ($payableTransaction->balance > 0)
                                                    <li class="navi-item">
                                                        <a wire:click="confirm('{{ $payableTransaction->payable_id }}', '{{ $payableTransaction->id }}')" class="navi-link" type="submit">
                                                            <span class="navi-icon">
                                                            <i class="las la-window-close"></i>
                                                            </span>
                                                            <span class="navi-text">Cancel Transaction</span>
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
                                                            <span class="navi-icon"><i class="la la-calendar"></i></span>
                                                            <span class="navi-text">Set Due Date</span>
                                                        </a>
                                                    </li>

                                                    @php
                                                        $purchaseOrder = App\Models\PurchaseOrder::find($payableTransaction->id);
                                                    @endphp

                                                    @if ($purchaseOrder && $purchaseOrder->state == 'In Progress' 
                                                        && $purchaseOrder->purchaseOrderItems()->whereHas('inventories')->count() <= 0 
                                                        && $purchaseOrder->terms == App\Enums\PaymentTerms::COD)
                                                    <li class="navi-item">
                                                        <a wire:click="confirmCancelPurchaseOrder({{ $purchaseOrder->id }})" class="navi-link" type="submit">
                                                            <span class="navi-icon">
                                                                <i class="las la-window-close"></i>
                                                            </span>
                                                            <span class="navi-text">Cancel Purchase Order</span>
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
        // $('#filter').on('change', function (e) {
        //     @this.set('sourceType', e.target.value);
        // });

        $('#filterByDueDate').on('change', function (e) {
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
    </script>
@endpush

{{-- <style>
    /* CHECKBOX TOGGLE SWITCH */
    .toggle-checkbox:checked {
      @apply: right-0 border-green-400;
      right: 0;
      border-color: #68D391;
    }
    .toggle-checkbox:checked + .toggle-label {
      @apply: bg-green-400;
      background-color: #68D391;
    }
</style> --}}