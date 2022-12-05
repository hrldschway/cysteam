<div class="row">
    <div class="col-md-6">
        <!--begin::Card-->
        <div class="card card-custom gutter-b example example-compact">
            <div class="card-header">
                <h3 class="card-title">
                    @if ($purchaseQuotationItemId)
                        Edit
                    @else
                        Create
                    @endif
                    Purchase Quotation Item
                </h3>
            </div>

            <div class="card-body">
                <!--begin::Form-->
                <form method="POST" wire:submit.prevent="save">
                    @csrf

                    <div class="form-group row">
                        <label for="item_id" class="col-md-4 col-form-label text-md-right">
                            Item:
                        </label>

                        <div class="col-md-6">
                            <div wire:ignore>
                                <select id="item-select"
                                    class="form-control @error('selectedItem') is-invalid @enderror">
                                </select>
                            </div>

                            @error('selectedItem')
                                <span class="text-danger error" role="alert">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>

                    @if ($selectedItem)
                        <div class="form-group row">
                            <label for="size" class="col-md-4 col-form-label text-md-right">
                                Size:
                            </label>
                            <div class="col-md-6">
                                <div wire:ignore>
                                    <select id="size-select"
                                        class="form-control @error('selectedSize') is-invalid @enderror">
                                        <option value="0">
                                            Piece
                                        </option>
                                    </select>
                                </div>

                                @error('selectedSizes')
                                    <span class="text-danger error" role="alert">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>
                    @endif

                    {{-- Quantity --}}
                    <div class="form-group row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">
                            Quantity:
                        </label>

                        <div class="col-md-6">
                            <input type="text"
                                class="form-control @error('quantity') is-invalid @enderror text-right"
                                wire:model.lazy="quantity" type="text" placeholder="Quantity">

                            @error('quantity')
                                <span class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Quantity --}}

                    {{-- Unit Price --}}
                    <div class="form-group row">
                        <label for="unit_price" class="col-md-4 col-form-label text-md-right">
                            Unit Price:
                        </label>

                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        ₱
                                    </span>
                                </div>
                                <input id="unit_price" type="text"
                                    class="form-control @error('unitPrice') is-invalid @enderror text-right"
                                    wire:model.lazy="unitPrice" type="text" placeholder="Unit Price">

                                @error('unitPrice')
                                    <span class="invalid-feedback" role="alert">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    {{-- Unit Price --}}

                    {{-- Amount --}}
                    <div class="form-group row">
                        <label for="amount" class="col-md-4 col-form-label text-md-right">
                            Amount:
                        </label>

                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        ₱
                                    </span>
                                </div>
                                <input id="amount" type="text"
                                    class="form-control @error('amount') is-invalid @enderror text-right"
                                    wire:model.lazy="amount" type="text" placeholder="Amount">

                                @error('amount')
                                    <span class="invalid-feedback" role="alert">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    {{-- Amount --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button wire:loading.attr="disabled" type="submit" class="btn btn-primary">
                                @if ($purchaseQuotationItemId)
                                    Update
                                @else
                                    Create
                                @endif
                            </button>
                        </div>
                    </div>
                </form>
                <!--end::Form-->
            </div>
        </div>
        <!--end::Card-->
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderItemsSelect();

            $('#item-select').on('change', function(e) {
                @this.set('selectedItem', e.target.value);
            });

            window.addEventListener('render-item-size-select', event => {
                renderSizesSelect(event.detail.itemSizeRoute);
            });
        });

        function renderItemsSelect() {
            $('#item-select').select2({
                placeholder: 'Select item.',
                width: '100%',
                ajax: {
                    url: @this.supplierItemRoute,
                    data: function(params) {
                        const query = {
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

            if (@this.selectedItem) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.selectedItem)
                    .text(@this.selectedItemText);
                $('#item-select').append($newOption).trigger('change');
                @this.renderItemSizeSelect();
            }

            if (@this.purchaseQuotationItemId) {
                $('#item-select').attr('disabled', 'disabled');
            }

            $('#item-select').on('change', function(e) {
                @this.set('selectedItem', e.target.value);
                @this.renderItemSizeSelect();
            });
        }

        function renderSizesSelect(itemRoute) {
            console.log('rednering item size select');
            $('#size-select').select2({
                placeholder: 'Select size',
                width: '100%',
                ajax: {
                    url: itemRoute,
                    data: function(params) {
                        const query = {
                            search: params.term,
                            page: params.page || 1
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages
                            }
                        }
                    }
                }
            });

            $('#size-select').on('change', function(e) {
                @this.set('selectedSize', e.target.value);
            });
        }
    </script>
@endpush
