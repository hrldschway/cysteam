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
    <td class="align-middle"  id="scroll">
        @if ($receiptEntry->is_saved != 1)
            @foreach($purchaseOrderItem->sizes as $size)
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="sizes.{{ $size->id }}.total"
                            wire:change="setSizeTotal($event.target.value, {{ $size->id }})" 
                            type="text" class="text-center form-control col-10
                            @if(array_key_exists($size->id, $sizeErrorMessage) 
                                && $sizeErrorMessage[$size->id]) is-invalid 
                            @endif"/>

                        <div class="input-group-append">
                            <a href="{{ route('supplierItems.edit', [$purchaseOrderItem->supplierItem->supplier->id, 
                                $purchaseOrderItem->supplierItem->id]) }}" class="input-group-text">
                                <i class="la la-edit"></i>
                            </a>
                        </div>
                    </div>
                            
                    @if(array_key_exists($size->id, $sizeErrorMessage))
                        <span class="invalid-feedback mr-2 d-block" role="alert">
                            <strong>
                                {{ $sizeErrorMessage[$size->id] }}
                            </strong>
                        </span>
                    @endif
                </div>
            @endforeach

            @if($purchaseOrderItem->piece_quantity)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <div class="form-inline">
                        <div class="input-group">
                            <input wire:model="sizes.piece.total"
                                wire:change="setSizeTotal($event.target.value, 'piece')" 
                                type="text" class="text-center form-control flex-fill
                                @if(array_key_exists('piece', $sizeErrorMessage) 
                                    && $sizeErrorMessage['piece']) is-invalid 
                                @endif"/>

                            <div class="input-group-append">
                                <a href="{{ route('supplierItems.edit', [$purchaseOrderItem->supplierItem->supplier->id, 
                                    $purchaseOrderItem->supplierItem->id]) }}" class="input-group-text">
                                    <i class="la la-edit"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    @if(array_key_exists('piece', $sizeErrorMessage))
                        <span class="invalid-feedback mr-2 d-block" role="alert">
                            <strong>{{ $sizeErrorMessage['piece'] }}</strong>
                        </span>
                    @endif
                </span>
            @endif
        @else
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
        @endif
    </td>
    {{-- Received Quantity --}}

    {{-- Balance --}}
    <td class="align-middle">
        <div class="text-center">
            @foreach($receiptEntry->sizes as $size)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <span class="form-control border-0 flex-fill">
                        @php $currentSize = $purchaseOrderItem->sizes()
                            ->where('sizes.id', $size->id)->first() @endphp
                        {{ object_get($currentSize->pivot, 'total', 0) 
                            - object_get($size->pivot, 'total', 1) }}
                    </span>
                </span>
            @endforeach

            @if($purchaseOrderItem->piece_quantity)
                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                    <span class="form-control border-0 flex-fill">
                        {{ ($purchaseOrderItem->piece_quantity 
                            - $receiptEntry->piece_quantity) }}
                    </span>
                </span>
            @endif
        </div>
    </td>
    {{-- Balance --}}

    {{-- Cost Per Unit --}}
    <td class="align-middle">
        @foreach($receiptEntry->sizes as $size)
            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                <span class="form-control border-0 flex-fill text-right">
                    @php $currentSize = $purchaseOrderItem->sizes()
                        ->where('sizes.id', $size->id)->first() @endphp
                    @money(number_format(round($receiptEntry->cost_per_unit 
                        * $size->quantity, 2), 2) ?? 0, 'PHP')
                </span>
            </span>
        @endforeach

        @if($purchaseOrderItem->piece_quantity)
            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                <span class="form-control border-0 flex-fill text-right">
                    @money($receiptEntry->cost_per_unit ?? 0, 'PHP')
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
                    @money(($receiptEntry->cost_per_unit 
                        * $size->total_quantity) ?? 0, 'PHP')
                </span>
            </span>
        @endforeach

        @if($purchaseOrderItem->piece_quantity)
            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                <span class="form-control border-0 flex-fill">
                    @money($receiptEntry->cost_per_unit
                        * $receiptEntry->piece_quantity ?? 0, 'PHP')
                </span>
            </span>
        @endif
    </td>
    {{-- Total Cost --}}

    {{-- Actions --}}
    <td class="align-middle">
        @if($receiptEntry->received_quantity)
            <div class="d-inline-flex align-items-center">
                @if($receiptEntry->is_saved != 1)
                    <button wire:click="confirm('{{ $receiptEntry->id }}')"
                        type="submit" value="Save" class="flex-fill">
                        <i class="fas fa-lock-open"></i>
                    </button>
                @endif

                @if($purchaseOrder->is_finalized)
                    <i class="fas fa-lock mr-3"></i>
                    @if($receiptEntry->received_quantity 
                        != $purchaseOrderItem->inventories->sum('quantity'))
                        <a href="{{ route('receiptEntries.inventory', 
                            $receiptEntry->id) }}">
                            <button class="btn btn-success font-weight-bolder text-nowrap">
                                To Inventory
                            </button>
                        </a>
                    @endif
                @endif
            </div>
        @endif
    </td>
    {{-- Actions --}}
</tr>