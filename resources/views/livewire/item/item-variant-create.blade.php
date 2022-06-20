<div>
    <div class="flex justify-center text-center py-5 overflow-y-auto">
        <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-5">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Variant
                    </label>

<<<<<<< HEAD
                    <div wire:ignore>
                        <select wire:model.lazy="variant_id" id="variant"
=======
                    <div wire:ignore class="d-flex">
                        <select wire:model="variant_id" id="variant"
>>>>>>> develop
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                        <a href="{{ route('variants.index') }}" class="btn-sm btn-light ml-2" target="_blank">
                            <i class="icon-xl la la-plus"></i>
                        </a>
                    </div>
    
                    @error('variant_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-2">Price</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter Price" wire:model.lazy="price"/>
                    @error('price') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                @if(!$itemVariantId && $itemVariants->isNotEmpty())
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Duplicate Ingredients From
                        </label>

                        <div wire:ignore>
                            <select wire:model.lazy="selectedVariant" id="selected_variant"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                        </div>
        
                        @error('selectedVariant') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                @endif
            </div>

            <div wire:ignore class="bg-white-50 flex justify-end">
                <span class="flex w-full rounded-md mt-0 w-auto">
                    <button wire:click="closeCreateModal()" type="button" id="close_modal"
                        class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Close
                    </button>
                </span>

                <span class="flex w-full rounded-md ml-3 w-auto">
                    <button wire:click.prevent="store()" type="button" id="save_variant"
                        class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Save
                    </button>
                </span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).on('change','#variant',function (e){
            @this.set('variant_id', e.target.value);
        });

        $(document).on('change','#selected_variant',function (e){
            @this.set('selectedVariant', e.target.value);
        });
        
        $(document).ready(function() {
            window.addEventListener('load-variants', event => {
                renderVariantSelect();
                renderDuplicateSelect();

                function renderVariantSelect()
                {
                    $('#variant').select2({
                        placeholder: 'Select Variant.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('itemVariants.variants', $itemId) }}",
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
                }
            })

            function renderDuplicateSelect()
            {
                $('#selected_variant').select2({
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
            }
        });

        window.addEventListener('reset-selected-variant', event => {
            $('#variant').val(null).trigger('change');
        });
        
        window.addEventListener('reset-selected-variant-to-duplicate', event => {
            $('#selected_variant').val(null).trigger('change');
        });
    </script>
@endpush