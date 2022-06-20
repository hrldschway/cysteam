<div>
    <form wire:submit.prevent="store">
        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Ingredient
                        </label>
    
<<<<<<< HEAD
                        <div wire:ignore>
                            <select wire:model.lazy="ingredient_id" id="ingredient"
=======
                        <div wire:ignore class="d-flex">
                            <select wire:model="ingredient_id" id="ingredient"
>>>>>>> develop
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                            <a href="{{ route('items.create') }}" class="btn-sm btn-light ml-2" target="_blank">
                                <i class="icon-xl la la-plus"></i>
                            </a>
                        </div>
        
                        @error('ingredient_id') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Quantity</label>

                        <input wire:model.lazy="quantity" type="text" autocomplete="off" placeholder="Enter Quantity"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('quantity') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Cost</label>

                        <input wire:model.lazy="cost" type="text" autocomplete="off" placeholder="Enter Cost"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('cost') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Unit of Measurement
                        </label>
    
                        <div wire:ignore>
                            <select wire:model.lazy="unit_of_measurement" id="unit_of_measurement"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                                <option value=""></option>
                                @foreach ($unitOfMeasurements as $unitOfMeasurement)
                                    <option value="{{ $unitOfMeasurement }}">
                                        {{ str_replace('_', ' ', App\Enums\UnitOfMeasurement::getKey($unitOfMeasurement)) }} -
                                        ({{ ucwords($unitOfMeasurement) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
        
                        @error('unit_of_measurement') <span class="text-red-500">{{ $message }}</span> @enderror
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
                        <button type="submit" id="ingredient"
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
            renderUnitOfMeasurement();

            function renderUnitOfMeasurement() {
                $('#unit_of_measurement').select2({
                    placeholder: 'Select Unit of Measurement.',
                    width: '100%',
                    allowClear: true,
                    dropdownAutoWidth: false,
                });
            }

            $('#ingredient').on('change', function(e) {
                @this.set('ingredient_id', e.target.value);
            });

            $('#unit_of_measurement').on('change', function(e) {
                @this.set('unit_of_measurement', e.target.value);
            });
            
            window.addEventListener('load-ingredients', event => {
                $('#ingredient').select2({
                    placeholder: 'Select ingredient.',
                    width: "100%",
                    allowClear: true,
                    ajax: {
                        url: "{{ route('itemIngredients.getIngredients') }}",
                        data: function (params) {
                            var query = {
                                item: @this.itemId,
                                itemVariant: @this.itemVariantId,
                                search: params.term,
                                page: params.page || 1
                            }

                            return query;
                        },
                        processResults: function (data) {
                            console.log('ingredients');
                            console.log(data.results);
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    },
                });
            });
            
            window.addEventListener('reset-select', event => {
                $('#ingredient').val(null).trigger('change');
                $('#unit_of_measurement').val(null).trigger('change');
            })
        });
    </script>
@endpush