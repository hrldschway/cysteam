<div class="flex justify-center text-center py-5 overflow-y-auto">
    <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white mb-5">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Customer
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="customer_id" id="customer"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        style="width: 90%">
                    </select>
                    <a href="{{ route('customers.create') }}" target="_blank" class="btn-sm btn-light ml-2">
                        <i class="icon-xl la la-plus"></i>
                    </a>
                </div>
                @error('customer_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Deduction Type
                </label>

                <div wire:ignore>
                    <select wire:model.lazy="deduction_type" id="deduction_type"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        <option value=""></option>
                        @foreach ($deductionTypes as $deductionType)
                            <option value="{{ $deductionType }}">
                                {{ str_replace('_', ' ', App\Enums\DeductionType::getKey($deductionType)) }} -
                                ({{ ucwords($deductionType) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                @error('deduction_type') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Amount</label>
                <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Amount" wire:model.lazy="amount">
                @error('amount') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Description" wire:model.lazy="description"></textarea>
                @error('description') <span class="text-red-500">{{ $message }}</span>@enderror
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
                <button wire:click.prevent="store()" type="button"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Save
                </button>
            </span>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            rederDeductionType();

            function rederDeductionType() {
                $('#deduction_type').select2({
                    placeholder: 'Select Deduction Type.',
                    width: '100%',
                    allowClear: true,
                    dropdownAutoWidth: false,
                });
            }

            $('#deduction_type').on('change', function(e) {
                @this.set('deduction_type', e.target.value);
            });
        });

        $(document).on('change','#customer',function (e){
            @this.set('customer_id', e.target.value);
        });
        $(document).ready(function() {
            window.addEventListener('load-customers', event => {
                console.log('open');
                renderCustomerSelect();

                function renderCustomerSelect()
                {
                    $('#customer').select2({
                        placeholder: 'Select Customer.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('deductions.customers') }}",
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
            $('#close_modal').click(function () {
                $('#customer').val(null).trigger('change');
                console.log('close');
            });

            $('#save_schedule').click(function () {
                $('#customer').val(null).trigger('change');
                console.log('save');
            })
        });

        window.addEventListener('reset-selected-customer', event => {
            $('#customer').val(null).trigger('change');
        })

        window.addEventListener('reset-selected-deduction-type', event => {
            $('#deduction_type').val(null).trigger('change');
        })
    </script>
@endpush