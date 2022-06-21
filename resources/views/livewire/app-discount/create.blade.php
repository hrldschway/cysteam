<div>
    <form wire:submit.prevent="store">
        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>

                        <input wire:model.lazy="name" type="text" autocomplete="off" placeholder="Enter name"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('name') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Discount</label>

                        <input wire:model.lazy="discount" type="text" autocomplete="off" placeholder="Enter Discount"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('discount') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="is_percentage"
                            class="block text-gray-700 text-sm font-bold mb-2">Percentage</label>
    
                            <label class="checkbox">
                                <input type="hidden" id="is_percentage" name="is_percentage" value="0" 
                                wire:model="is_percentage">
                                <input type="checkbox" id="is_percentage" name="is_percentage" value="1"
                                wire:model="is_percentage">
                                <span class="mr-2"></span> Check if Yes
                            </label>
                            @error('is_percentage') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Discount Type
                        </label>
    
                        <div wire:ignore>
                            <select wire:model.lazy="type" id="type"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                                <option value=""></option>
                                @foreach ($types as $type)
                                    <option value="{{ $type }}">
                                        {{ str_replace('_', ' ', App\Enums\DiscountType::getKey($type)) }} -
                                        ({{ ucwords($type) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
        
                        @error('type') <span class="text-red-500">{{ $message }}</span> @enderror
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
                        <button type="submit" id="app_discount"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>
                    </span>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderType();

            function renderType() {
                $('#type').select2({
                    placeholder: 'Select Discount Type.',
                    width: '100%',
                    allowClear: true,
                    dropdownAutoWidth: false,
                });
            }

            $('#type').on('change', function(e) {
                @this.set('type', e.target.value);
            });
        });
        window.addEventListener('reset-selected-discount-type', event => {
            $('#type').val(null).trigger('change');
        })
    </script>
@endpush