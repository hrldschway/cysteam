@if ($columnName == 'actual_inventory')
    <input wire:model.debounce.1000ms="value" type="text" class="text-center form-control flex-fill" />
@else
    <div class="text-center">
        @php $discrepancy = $inventoryCountDiscrepancy->actual_inventory - $inventoryCountDiscrepancy->quantity @endphp
        <span>
            @if($columnName == 'discrepancy')
                {{ $discrepancy }}
            @else
                {{ $inventoryCountDiscrepancy->{$columnName} }}
            @endif
        </span>
    </div>
@endif