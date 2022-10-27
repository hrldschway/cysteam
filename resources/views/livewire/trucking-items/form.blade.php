<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>
                    @if ($truckingItemId)
                        Adjust Trucking Item
                    @else
                        Add Trucking Item
                    @endif
                </h3>
            </div>

            <div class="card-body">
                <form wire:submit.prevent="submit" method="POST">
                    @csrf
                    {{-- Trucking --}}
                    <div class="form-group row">
                        <label for="trucking_id" class="col-md-4 col-form-label text-md-right">
                            Trucking:
                        </label>
                        <label for="trucking_id" class="col-md-6 col-form-label pr-7">
                            {{ $trucking->name }}
                        </label>
                        <input type="hidden" name="trucking_id" value="{{ $trucking->id }}">
                    </div>
                    {{-- Trucking --}}

                    {{-- Item --}}
                    @if ($truckingItemId)
                        <div class="form-group row">
                            <label for="item_id" class="col-md-4 col-form-label text-md-right">
                                Item:
                            </label>
                            <label for="item_id" class="col-md-6 col-form-label pr-7">
                                {{ object_get($truckingItem->item, 'name', null) }}
                                {{ $truckingItem->item->brand ? '(' . $truckingItem->item->brand->name . ')' : '' }}
                            </label>
                            <input type="hidden" id="item_id" value="{{ $truckingItem->item_id }}" />
                        </div>
                    @else
                        <div class="form-group row">
                            <label for="item_id" class="col-md-4 col-form-label text-md-right">
                                Item:
                            </label>
                            <div class="col-md-6">
                                <div wire:ignore>
                                    <select id="item"
                                        class="form-control @error('selectedItem') is-invalid @enderror">
                                        <option value=""></option>
                                        @foreach ($items as $item)
                                            <option value="{{ $item->id }}"
                                                @if ($selectedItem == $item->id) selected="selected" @endif>
                                                {{ $item->name }}
                                                {{ $item->brand ? '(' . $item->brand->name . ')' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @error('selectedItem')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    @endif
                    {{-- Item --}}

                    {{-- Sizes --}}
                    <div class="form-group row">
                        <label for="size" class="col-md-4 col-form-label text-md-right">
                            Select Sizes:
                        </label>
                        <div class="col-md-6">
                            <select class="form-control" id="selectedSize">
                                <option value="" disabled selected
                                    @if ($selectedItem || object_get($truckingItem, 'item_id', false)) disabled @endif>
                                    Select a size.
                                </option>
                                @foreach ($sizes as $size)
                                    <option value="{{ $size->id }}">
                                        {{ ucwords(object_get($size, 'name', null)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    {{-- Sizes --}}

                    {{-- Selected Sizes --}}
                    @if ($selectedItem)
                        <div class="offset-md-1 col-md-9">
                            @if ($selectedSizeMessage)
                                <div class="alert alert-danger alert-styled-left alert-dismissible">
                                    <button type="button" class="close"
                                        data-dismiss="alert"><span>&times;</span></button>
                                    {{ $selectedSizeMessage }}
                                </div>
                            @endif
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th style="width: 30%">Size Name</th>
                                            <th class="text-center">Total Qty</th>
                                            <th class="text-right" style="width: 5%"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($selectedSizes as $selectedSize)
                                            <tr class="item-wrapper" style="border-bottom: 0">
                                                <td class="align-middle">
                                                    <div class="d-inline-flex flex-column">
                                                        <span>
                                                            {{ object_get(App\Models\Size::find($selectedSize['id']), 'name', null) }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <a wire:click="decreaseSelectedSize({{ $selectedSize['id'] }})"
                                                        class="btn btn-xs btn-light-success btn-icon mr-2"
                                                        data-element="button" data-item="1">
                                                        <div wire:loading
                                                            wire:target="decreaseSelectedSize({{ $selectedSize['id'] }})">
                                                            <i class="spinner-border spinner-border-sm"></i>
                                                        </div>
                                                        <div wire:loading.remove
                                                            wire:target="decreaseSelectedSize({{ $selectedSize['id'] }})">
                                                            <i class="ki ki-minus icon-xs"></i>
                                                        </div>
                                                    </a>
                                                    <span class="mr-2 font-weight-bolder">
                                                        <input
                                                            wire:change="manualSelectedSize($event.target.value, {{ $selectedSize['id'] }})"
                                                            wire:model="selectedSizes.{{ $selectedSize['id'] }}.total"
                                                            type="text" style="width: 30px;" class="text-center"
                                                            data-element="input">
                                                    </span>
                                                    <a wire:click="increaseSelectedSize({{ $selectedSize['id'] }})"
                                                        class="btn btn-xs btn-light-success btn-icon"
                                                        data-element="button" data-item="1">
                                                        <div wire:loading
                                                            wire:target="increaseSelectedSize({{ $selectedSize['id'] }})">
                                                            <i class="spinner-border spinner-border-sm"></i>
                                                        </div>
                                                        <div wire:loading.remove
                                                            wire:target="increaseSelectedSize({{ $selectedSize['id'] }})">
                                                            <i class="ki ki-plus icon-xs"></i>
                                                        </div>
                                                    </a>
                                                </td>
                                                <td class="text-right align-middle font-weight-bolder">
                                                    <a wire:click="detachSize({{ $selectedSize['id'] }})"
                                                        class="btn btn-xs btn-light-danger btn-icon mr-2">
                                                        <div wire:loading
                                                            wire:target="detachSize({{ $selectedSize['id'] }})">
                                                            <i class="spinner-border spinner-border-sm"></i>
                                                        </div>
                                                        <div wire:loading.remove
                                                            wire:target="detachSize({{ $selectedSize['id'] }})">
                                                            <i class="ki ki-close icon-xs"></i>
                                                        </div>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr class="item-wrapper" style="border-bottom: 0">
                                            <td class="align-middle">
                                                <div class="d-inline-flex flex-column">
                                                    <span>Piece</span>
                                                </div>
                                            </td>
                                            <td class="text-center align-middle">
                                                <a wire:click="decreaseSelectedSize('piece')"
                                                    class="btn btn-xs btn-light-success btn-icon mr-2"
                                                    data-element="button" data-item="1">
                                                    <div wire:loading wire:target="decreaseSelectedSize('piece')">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove
                                                        wire:target="decreaseSelectedSize('piece')">
                                                        <i class="ki ki-minus icon-xs"></i>
                                                    </div>
                                                </a>
                                                <span class="mr-2 font-weight-bolder">
                                                    <input
                                                        wire:change="manualSelectedSize($event.target.value, 'piece')"
                                                        wire:model="quantityByPiece" type="text"
                                                        style="width: 30px;" class="text-center"
                                                        data-element="input">
                                                </span>
                                                <a wire:click="increaseSelectedSize('piece')"
                                                    class="btn btn-xs btn-light-success btn-icon"
                                                    data-element="button" data-item="1">
                                                    <div wire:loading wire:target="increaseSelectedSize('piece')">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove
                                                        wire:target="increaseSelectedSize('piece')">
                                                        <i class="ki ki-plus icon-xs"></i>
                                                    </div>
                                                </a>
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                    {{-- Selected Sizes --}}

                    {{-- Total Quantity --}}
                    <div class="form-group row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">
                            Total Quantity:
                        </label>

                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                {{ $totalQuantity }}
                            </span>
                        </div>
                    </div>
                    {{-- Total Quantity --}}

                    {{-- Allowed Total Quantity --}}
                    <div class="form-group row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">
                            Allowed Total Quantity:
                        </label>

                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                {{ $allowedTotalQuantity }}
                            </span>
                        </div>
                    </div>
                    {{-- Allowed Total Quantity --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button wire:loading.attr="disabled" type="submit" class="btn btn-primary"
                                @if ($totalQuantity == 0) disabled @endif>
                                @if ($truckingItemId)
                                    Update
                                @else
                                    Create
                                @endif
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#item').select2({
                placeholder: 'Select an item.',
                width: 'resolve',
                dropdownAutoWidth: false,
            });
        });

        $('#item').on('change', function(e) {
            @this.set('selectedItem', e.target.value);
        });

        $('#selectedSize').on('change', function(e) {
            @this.addSelectedSize(e.target.value);
            $('#selectedSize').val('');
        });
    </script>
@endpush
