<div>
    <div class="flex justify-center text-center py-5 overflow-y-auto">
        <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-2">

                <div class="mb-3">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Account Title
                    </label>
                    <div wire:ignore class="flex items-center">
                        <select wire:model.lazy="account_title_id" id="account_title"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                            style="width: 90%">
                        </select>
                        <a href="{{ route('accountTitles.index') }}" target="_blank" class="btn-sm btn-light ml-2">
                            <i class="icon-xl la la-plus"></i>
                        </a>
                    </div>
                    @error('account_title_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-1">Particulars</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter particulars" wire:model.lazy="particulars"/>
                    @error('particulars') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-1">Description</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter description (OPTIONAL)" wire:model.lazy="description"/>
                    @error('description') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-1">Quantity</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter quantity" wire:model.debounce.200ms="quantity"/>
                    @error('quantity') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-1">Unit Price</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter unit price" wire:model.debounce.200ms="unit_price"/>
                    @error('unit_price') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <div class="d-flex align-items-center">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-0 mr-5">Amount</label>
                        <span class="text-dark-75">@money($amount ?? 0, 'PHP')</span>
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
                        <button wire:click.prevent="store()" type="button" id="save"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>
                    </span>
                </div>

            </div>
        </div>
    </div>
</div>



@push('scripts')
    <script>     
        $(document).on('change','#account_title',function (e){
            @this.set('account_title_id', e.target.value);
        });
        $(document).ready(function() {
            window.addEventListener('load-account-titles', event => {
                console.log('open');
                renderAccountTitleSelect();

                function renderAccountTitleSelect()
                {
                    $('#account_title').select2({
                        placeholder: 'Select Account Title.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('expenses.accountTitles') }}",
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
        window.addEventListener('reset-selected-account-title', event => {
            $('#account_title').val(null).trigger('change');
        })
    </script>
@endpush