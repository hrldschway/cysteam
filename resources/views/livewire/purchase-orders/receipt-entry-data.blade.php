@if(($columnName == 'received_quantity' || $columnName == 'cost_per_unit') && !$receiptEntry->generalInventory)
    <input wire:model.debounce.1000ms="value" type="text" class="text-center form-control flex-fill" />
@else
    <div class="text-center">
        <span>
            @if($columnName == 'balance' || $columnName == 'received_quantity')
                {{ $receiptEntry->{$columnName} }}
            @else
                @money($receiptEntry->{$columnName} ?? 0, 'PHP')
            @endif
        </span>
    </div>
@endif