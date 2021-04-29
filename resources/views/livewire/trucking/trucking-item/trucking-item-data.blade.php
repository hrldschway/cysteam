@if ($columnName == 'actual_quantity')
    <div class="text-center">
        <span>{{ $truckingItem->{$columnName} }}</span>
    </div>
@else
    <input wire:model.debounce.1000ms="value" type="text" class="text-center form-control flex-fill" id="trucking_item_id-{{ $truckingItem->id }}"/>
@endif