<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Attach Item by Category
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Modifier</label>
            <div wire:ignore>
                <select wire:model.lazy="modifierId" id="modifier-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('modifierId')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-8">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Category</label>
            <div wire:ignore>
                <select wire:model.lazy="categoryId" id="category-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('categoryId')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="attach" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="attach">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="attach" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="attach">Attaching...</span>
                    </div>
                    <span wire:loading.remove wire:target="attach">Attach</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderModifiersSelect();
        renderCategoriesSelect();
        
        function renderModifiersSelect() {
            $('#modifier-select').select2({
                placeholder: 'Select a modifier.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('modifiers.getModifiers') }}",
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

            $('#modifier-select').on('change', function(e) {
                @this.set('modifierId', e.target.value);
            });
        }

        function renderCategoriesSelect() {
            $('#category-select').select2({
                placeholder: 'Select a category.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('modifiers.getCategories') }}",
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

            $('#category-select').on('change', function(e) {
                @this.set('categoryId', e.target.value);
            });
        }
    });
</script>
