<tr class="item-wrapper">
    <td class="align-middle">
        <div class="d-flex align-items-center">
            <div class="symbol symbol-50 symbol-light-success">
                <div class="symbol-label font-size-h5">
                    {{ Str::upper(substr($truckingItem->item->name, 0, 3)) }}
                </div>
            </div>
            <div class="ml-3">
                <span class="text-dark-75 line-height-sm d-block pb-1">
                    <a href="{{ route('items.show', $truckingItem->item->id) }}">
                        {{ $truckingItem->item->name }}
                        {{ $truckingItem->item->brand ? '(' . $truckingItem->item->brand->name . ')' : '' }}
                    </a>
                </span>
            </div>
        </div>
    </td>

    <td class="align-middle">
        <div class="text-center">
            <span>{{ $truckingItem->quantity }}</span>
        </div>
    </td>

    <td class="align-middle font-weight-bolder d-flex-inline" id="scroll">
        @if (!$truckingItem->is_ended || $editMode)
            <input wire:model.debounce.1000ms="endingInventory" type="text"
                class="text-center form-control flex-fill" />
        @else
            <div class="text-center">
                <span>{{ $truckingItem->ending_inventory }}</span>
            </div>
        @endif
    </td>

    <td class="align-middle font-weight-bolder d-flex-inline">
        <div class="text-center">
            <span>{{ $truckingItem->actual_quantity }}</span>
        </div>
    </td>

    <td class="align-middle font-weight-bolder d-flex-inline">
        <div class="text-center">
            {{ $truckingItem->cart_sold_quantity }}
        </div>
    </td>

    <td class="align-middle font-weight-bolder d-flex-inline">
        <div class="text-center">
            {{ $truckingItem->oversold }}
        </div>
    </td>

    <td class="align-middle font-weight-bolder d-flex-inline">
        <div class="text-center">
            @money($truckingItem->item->purchase_price * $truckingItem->quantity ?? 0, 'PHP')
        </div>
    </td>

    <td class="align-middle font-weight-bolder d-flex-inline">
        <div class="text-center">
            @money($truckingItem->actual_quantity * $truckingItem->price_with_tax ?? 0, 'PHP')
        </div>
    </td>

    <td class="align-middle font-weight-bolder d-flex-inline">
        <div class="text-center">
            @money($truckingItem->cart_sold_quantity * $truckingItem->price_with_tax ?? 0, 'PHP')
        </div>
    </td>

    <td class="align-middle font-weight-bolder d-flex-inline">
        <div class="text-center">
            @if ($truckingItem->difference < 0)
                <span class="text-danger">@money($truckingItem->difference ?? 0, 'PHP')</span>
            @elseif ($truckingItem->difference == 0)
                <span>@money($truckingItem->difference ?? 0, 'PHP')</span>
            @else
                <span class="text-success">@money($truckingItem->difference ?? 0, 'PHP')</span>
            @endif
        </div>
    </td>

    <td class="align-middle font-weight-bolder d-flex-inline">
        @if (!$truckingItem->is_ended || $editMode)
            <button wire:click="endTruckingItem" class="btn btn-sm btn-primary">
                Save
            </button>
        @else
            <button wire:click="enableEditTruckingItem" class="btn btn-sm btn-primary">
                Edit
            </button>
        @endif
    </td>
</tr>
