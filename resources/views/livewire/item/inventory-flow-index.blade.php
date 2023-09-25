<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Inventory Flow
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model.lazy="selectedSource" id="select-source" class="form-control">
                            <option value="All">All</option>
                            @foreach ($generalInventorySources as $key => $value)
                                <option value="{{ $value }}">
                                    {{ $key }}
                                </option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">
                                <i class="la la-filter"></i>
                                Source
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div wire:loading.remove>
                    @if ($generalInventories->isNotEmpty())
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>
                                        Quantity
                                    </th>
                                    <th class="text-center">
                                        Stocks On Hand
                                    </th>
                                    <th class="text-center">
                                        Source
                                    </th>
                                    <th class="text-center">
                                        Date Created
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
                                                        -{{ $generalInventory->credit }}
                                                    @endif
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <div class="d-inline-flex">
                                                @if ($generalInventory->stock_on_hand)
                                                    {{ number_format($generalInventory->stock_on_hand, 2) }}
                                                @endif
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

                                                    @case(App\Models\InventoryAdjustment::class)
                                                        <a href="{{ route('inventoryAdjustments.show', ['inventoryAdjustment' => $generalInventory->source_id]) }}"
                                                            target="_blank">
                                                            Inventory Adjustment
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

                                                    @case(App\Models\FloatingInventory::class)
                                                        <a href="{{ route('floatingInventories.index', [
                                                            'search' => object_get($generalInventory->item, 'name'),
                                                        ]) }}"
                                                            target=_blank>
                                                            Floating Inventory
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
                                                            'search' => $item->name,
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

                                                    @case(App\Models\ReceiptEntryInventory::class)
                                                        @php
                                                            $purchaseOrderId = App\Models\PurchaseOrderItem::select('purchase_order_id')
                                                                ->where(
                                                                    'id',
                                                                    App\Models\ReceiptEntryInventory::select('purchase_order_item_id')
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
                                                    @break;
                                                    @case(App\Models\Refund::class)
                                                        <a href="{{ route('reports.refundShow', ['refund' => $generalInventory->source_id]) }}"
                                                            target="_blank">
                                                            Refund
                                                        </a>
                                                    @break
                                                @endswitch
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <div class="d-inline-flex">
                                                {{ $generalInventory->created_at->format('F j, Y h:i A') }}
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <div class="d-inline-flex">
                                                @if ($generalInventory->user)
                                                    <a href="{{ route('users.show', ['user' => $generalInventory->user_id]) }}"
                                                        target="_blank">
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
                    @else
                        <div class="w-100 d-flex justify-content-center">
                            <div class="d-flex flex-col align-items-center">
                                <span class="svg-icon svg-icon-primary svg-icon-8x">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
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
                                </span>
                                @if ($search)
                                    <span class="text-lg text-dark mt-5">
                                        There are no results for
                                        <strong>"{{ $search }}"</strong>.
                                    </span>
                                @else
                                    <span class="text-lg text-dark mt-5">
                                        There are currently no general inventory.
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if (method_exists($generalInventories, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $generalInventories->links() }}
                        </div>
                    @endif
                </div>

                <div wire:loading class="col-md-12 mt-8">
                    <div class="w-100 d-flex justify-content-center align-items-center">
                        <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status"
                            aria-hidden="true"></span>
                        <span class="text-dark-75 text-xl">
                            Loading...
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderSourceSelect();

            function renderSourceSelect() {
                $('#select-source').select2({
                    placeholder: 'Select source.',
                    width: '250px',
                    allowClear: false,
                });

                $('#select-source').on('change', function(event) {
                    @this.set('selectedSource', event.target.value);
                });
            }
        });
    </script>
@endpush
