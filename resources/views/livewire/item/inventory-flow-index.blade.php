<div class="row">
    <div class="col-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Inventory Flow
                    </h3>
                </div>
            </div>
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div wire:ignore class="col-md-6 offset-md-6 justify-content-end">
                            <div class="input-group pull-right mr-2">
                                <select id="select-source" name="brand" id="brand"
                                    class="form-control searchable-select" style="width: 68%">
                                    <option value="All">All</option>
                                    @foreach ($generalInventorySources as $key => $value)
                                        <option value="{{ $value }}">
                                            {{ $key }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="input-group-text">
                                    Source
                                </span>
                            </div>
                        </div>

                        <div class="col-md-12">
                            @if ($generalInventories->isNotEmpty())
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                    <thead>
                                        <tr>
                                            <th>
                                                Quantity
                                            </th>
                                            <th class="text-center">
                                                Source
                                            </th>
                                            <th class="text-center">
                                                Date
                                            </th>
                                            <th class="text-center">
                                                User
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($generalInventories as $generalInventory)
                                            <tr>
                                                <td>
                                                    <div class="d-inline-flex">
                                                        <span class="mt-2">
                                                            @if ($generalInventory->debit)
                                                                +{{ $generalInventory->debit }}
                                                            @else
                                                                +{{ $generalInventory->credit }}
                                                            @endif
                                                        </span>
                                                    </div>
                                                </td>

                                                <td class="text-center">
                                                    <div class="d-inline-flex">
                                                        @switch($generalInventory->source_type)
                                                            @case(App\Models\AdjustmentRequestItem::class)
                                                                @php
                                                                    $adjustmentRequestItem = App\Models\AdjustmentRequestItem::selectRaw('adjustment_requests.adjustment_id as adjustment_id')
                                                                        ->selectRaw('adjustment_requests.id as adjustment_request_id')
                                                                        ->selectRaw('adjustment_request_items.id as adjustment_request_item_id')
                                                                        ->join('adjustment_requests', 'adjustment_requests.id', 'adjustment_request_items.adjustment_request_id')
                                                                        ->where('adjustment_request_items.id', $generalInventory->source_id)
                                                                        ->first();
                                                                @endphp
                                                                <a href="{{ route('adjustmentRequestItems.show', [
                                                                    'adjustment' => $adjustmentRequestItem->adjustment_id,
                                                                    'adjustmentRequest' => $adjustmentRequestItem->adjustment_request_id,
                                                                    'adjustmentRequestItem' => $adjustmentRequestItem->adjustment_request_item_id,
                                                                ]) }}"
                                                                    target="_blank">
                                                                    Adjustment Request Item
                                                                </a>
                                                            @break

                                                            @case(App\Models\CartItem::class)
                                                                @php
                                                                    $cartId = App\Models\CartItem::select('cart_id')
                                                                        ->where('id', $generalInventory->source_id)
                                                                        ->pluck('cart_id')
                                                                        ->first();
                                                                @endphp
                                                                <a href="{{ route('reports.receiptDetail', ['cart' => $cartId]) }}"
                                                                    target="_blank">
                                                                    Cart Item
                                                                </a>
                                                            @break

                                                            @case(App\Models\Inventory::class)
                                                                <a href="{{ route('inventories.show', ['inventory' => $generalInventory->source_id]) }}"
                                                                    target="_blank">
                                                                    Inventory
                                                                </a>
                                                            @break

                                                            @case(App\Models\InventoryCountDiscrepancy::class)
                                                                @php
                                                                    $inventoryCountDiscrepancyDate = $generalInventory
                                                                        ->source()
                                                                        ->select('date')
                                                                        ->pluck('date')
                                                                        ->first();
                                                                @endphp
                                                                <a href="{{ route('inventoryCountDiscrepancies.index', [
                                                                    'search' => "Tender Love Papaya Wipes 80's 3+1 x 12's",
                                                                    'start' => $inventoryCountDiscrepancyDate,
                                                                    'end' => $inventoryCountDiscrepancyDate,
                                                                ]) }}"
                                                                    target="_blank">
                                                                    Inventory Count Discrepancy
                                                                </a>
                                                            @break

                                                            @case(App\Models\InventoryWithdrawalItem::class)
                                                                @php
                                                                    $inventoryWithdrawalId = $generalInventory
                                                                        ->source()
                                                                        ->select('inventory_withdrawal_id')
                                                                        ->pluck('inventory_withdrawal_id')
                                                                        ->first();
                                                                @endphp
                                                                <a href="{{ route('inventoryWithdrawals.show', ['inventoryWithdrawal' => $inventoryWithdrawalId]) }}"
                                                                    target="_blank">
                                                                    Inventory Withdrawal Item
                                                                </a>
                                                            @break

                                                            @case(App\Models\ReceiptEntry::class)
                                                                @php
                                                                    $purchaseOrderId = App\Models\PurchaseOrderItem::select('purchase_order_id')
                                                                        ->where(
                                                                            'id',
                                                                            App\Models\ReceiptEntry::select('purchase_order_item_id')
                                                                                ->where('id', $generalInventory->source_id)
                                                                                ->pluck('purchase_order_item_id')
                                                                                ->first(),
                                                                        )
                                                                        ->pluck('purchase_order_id')
                                                                        ->first();
                                                                @endphp
                                                                <a href="{{ route('receiptEntries.receiptEntry', ['purchaseOrder' => $purchaseOrderId]) }}"
                                                                    class="mt-2" target="_blank">
                                                                    Receipt Entry
                                                                </a>
                                                            @break

                                                            @case(App\Models\Refund::class)
                                                                <a href="{{ router('reports.refundShow', ['refund' => $generalInventory->source_id]) }}"
                                                                    target="_blank">
                                                                    Refund
                                                                </a>
                                                            @break
                                                        @endswitch
                                                    </div>
                                                </td>

                                                <td class="text-center">
                                                    <div class="d-inline-flex">
                                                        {{ $generalInventory->date->format('F j, Y') }}
                                                    </div>
                                                </td>

                                                <td class="text-center">
                                                    <div class="d-inline-flex">
                                                        @if ($generalInventory->user)
                                                            <a
                                                                href="{{ route('users.show', ['user' => $generalInventory->user_id]) }}">
                                                                {{ $generalInventory->user->name }}
                                                            </a>
                                                        @else
                                                            No user attached or unavailable.
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif

                            @if (method_exists($generalInventories, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $generalInventories->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#select-source').on('change', function(event) {
                @this.set('selectedSource', event.target.value);
            });
        });
    </script>
@endpush
