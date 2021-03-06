@if ($columnName == 'actual_inventory')
    <input wire:model.debounce.1000ms="value" type="text" class="text-center form-control flex-fill" />
@else
    <div class="text-center">
        <span>{{ $inventoryCountDiscrepancy->{$columnName} }}</span>
    </div>
@endif