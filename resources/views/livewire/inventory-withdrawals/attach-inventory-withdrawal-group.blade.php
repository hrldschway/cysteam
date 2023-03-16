<div class="flex justify-center text-center py-5 overflow-y-auto">
    <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white mb-5">

            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Inventory Withdrawal Group
                </label>
                <div wire:ignore class="flex items-center">
                    <select id="collectionGroup1"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        style="width: 100%">
                    </select>
                </div>
                @error('inventoryWithdrawalGroupId') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
            
        </div>
        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="closeCreateModal()" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="store" wire:loading.remove wire:target="store" type="button" id="close_modal"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Save
                </button>

                <div wire:loading wire:target="store">
                    <button class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5" style="cursor: not-allowed" disabled>
                        <i class="las la-spinner text-white"></i>
                    </button>
                </div>
            </span>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#collectionGroup1').on('change', function(e) {
                @this.set('inventoryWithdrawalGroupId', e.target.value);
            });
        });

        $(document).ready(function() {
            window.addEventListener('load-collection-groups', event => {
                renderInventoryWithdrawalGroupSelect();

                function renderInventoryWithdrawalGroupSelect()
                {
                    $('#collectionGroup1').select2({
                        placeholder: 'Select inventory withdrawal group.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('inventoryWithdrawals.renderInventoryWithdrawalGroups') }}",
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
            window.addEventListener('reset-collection-group-select', event => {
                $('#collectionGroup1').val(null).trigger('change');
            });
        });
    </script>
@endpush