<div class="row">
    <div class="col-md-8">
        <!--begin::Card-->
        <div class="card card-custom gutter-b example example-compact">
            <div class="card-header">
                <h3 class="card-title">
                    @if($pricingItem->id)
                        Edit
                    @else
                        Create
                    @endif
                    Pricing Item</h3>
            </div>

            <div class="card-body">
                <form wire:submit.prevent="save">
                    @csrf

                    {{-- Item --}}
                    <div class="form-group row">
                        <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>
                        <div class="col-md-6">
                            @if($pricingItem->item)
                                <div class="form-control border-0">
                                    <a href="{{ route('items.show', $pricingItem->item_id) }}">
                                        {{ object_get($pricingItem->item, 'name_with_brand', null) }}
                                    </a>
                                </div>
                            @else
                                <div wire:ignore>
                                    <select wire:model="selectedItem" id="item" name="selectedItem" 
                                        class="form-control border-0 
                                        @error('selectedItem') is-invalid @enderror">
                                    </select>
                                </div>
                            @endif

                            @error('selectedItem')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Item --}}
                    
                    {{-- Original Item Price --}}
                    @if($selectedItem)
                        <div class="form-group row">
                            <label for="price" class="col-md-4 col-form-label text-md-right">Original Item Price:</label>

                            <div class="col-md-6">
                                <span class="form-control border-0 text-right">
                                    @money($itemPrice ?? 0, 'PHP')
                                </span>
                            </div>
                        </div>
                    @endif
                    {{-- Original Item Price --}}

                    {{-- Discount --}}
                    <div class="form-group row">
                        <label for="price" class="col-md-4 col-form-label text-md-right">Discount:</label>

                        <div class="col-md-6">
                            <input wire:model="discount" id="discount" name="discount" 
                                class="form-control text-right @error('discount') is-invalid @enderror" />

                            @error('discount')
                                <span class="invalid-feedback ml-4" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Discount --}}

                    {{-- Use as Percentage --}}
                    <div class="form-group row">
                        <label for="isPercentage" class="col-md-4 text-md-right">Use as Percentage:</label>

                        <div class="col-md-6">
                            <label class="checkbox">
                                <input wire:model="isPercentage" type="checkbox" id="isPercentage"
                                    @if($isPercentage) checked="checked" @endif>
                                <span></span>
                            </label>
                            @error('isPercentage')
                                <span class="invalid-feedback ml-4" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Use as Percentage --}}
                    
                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary"
                                @if($errors->all()) disabled @endif>
                                @if($pricingItem->id)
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
        });

        function renderItemsSelect() {
            $('#item').select2({
                placeholder: 'Select an item.',
                width: "100%",
                allowClear: true,
                minimumInputLength: 3,
                ajax: {
                    url: "{{ route('pricingItems.items', $pricing->id) }}",
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page || 1,
                            pricing: "{{ $pricing->id }}",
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