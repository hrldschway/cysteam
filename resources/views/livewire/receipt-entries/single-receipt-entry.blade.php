<tr class="item-wrapper">
    {{-- Selection Checkbox --}}
    @if (!$purchaseOrder->is_finalized)
        <td class="align-middle text-center">
            @if ($purchaseOrderItem->state === App\Enums\PurchaseOrderState::IN_PROGRESS &&
                !$receiptEntry->is_saved)
                @php
                    $isCurrentlySelected = in_array($receiptEntry->id, $selectedReceiptEntries ?? []);
                @endphp
                <label class="checkbox checkbox-square checkbox-primary">
                    <input type="checkbox" 
                        wire:click="toggleSelection"
                        @if($isCurrentlySelected) checked @endif>
                    <span></span>
                </label>
            @endif
        </td>
    @endif
    {{-- Selection Checkbox --}}

    {{-- Item --}}
    <td class="align-middle">
        <div class="d-flex align-items-center">
            @if ($receiptEntry->item->thumbnails()->isNotEmpty())
                <img src="{{ $receiptEntry->item->thumbnails()->first()->image_url }}" class="img-thumbnail text-center"
                    style="width: 60px; height: 60px; object-fit: cover;" alt="{{ $receiptEntry->item->name }} image.">
            @else
                <div class="symbol symbol-60 symbol-light-success">
                    <div class="symbol-label font-size-h5">
                        {{ strToUpper(substr($receiptEntry->item->name, 0, 3)) }}
                    </div>
                </div>
            @endif
            <div class="ml-3">
                <span class="text-dark-75 line-height-sm d-block pb-1">
                    <a href="{{ route('items.show', $receiptEntry->item->id) }}">
                        {{ $receiptEntry->item->name }}
                    </a>
                </span>
                <div class="d-flex align-items-center">
                    @if ($receiptEntry->item->brand)
                        <span class="label label-sm label-light-gray label-inline text-truncate">
                            {{ object_get($receiptEntry->item->brand, 'name', null) }}
                        </span>
                        <span class="text-muted mx-2">&#x25CF;</span>
                    @endif
                    <span class="text-dark-50">@money($receiptEntry->item->price_with_tax, 'PHP')</span>
                </div>
            </div>
        </div>
    </td>
    {{-- Item --}}

    {{-- Unit Of Measurement --}}
    <td class="align-middle">
        <div class="text-center">
            @foreach ($purchaseOrderItem->sizes as $size)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <a href="{{ route('sizes.show', $size->id) }}" class="form-control border-0 flex-fill">
                        {{ $size->unit_of_measurement }}
                    </a>
                </span>
            @endforeach

            @if ($purchaseOrderItem->piece_quantity)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <span class="form-control border-0 flex-fill">
                        PC
                    </span>
                </span>
            @endif
        </div>
    </td>
    {{-- Unit Of Measurement --}}

    {{-- Ordered Quantity --}}
    <td class="align-middle">
        <div class="text-center">
            @foreach ($purchaseOrderItem->sizes as $size)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <span class="form-control border-0 flex-fill">
                        {{ round($size->pivot->total, 3) }}
                    </span>
                </span>
            @endforeach

            @if ($purchaseOrderItem->piece_quantity)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <span class="form-control border-0 flex-fill">
                        {{ $purchaseOrderItem->piece_quantity }}
                    </span>
                </span>
            @endif
        </div>
    </td>
    {{-- Ordered Quantity --}}

    {{-- Received Quantity --}}
    <td class="align-middle">
        @if ($purchaseOrderItem->state === App\Enums\PurchaseOrderState::IN_PROGRESS &&
            !$purchaseOrderItem->receiptEntry()->pluck('is_saved')->first())
            @foreach ($purchaseOrderItem->sizes as $size)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <input wire:model="sizes.{{ $size->id }}.total"
                        wire:change="setSizeTotal($event.target.value, {{ $size->id }})" type="text"
                        class="text-center form-control flex-fill
                        @if (array_key_exists($size->id, $sizeErrorMessage) && $sizeErrorMessage[$size->id]) is-invalid @endif
                        @if (array_key_exists($size->id, $sizeStatusMessage) && $sizeStatusMessage[$size->id]) border-success @endif" />

                    @if (array_key_exists($size->id, $sizeErrorMessage))
                        <span class="invalid-feedback mr-2 d-block" role="alert">
                            {{ $sizeErrorMessage[$size->id] }}
                        </span>
                    @endif

                    @if (array_key_exists($size->id, $sizeStatusMessage))
                        <span class="valid-feedback mr-2 d-block" role="alert">
                            {{ $sizeStatusMessage[$size->id] }}
                        </span>
                    @endif
                </span>
            @endforeach

            @if ($purchaseOrderItem->piece_quantity)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <input wire:model="sizes.piece.total" wire:change="setSizeTotal($event.target.value, 'piece')"
                        type="text"
                        class="text-center form-control flex-fill
                        @if (array_key_exists('piece', $sizeErrorMessage) && $sizeErrorMessage['piece']) is-invalid @endif
                        @if (array_key_exists('piece', $sizeStatusMessage) && $sizeStatusMessage['piece']) border-success @endif" />

                    @if (array_key_exists('piece', $sizeErrorMessage))
                        <span class="invalid-feedback mr-2 d-block" role="alert">
                            {{ $sizeErrorMessage['piece'] }}
                        </span>
                    @endif

                    @if (array_key_exists('piece', $sizeStatusMessage))
                        <span class="valid-feedback mr-2 d-block" role="alert">
                            {{ $sizeStatusMessage['piece'] }}
                        </span>
                    @endif
                </span>
            @endif
        @else
            <div class="text-center">
                @foreach ($receiptEntry->sizes as $size)
                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                        <span class="form-control border-0 flex-fill">
                            {{ round(object_get($size->pivot, 'total', 0), 3) }}
                        </span>
                    </span>
                @endforeach

                @if ($purchaseOrderItem->piece_quantity)
                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                        <span class="form-control border-0 flex-fill">
                            {{ $receiptEntry->piece_quantity }}
                        </span>
                    </span>
                @endif
            </div>
        @endif
    </td>
    {{-- Received Quantity --}}

    {{-- Cost Per Unit --}}
    <td class="align-middle" style="width: 16%;">
        @foreach ($purchaseOrderItem->sizes as $size)
            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                <span class="form-control border-0 text-right">
                    <div class="d-inline-flex">
                        @money($purchaseOrderItem->final_unit_price * $size->quantity ?? 0, 'PHP')
                    </div>
                </span>
            </span>
        @endforeach

        @if ($purchaseOrderItem->piece_quantity)
            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                <span class="form-control border-0 flex-fill text-right">
                    <div class="d-inline-flex">
                        @money($purchaseOrderItem->final_unit_price ?? 0, 'PHP')
                    </div>
                </span>
            </span>
        @endif
    </td>
    {{-- Cost Per Unit --}}

    {{-- Total Cost --}}
    <td class="align-middle">
        @foreach ($receiptEntry->sizes as $size)
            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                <span class="form-control border-0 flex-fill text-right">
                    @money($receiptEntry->final_unit_price * $size->total_quantity ?? 0, 'PHP')
                </span>
            </span>
        @endforeach

        @if ($purchaseOrderItem->piece_quantity)
            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                <span class="form-control border-0 flex-fill text-right">
                    @money($receiptEntry->final_unit_price * $receiptEntry->piece_quantity ?? 0, 'PHP')
                </span>
            </span>
        @endif
    </td>
    {{-- Total Cost --}}

    {{-- Received Quantity With Date --}}
    <td class="align-middle">
        <div class="text-center">
            @foreach ($purchaseOrderItem->received_quantity_with_receive_date as $receivedQuantity)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <span class="form-control border-0 flex-fill">
                        {{ $receivedQuantity }}
                    </span>
                </span>
            @endforeach
        </div>
    </td>
    {{-- Received Quantity With Date --}}

    {{-- Actions --}}
    <td class="align-middle">
        <div class="d-inline-flex align-items-center">
            @if (!$purchaseOrder->is_completed)
                @if ($receiptEntry->has_initial_payable_transaction && $receiptEntry->balance)
                    <button class="btn btn-sm btn-primary whitespace-no-wrap" data-toggle="tooltip" title="Add Late Receipt Entry Inventory"
                        wire:click="$emit('openModal', 'receipt-entries.receipt-entry-inventory', {{ json_encode(['receiptEntryId' => $receiptEntry->id, 'isLate' => true]) }})">
                        To Inventory
                    </button>
                @else
                    @if ($receiptEntry->purchaseOrderItem->state != App\Enums\PurchaseOrderItemState::COMPLETED)
                        @if ($purchaseOrder->is_finalized)
                            @livewire('purchase-orders.revert-purchase-order-item', ['purchaseOrderItemId' => $receiptEntry->purchase_order_item_id], key(now() . '-revert-purchase-order-item-' . $receiptEntry->purchase_order_item_id))
                            @if ($receiptEntry->received_quantity > $purchaseOrderItem->inventories->sum('quantity'))
                                <button class="btn btn-sm btn-primary whitespace-no-wrap" data-toggle="tooltip" title="To Inventory"
                                    wire:click="$emit('openModal', 'receipt-entries.receipt-entry-inventory', {{ json_encode(['receiptEntryId' => $receiptEntry->id]) }})">
                                    To Inventory
                                </button>
                            @endif
                        @else
                            @if ($receiptEntry->is_saved == 1)
                                <span class="badge badge-success">
                                    <i class="la la-check mr-1"></i> Saved
                                </span>
                            @else
                                <span class="badge badge-warning">
                                    <i class="la la-clock mr-1"></i> Pending
                                </span>
                                @php
                                    $isCurrentlySelected = in_array($receiptEntry->id, $selectedReceiptEntries ?? []);
                                @endphp
                                @if ($isCurrentlySelected)
                                    <br>
                                    <small class="text-success mt-1">
                                        <i class="la la-check-circle mr-1"></i> Selected for bulk save
                                    </small>
                                @endif
                            @endif

                            @if ($purchaseOrderItem->supplierItem)
                                <div class="dropdown dropdown-inline">
                                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="ki ki-bold-more-ver"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                        <ul class="navi navi-hover">
                                            <li class="navi-item">
                                                <a href="{{ route('supplierItems.edit', ['from' => url()->current(), 'purchaseOrderId' => $purchaseOrder->id, $purchaseOrderItem->supplierItem->supplier->id, $purchaseOrderItem->supplierItem->id]) }}"
                                                    class="navi-link">
                                                    <span class="navi-icon"><i class="la la-edit"></i></span>
                                                    <span class="navi-text">Edit Item Price</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        @endif
                    @else
                        @if ($receiptEntry->received_quantity <= 0 && $purchaseOrder->state == App\Enums\PurchaseOrderState::IN_PROGRESS)
                            @livewire('purchase-orders.revert-purchase-order-item', ['purchaseOrderItemId' => $receiptEntry->purchase_order_item_id], key(now() . '-revert-purchase-order-item-' . $receiptEntry->purchase_order_item_id))
                            @if ($receiptEntry->received_quantity > $purchaseOrderItem->inventories->sum('quantity'))
                                <button data-toggle="tooltip" title="To Inventory"
                                    wire:click="$emit('openModal', 'receipt-entries.receipt-entry-inventory', {{ json_encode(['receiptEntryId' => $receiptEntry->id]) }})">
                                    To Inventory
                                </button>
                            @endif
                        @endif
                    @endif
                @endif
            @endif
        </div>
    </td>
    {{-- Actions --}}
</tr>
