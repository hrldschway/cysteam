@if(($columnName == 'received_quantity' || $columnName == 'cost_per_unit' 
    || $columnName == 'size') && !$receiptEntry->generalInventory && !$receiptEntry->is_saved)
    <input wire:model.debounce.1000ms="value" type="text" class="text-center form-control flex-fill" />
@else
    <div class="text-center">
        <span class="form-control border-0 flex-fill">
            @if($columnName == 'received_quantity')
                {{ $receiptEntry->{$columnName} }}
            @elseif($columnName == 'balance')
                {{ $value }}
            @else
                @money($receiptEntry->{$columnName} ?? 0, 'PHP')
            @endif
        </span>
    </div>
@endif