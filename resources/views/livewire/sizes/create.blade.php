<div class="flex justify-center text-center py-5 overflow-y-auto">
    <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white mb-5">
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Name" wire:model="name">
                @error('name') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Unit of Measurement
                </label>

                <div wire:ignore>
                    <select wire:model="unit_of_measurement" id="unit_of_measurement"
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

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Quantity</label>
                <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Quantity" wire:model="quantity">
                @error('quantity') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="d-flex justify-content-between">
                <div class="mb-4" style="width: 48%">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-2">Width</label>
                    <input wire:model="width" type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter width">
                    @error('width') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>
                <div class="mb-4" style="width: 48%">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-2">Height</label>
                    <input wire:model="height" type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter height">
                    @error('height') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <div class="mb-4" style="width: 48%">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-2">Length</label>
                    <input wire:model="length" type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter length">
                    @error('length') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>
                <div class="mb-4" style="width: 48%">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-2">Weight</label>
                    <input wire:model="weight" type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter weight">
                    @error('weight') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>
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
            renderUnitOfMeasurement();

            function renderUnitOfMeasurement() {
                $('#unit_of_measurement').select2({
                    placeholder: 'Select Unit of Measurement.',
                    width: '100%',
                    allowClear: true,
                    dropdownAutoWidth: false,
                });
            }

            $('#unit_of_measurement').on('change', function(e) {
                @this.set('unit_of_measurement', e.target.value);
            });
        });
    </script>
@endpush