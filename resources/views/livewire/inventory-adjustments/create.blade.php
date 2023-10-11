<div>
    <div class="flex justify-center text-center py-5 overflow-y-auto">
        <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-5">
                <div class="mb-3">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Date</label>
                    <input wire:model.lazy="date" type="date"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    @error('date') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Item
                    </label>

                    <div wire:ignore class="d-flex">
                        <select wire:model.lazy="item_id" id="item"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                        <a wire:click="$emit('openModal', 'item.forms.create')" class="btn-sm btn-light ml-2 cursor-pointer">
                            <i class="icon-xl la la-plus"></i>
                        </a>
                    </div>
    
                    @error('item_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Adjustment Type
                    </label>

                    <div wire:ignore>
                        <select wire:model.lazy="adjustment_type" id="adjustment_type1"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                            <option value=""></option>
                            @foreach ($adjustmentTypes1 as $adjustmentType)
                                <option value="{{ $adjustmentType }}">
                                    {{ str_replace('_', ' ', App\Enums\AdjustmentType::getKey($adjustmentType)) }} -
                                    ({{ ucwords($adjustmentType) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
    
                    @error('adjustment_type') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Transaction Type
                    </label>

                    <div wire:ignore>
                        <select wire:model.lazy="transaction_type" id="transaction_type"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                            <option value=""></option>
                            @foreach ($transactionTypes as $transactionType)
                                <option value="{{ $transactionType }}">
                                    {{ str_replace('_', ' ', App\Enums\TransactionType::getKey($transactionType)) }} -
                                    ({{ ucwords($transactionType) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
    
                    @error('transaction_type') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
    
                <div class="mb-3">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-2">Quantity</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter Quantity" wire:model.lazy="quantity">
                    @error('quantity') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-2">Reason</label>
                    <textarea type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter Reason" wire:model.lazy="reason"></textarea>
                    @error('reason') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label for="is_subtracted"
                        class="block text-gray-700 text-sm font-bold mb-2">Deducted</label>

                        <label class="checkbox">
                            <input type="hidden" id="is_subtracted" name="is_subtracted" value="0" 
                            wire:model.lazy="is_subtracted">
                            <input type="checkbox" id="is_subtracted" name="is_subtracted" value="1"
                            wire:model.lazy="is_subtracted">
                            <span class="mr-2"></span> Check if Yes
                        </label>
                        @error('is_subtracted') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>
            </div>

            <div wire:ignore class="bg-white-50 flex justify-end">
                <span class="flex w-full rounded-md mt-0 w-auto">
                    <button wire:click="closeCreateModal()" type="button" id="close_modal"
                        class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Close
                    </button>
                </span>

                <span class="flex w-full rounded-md ml-3 w-auto">
                    <button wire:click.prevent="store()" type="button" id="save_modifier_item"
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
        $(document).ready(function() {
            renderAdjustmentType();
            renderTransactionType();

            function renderAdjustmentType() {
                $('#adjustment_type1').select2({
                    placeholder: 'Select Adjustment Type.',
                    width: '100%',
                    allowClear: true,
                    dropdownAutoWidth: false,
                });
            }

            function renderTransactionType() {
                $('#transaction_type').select2({
                    placeholder: 'Select Transaction Type.',
                    width: '100%',
                    allowClear: true,
                    dropdownAutoWidth: false,
                });
            }

            $('#adjustment_type1').on('change', function(e) {
                @this.set('adjustment_type', e.target.value);
            });

            $('#transaction_type').on('change', function(e) {
                @this.set('transaction_type', e.target.value);
            });
        });

        $(document).on('change','#item',function (e){
            @this.set('item_id', e.target.value);
        });
        
        $(document).ready(function() {
            window.addEventListener('load-items', event => {
                renderItemSelect();

                function renderItemSelect()
                {
                    $('#item').select2({
                        placeholder: 'Select item.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('modifiers.items') }}",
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
        });

        window.addEventListener('reset-selected-item', event => {
            $('#item').val(null).trigger('change');
        });

        window.addEventListener('reset-selected-adjustment_type', event => {
            $('#adjustment_type1').val(null).trigger('change');
        });
        
        window.addEventListener('reset-selected-transaction_type', event => {
            $('#transaction_type').val(null).trigger('change');
        });
    </script>
@endpush