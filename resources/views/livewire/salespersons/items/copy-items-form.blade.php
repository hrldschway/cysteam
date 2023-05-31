<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Copy Salesperson Items
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="bg-white mb-5">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Copy Salesperson Items From
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="otherSalespersonId" id="salesperson-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white mb-8">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Customer Category
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="otherCustomerCategoryId" id="category-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="copy" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="copy">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="copy" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="copy">Copying...</span>
                    </div>
                    <span wire:loading.remove wire:target="copy">Copy</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderSalespersonsSelect();
        renderCategorySelect();

        function renderSalespersonsSelect()
        {
            $('#salesperson-select').select2({
                placeholder: 'Select salesperson.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('salespersons.otherSalespersons', $salespersonId) }}",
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

            $('#salesperson-select').on('change', function(e) {
                @this.set('otherSalespersonId', e.target.value);
            });
        }

        function renderCategorySelect()
        {
            $('#category-select').select2({
                placeholder: 'Select customer category (OPTIONAL).',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('salespersons.customerCategories') }}",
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

            $('#category-select').on('change', function(e) {
                @this.set('otherCustomerCategoryId', e.target.value);
            });
        }
    });
</script>
