<form class="form-app-create" method="POST" wire:submit.prevent="save">
    @csrf

    <div class="form-group row">
        <label for="itemVariant.variant_id" class="col-md-4 col-form-label text-md-right">
            Variant:
        </label>
        <div class="col-md-6">
            @if(!$itemVariant->id)
                <div wire:ignore>
                    <select wire:model="itemVariant.variant_id" id="selectedVariant"
                        class="form-control @error('itemVariant.variant_id') is-invalid @enderror">
                    </select>
                </div>

                @error('itemVariant.variant_id')
                <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            @else
                <div class="form-control border-0">
                    <a href="{{ route('variants.show', $itemVariant->variant_id) }}" target="_blank">
                        {{ object_get(App\Models\Variant::find($itemVariant->variant_id), 'name', null) }}
                    </a>
                </div>
            @endif
        </div>
    </div>


    <div class="form-group row">
        <label for="itemVariant.quantity" class="col-md-4 col-form-label text-md-right">
            Quantity:
        </label>

        <div class="col-md-6">
            <input wire:model="itemVariant.quantity" id="itemVariant.quantity" type="text"
                class="form-control text-right @error('itemVariant.quantity') is-invalid @enderror"
                name="itemVariant.quantity" value="{{ old('itemVariant.quantity', $itemVariant->quantity ?? null) }}"
                placeholder="Quantity" required>

            @error('itemVariant.quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="itemVariant.price" class="col-md-4 col-form-label text-md-right">
            Price:
        </label>

        <div class="col-md-6">
            <input wire:model="itemVariant.price" id="itemVariant.price" type="text"
                class="form-control text-right @error('itemVariant.price') is-invalid @enderror"
                name="itemVariant.price" value="{{ old('itemVariant.price', $itemVariant->price ?? null) }}"
                placeholder="Price" required>

            @error('itemVariant.price')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="itemVariant.cost" class="col-md-4 col-form-label text-md-right">
            Cost:
        </label>

        <div class="col-md-6">
            <input wire:model="itemVariant.cost" id="itemVariant.cost" type="text"
                class="form-control text-right @error('itemVariant.cost') is-invalid @enderror" name="itemVariant.cost"
                value="{{ old('itemVariant.cost', $itemVariant->cost ?? null) }}" placeholder="Cost" required>

            @error('itemVariant.cost')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
    </div>

    <div class="form-group row mb-0">
        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-app-create">
                @if($itemVariant->id) Update @else Create @endif
            </button>
        </div>
    </div>
</form>

@push('scripts')
    <script>
        $(document).ready(function() {
                    renderItemsSelect();
                    $('#selectedVariant').on('change', function(e) {
                        @this.set('itemVariant.variant_id', e.target.value);
                    });
                });
                function renderItemsSelect() {
                    $('#selectedVariant').select2({
                        placeholder: 'Select a variant.',
                        width: "100%",
                        ajax: {
                            url: "{{ route('itemVariants.variants', $item->id) }}",
                            data: function(params) {
                                return {
                                    search: params.term,
                                    page: params.page || 1,
                                    variant_id: "{{ $itemVariant->variant_id }}"
                                }
                            },
                            processResults: function (data) {
                                return {
                                    results: data.results,
                                    pagination: {
                                        more: data.hasMorePages,
                                    },
                                };
                            }
                        }
                    });
                }
    </script>
@endpush
