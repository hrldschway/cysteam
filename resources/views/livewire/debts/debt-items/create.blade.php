<div class="flex justify-center text-center py-5 overflow-y-auto">
    <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white mb-5">

            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Item
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="item_id" id="item1"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        style="width: 90%">
                    </select>
                    <a href="{{ route('items.create') }}" target="_blank" class="btn-sm btn-light ml-2">
                        <i class="icon-xl la la-plus"></i>
                    </a>
                </div>
                @error('item_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Quantity</label>
                <input wire:model.lazy="quantity" type="number"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter quantity">
                @error('quantity') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Price</label>
                <input wire:model.lazy="price" type="number"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter price">
                    {{-- @if ($item_id)
                        <i class="text-muted text-sm">Suggested price is {{ $price }}</i>
                    @endif --}}
                @error('price') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            {{-- <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Total</label>
                <input wire:model.lazy="total" type="number" readonly
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter total">
                @error('total') <span class="text-red-500">{{ $message }}</span>@enderror
            </div> --}}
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
            $('#item1').on('change', function(e) {
                @this.set('item_id', e.target.value);
                console.log(e.target);
            });
        });

        $(document).ready(function() {
            window.addEventListener('load-items', event => {
                renderItemSelect();

                function renderItemSelect()
                {
                    $('#item1').select2({
                        placeholder: 'Select Item.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('debts.items') }}",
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
                $('#item1').val(null).trigger('change');
                console.log('close');
            });
        });

        Livewire.on('reset-selected-item', event => {
            $('#item1').val(null).trigger('change');
        });
    </script>
@endpush