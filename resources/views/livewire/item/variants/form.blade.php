<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ $itemVariant->id ? 'Update' : 'Create' }} 
                Create Item Variant
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Variant</label>
            <div wire:ignore>
                @if ($itemVariant->id)
                    <input readonly value="{{ $itemVariant->variant->name }}" class="form-control">
                @else
                    <select wire:model.lazy="itemVariant.variant_id" id="item-variant-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                @endif
            </div>
            @error('itemVariant.variant_id')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Price
            </label>

            <input wire:model.lazy="itemVariant.price" type="text" placeholder="Enter price"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('itemVariant.price')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        @if(!$itemVariant->id && $itemVariants->isNotEmpty())
            <div class="mb-8">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Duplicate Ingredients From</label>
                <div wire:ignore>
                    <select wire:model.lazy="selectedVariant" id="selected-variant"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('selectedVariant')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
        @endif

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="save" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </div>
                    <span wire:loading.remove wire:target="save">Save</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderItemVariantsSelect();
        renderDuplicateItemVariantSelect();

        function renderItemVariantsSelect() {
            $('#item-variant-select').select2({
                placeholder: 'Select a variant.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('itemVariants.variants', $item->id) }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#item-variant-select').on('change', function(e) {
                @this.set('itemVariant.variant_id', e.target.value);
            });

            if(@this.itemVariant.variant_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.itemVariant.variant_id)
                    .text(@this.itemVariantName);
                $("#item-variant-select").append($newOption).trigger('change');
            }
        }

        function renderDuplicateItemVariantSelect()
        {
            $('#selected-variant').select2({
                placeholder: 'Select item variant to duplicate ingredients.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.getItemVariants', $item->id) }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#selected-variant').on('change', function(e) {
                @this.set('selectedVariant', e.target.value);
            });
        }
    });
</script>
