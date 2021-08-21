<tr class="item-wrapper">
    {{-- Item --}}
    <td class="align-middle">
        <div class="d-flex align-items-center">
            @if ($receiptEntry->item->thumbnails()->isNotEmpty())
                <img src="{{ $receiptEntry->item->thumbnails()->first()->image_url }}"
                    class="img-thumbnail text-center"
                    style="width: 60px; height: 60px; object-fit: cover;"
                    alt="{{ $receiptEntry->item->name }} image.">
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
                @if($receiptEntry->item->brand)
                    <span class="label label-sm label-light-gray label-inline text-truncate">
                        {{ object_get($receiptEntry->item->brand, 'name', null) }}
                    </span>
                @endif
            </div>
        </div>
    </td>
    {{-- Item --}}

    {{-- Unit Of Measurement --}}
    <td class="align-middle">
        <div class="text-center">
            @foreach($purchaseOrderItem->sizes as $size)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <span class="form-control border-0 flex-fill">
                        {{ $size->unit_of_measurement }}
                    </span>
                </span>
            @endforeach

            @if($purchaseOrderItem->piece_quantity)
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
            @foreach($purchaseOrderItem->sizes as $size)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <span class="form-control border-0 flex-fill">
                        {{ $size->pivot->total }}
                    </span>
                </span>
            @endforeach

            @if($purchaseOrderItem->piece_quantity)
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
        {{-- @if ($receiptEntry->is_saved != 1) --}}
            @foreach($purchaseOrderItem->sizes as $size)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <input wire:model="sizes.{{ $size->id }}.total"
                        wire:change="setSizeTotal($event.target.value, {{ $size->id }})"
                        type="text" class="text-center form-control flex-fill
                        @if(array_key_exists($size->id, $sizeErrorMessage)
                            && $sizeErrorMessage[$size->id]) is-invalid
                        @endif
                        @if(array_key_exists($size->id, $sizeStatusMessage)
                            && $sizeStatusMessage[$size->id]) border-success
                        @endif"/>

                    @if(array_key_exists($size->id, $sizeErrorMessage))
                        <span class="invalid-feedback mr-2 d-block" role="alert">
                            {{ $sizeErrorMessage[$size->id] }}
                        </span>
                    @endif

                    @if(array_key_exists($size->id, $sizeStatusMessage))
                        <span class="valid-feedback mr-2 d-block" role="alert">
                            {{ $sizeStatusMessage[$size->id] }}
                        </span>
                    @endif
                </span>
            @endforeach

            @if($purchaseOrderItem->piece_quantity)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <input wire:model="sizes.piece.total"
                        wire:change="setSizeTotal($event.target.value, 'piece')"
                        type="text" class="text-center form-control flex-fill
                        @if(array_key_exists('piece', $sizeErrorMessage)
                            && $sizeErrorMessage['piece']) is-invalid
                        @endif
                        @if(array_key_exists('piece', $sizeStatusMessage)
                            && $sizeStatusMessage['piece']) border-success
                        @endif"/>

                    @if(array_key_exists('piece', $sizeErrorMessage))
                        <span class="invalid-feedback mr-2 d-block" role="alert">
                            {{ $sizeErrorMessage['piece'] }}
                        </span>
                    @endif

                    @if(array_key_exists('piece', $sizeStatusMessage))
                        <span class="valid-feedback mr-2 d-block" role="alert">
                            {{ $sizeStatusMessage['piece'] }}
                        </span>
                    @endif
                </span>
            @endif
        {{-- @else
            <div class="text-center">
                @foreach($receiptEntry->sizes as $size)
                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                        <span class="form-control border-0 flex-fill">
                            {{ object_get($size->pivot, 'total', 0) }}
                        </span>
                    </span>
                @endforeach

                @if($purchaseOrderItem->piece_quantity)
                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                        <span class="form-control border-0 flex-fill">
                            {{ $receiptEntry->piece_quantity }}
                        </span>
                    </span>
                @endif
            </div>
        @endif --}}
    </td>
    {{-- Received Quantity --}}

    {{-- Cost Per Unit --}}
    <td class="align-middle" style="width: 16%;">
        @foreach($receiptEntry->sizes as $size)
            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                <span class="form-control border-0 text-right">
                    <div class="d-inline-flex">
                        @php
                            $currentSize = $purchaseOrderItem->sizes()->where('sizes.id', $size->id)->first()
                        @endphp

                        ₱{{ number_format($receiptEntry->cost_per_unit * $size->quantity, 4) }}

                        {{-- <a href="{{ route('supplierItemDiscounts.index', [
                            $purchaseOrderItem->supplierItem->supplier->id,
                            $purchaseOrderItem->supplierItem->id]) }}"
                            class="ml-2" target="_blank">
                            <i class="la la-edit"></i>
                        </a> --}}
                    </div>
                </span>
            </span>
        @endforeach

        @if($purchaseOrderItem->piece_quantity)
            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                <span class="form-control border-0 flex-fill text-right">
                    <div class="d-inline-flex">
                        ₱{{ number_format($receiptEntry->cost_per_unit, 4) }}

                        {{-- <a href="{{ route('supplierItemDiscounts.index', [
                            $purchaseOrderItem->supplierItem->supplier->id,
                            $purchaseOrderItem->supplierItem->id]) }}"
                            class="ml-2" target="_blank">
                            <i class="la la-edit"></i>
                        </a> --}}
                    </div>
                </span>
            </span>
        @endif
    </td>
    {{-- Cost Per Unit --}}

    {{-- Total Cost --}}
    <td class="align-middle">
        @foreach($receiptEntry->sizes as $size)
            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                <span class="form-control border-0 flex-fill">
                    @money(($receiptEntry->discounted_unit_price
                        * $size->total_quantity) ?? 0, 'PHP')
                </span>
            </span>
        @endforeach

        @if($purchaseOrderItem->piece_quantity)
            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                <span class="form-control border-0 flex-fill">
                    @money($receiptEntry->discounted_unit_price
                        * $receiptEntry->piece_quantity ?? 0, 'PHP')
                </span>
            </span>
        @endif
    </td>
    {{-- Total Cost --}}

    {{-- Actions --}}
    <td class="align-middle">
        <div class="d-inline-flex align-items-center">
          {{-- @if($receiptEntry->purchaseOrderItem->state != App\Enums\PurchaseOrderItemState::COMPLETED)
            @if($receiptEntry->is_saved != 1)
                <a href="{{ route('supplierItems.edit', ['from' => url()->current(), 'purchaseOrderId' => $purchaseOrder->id, $purchaseOrderItem->supplierItem->supplier->id, $purchaseOrderItem->supplierItem->id]) }}"
                    class="btn btn-sm btn-clean btn-icon" title="Edit Item Price">
                    <i class="la la-edit"></i>
                </a>
                <button wire:click="confirm('{{ $receiptEntry->id }}')"
                    type="submit" value="Save" class="flex-fill">
                    <i class="fas fa-lock-open"></i>
                </button>
            @endif

            @if($purchaseOrder->is_finalized)
                <i class="fas fa-lock mr-3"></i>
                @if($receiptEntry->received_quantity
                    > $purchaseOrderItem->inventories->sum('quantity'))
                    <a href="{{ route('receiptEntries.inventory',
                        $receiptEntry->id) }}">
                        <button class="btn btn-success text-nowrap">
                            To Inventory
                        </button>
                    </a>
                @endif
            @endif
        @endif --}}




            @if($receiptEntry->purchaseOrderItem->state != App\Enums\PurchaseOrderItemState::COMPLETED)
                @if($purchaseOrder->is_finalized)
                    {{-- <i class="fas fa-lock mr-3"></i> --}}
                    @if($receiptEntry->received_quantity
                        > $purchaseOrderItem->inventories->sum('quantity'))
                        <a href="{{ route('receiptEntries.inventory',
                            $receiptEntry->id) }}">
                            <button class="btn btn-success text-nowrap">
                                To Inventory
                            </button>
                        </a>
                    @endif
                @else
                    {{-- @if($receiptEntry->is_saved != 1) --}}
                        <a href="{{ route('supplierItems.edit', ['from' => url()->current(), 'purchaseOrderId' => $purchaseOrder->id, $purchaseOrderItem->supplierItem->supplier->id, $purchaseOrderItem->supplierItem->id]) }}"
                          class="btn btn-sm btn-clean btn-icon" title="Edit Item Price">
                            <i class="la la-edit"></i>
                        </a>
                    {{-- @endif --}}

                  <button wire:click="saveReceiptEntry" type="submit" value="Save" class="flex-fill mt-1">
                      @if ($receiptEntry->is_saved == 1)
                        <i class="far fa-check-square"></i>
                      @else
                        <i class="far fa-square"></i>
                      @endif
                  </button>



                  {{-- <div>
                      @foreach($purchaseOrderItem->sizes as $size)
                          <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                              <button wire:model="sizes.{{ $size->id }}.total" wire:click="saveReceiptEntry" type="submit" value="Save" class="flex-fill mt-1">
                                  @if ($receiptEntry->is_saved == 1)
                                    <i class="far fa-check-square"></i>
                                  @else
                                    <i class="far fa-square"></i>
                                  @endif
                              </button>
                          </span>
                      @endforeach

                      @if($purchaseOrderItem->piece_quantity)
                          <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                              <button wire:model="sizes.piece.total" wire:click="saveReceiptEntry" type="submit" value="Save" class="flex-fill mt-1">
                                  @if ($receiptEntry->is_saved == 1)
                                    <i class="far fa-check-square"></i>
                                  @else
                                    <i class="far fa-square"></i>
                                  @endif
                              </button>
                          </span>
                      @endif
                  </div> --}}
                @endif
            @endif
        </div>
    </td>
    {{-- Actions --}}
</tr>
