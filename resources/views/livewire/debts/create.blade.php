<div class="flex justify-center text-center py-5 overflow-y-auto">
    <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white mb-5">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Customer
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="customer_id" id="customer1"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        style="width: 90%">
                    </select>
                    <a href="{{ route('customers.index') }}" target="_blank" class="btn-sm btn-light ml-2">
                        <i class="icon-xl la la-plus"></i>
                    </a>
                </div>
                @error('customer_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">SOA/DR Number</label>
                <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter SOA/DR Number" wire:model.lazy="receipt_number">
                @error('receipt_number') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Amount Due</label>
                <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Amount Due (OPTIONAL)" wire:model.lazy="amount_due">
                    <i class="text-muted text-sm">Amount due value will be overwritten if you create a debt item.</i>
                @error('amount_due') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Due Date</label>
                <input type="date"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Select Date" wire:model.lazy="due_date_at">
                @error('due_date_at') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Remarks</label>
                <textarea class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Remarks" wire:model.lazy="remarks"></textarea>
                @error('remarks') <span class="text-red-500">{{ $message }}</span>@enderror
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
                <button wire:click.prevent="store" wire:loading.remove wire:target="store" type="button"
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
            $('#customer1').on('change', function(e) {
                @this.set('customer_id', e.target.value);
            });
        });

        $(document).ready(function() {
            window.addEventListener('load-customers', event => {
                renderCustomerSelect();

                function renderCustomerSelect()
                {
                    $('#customer1').select2({
                        placeholder: 'Select Customer.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('bookings.customers') }}",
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
        });

        Livewire.on('reset-selected-customer', event => {
            $('#customer1').val(null).trigger('change');
        });
    </script>
@endpush