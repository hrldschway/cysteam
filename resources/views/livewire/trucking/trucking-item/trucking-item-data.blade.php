@if ($columnName == 'actual_quantity')
    <input wire:model.debounce.1000ms="value" type="text" class="text-center form-control flex-fill" />
@else
    <div class="text-center">
        <span>{{ $truckingItem->{$columnName} }}</span>
    </div>
@endif