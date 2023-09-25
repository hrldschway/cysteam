<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>
                    @if ($inventoryWithdrawalItemId)
                        Edit
                    @else
                        Create
                    @endif
                    Inventory Withdrawal Item
                </h3>
            </div>

            <div class="card-body">
                <form method="POST" wire:submit.prevent="save">
                    @csrf

                    <div class="form-group row">
                        @if ($inventoryWithdrawalItemId)
                            <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
                            <div class="col-md-6 form-control border-0">
                                <a href="{{ route('items.show', $inventoryWithdrawalItem->item_id) }}">
                                    {{ object_get(App\Models\Item::find($inventoryWithdrawalItem->item_id), 'name', null) }}
                                </a>
                            </div>
                        @endif
                    </div>

                    @if (!$inventoryWithdrawalItemId)
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label text-md-right">Item:</label>
                            <div class="col-md-6">
                                <div wire:ignore>
                                    <select wire:model="selectedItem" id="item"></select>
                                </div>

                                @error('selectedItem')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    @endif

                    <div class="form-group row">
                        {{-- Cost --}}
                        <label for="cost" class="col-md-4 col-form-label text-md-right">Cost:</label>
                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                @money($cost ?? 0, 'PHP')
                            </span>
                        </div>
                        {{-- Cost --}}
                    </div>

                    <div class="form-group row">
                        {{-- Price --}}
                        <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>
                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                @money($price ?? 0, 'PHP')
                            </span>
                        </div>
                        {{-- Price --}}

                        {{-- Price with Tax --}}
                        <label for="priceWithTax" class="col-md-4 col-form-label text-md-right">Price with Tax:</label>
                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                @money($priceWithTax ?? 0, 'PHP')
                            </span>
                        </div>
                        {{-- Price with Tax --}}
                    </div>

                    {{-- Selected Sizes --}}
                    @if ($selectedItem)
                        <div class="offset-md-1 col-md-9">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th row="50%">Size Name</th>
                                            <th class="text-right">Total Quantity</th>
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
                                                <td class="text-right align-middle">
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
                                            </tr>
                                        @endforeach

                                        <tr class="item-wrapper" style="border-bottom: 0">
                                            <td class="align-middle">
                                                <div class="d-inline-flex flex-column">
                                                    <span>Piece</span>
                                                </div>
                                            </td>
                                            <td class="text-right align-middle">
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
                                                        wire:model="quantityByPiece" type="text" style="width: 30px;"
                                                        class="text-center" data-element="input">
                                                </span>
                                                <a wire:click="increaseSelectedSize('piece')"
                                                    class="btn btn-xs btn-light-success btn-icon" data-element="button"
                                                    data-item="1">
                                                    <div wire:loading wire:target="increaseSelectedSize('piece')">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove
                                                        wire:target="increaseSelectedSize('piece')">
                                                        <i class="ki ki-plus icon-xs"></i>
                                                    </div>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                    {{-- Selected Sizes --}}

                    <div class="form-group row">
                        {{-- Total Quantity --}}
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">Total Quantity:</label>

                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                {{ $totalQuantity }}
                            </span>
                        </div>
                        {{-- Total Quantity --}}

                        {{-- Allowed Total Quantity --}}
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity in
                            Inventory:</label>

                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                {{ $allowedTotalQuantity }}
                            </span>
                        </div>
                        {{-- Allowed Total Quantity --}}
                    </div>


                    {{-- Error Message --}}
                    @if ($errorMessage)
                        <div class="form-group row">
                            <div class="offset-1 col-form-label col-9 alert alert-danger" role="alert">
                                {{ $errorMessage }}
                            </div>
                        </div>
                    @endif
                    {{-- Error Message --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button wire:target="save" wire:loading.attr="disabled" type="submit"
                                class="btn btn-primary" @if ($totalQuantity <= 0 || $this->errorMessage) disabled @endif>
                                @if ($inventoryWithdrawalItemId)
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
            renderItemsSelect();

            $('#item').on('change', function(e) {
                @this.set('selectedItem', e.target.value);
            });

            $('#selectedSize').on('change', function(e) {
                @this.addSelectedSize(e.target.value);
                $('#selectedSize').val('');
            });
        });

        function renderItemsSelect() {
            $('#item').select2({
                placeholder: 'Select an item.',
                width: "100%",
                ajax: {
                    url: "{{ route('inventoryWithdrawals.items', [$inventoryWithdrawal->id]) }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });
        }
    </script>
@endpush
