<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($size->id)
                    Update
                @else
                    Create
                @endif 
                Size
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Name:
            </label>

            <input wire:model.lazy="size.name" type="text" placeholder="Enter name"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('size.name')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Unit Of Measurement</label>
            <div wire:ignore>
                <select wire:model.lazy="size.unit_of_measurement" id="uom-select" class="form-control">
                    <option value=""></option>
                    @foreach ($unitOfMeasurements as $unitOfMeasurement)
                        <option value="{{ $unitOfMeasurement }}">
                            {{ str_replace('_', ' ', App\Enums\UnitOfMeasurement::getKey($unitOfMeasurement)) }} -
                                ({{ ucwords($unitOfMeasurement) }})
                        </option>
                    @endforeach
                </select>
            </div>
            @error('size.unit_of_measurement')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Quantity:
            </label>

            <input wire:model.lazy="size.quantity" type="number" placeholder="Enter quantity"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('size.quantity')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="col-md-12 d-flex px-0">
            <div class="col-md-6 pl-0 pr-2">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Width:
                    </label>
        
                    <input wire:model.lazy="size.width" type="number" placeholder="Enter width"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('size.width')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            </div>
            <div class="col-md-6 pr-0 pl-2">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Height:
                    </label>
        
                    <input wire:model.lazy="size.height" type="number" placeholder="Enter height"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('size.height')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="col-md-12 d-flex px-0">
            <div class="col-md-6 pl-0 pr-2">
                <div class="mb-8">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Length:
                    </label>
        
                    <input wire:model.lazy="size.length" type="number" placeholder="Enter length"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('size.length')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            </div>
            <div class="col-md-6 pr-0 pl-2">
                <div class="mb-8">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Weight:
                    </label>
        
                    <input wire:model.lazy="size.weight" type="number" placeholder="Enter weight"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('size.weight')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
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
                <button wire:click.prevent="save" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </div>
                    <span wire:loading.remove wire:target="save">Save</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderUnitOfMeasurementsSelect();

        function renderUnitOfMeasurementsSelect() {
            $('#uom-select').select2({
                placeholder: 'Select unit of measurement.',
                width: "100%",
            });

            let selected = $("<option selected='selected'></option>")
                .val(@this.size.unit_of_measurement)
                .text("{{ Str::upper($size->unit_of_measurement) }}");
            $("#uom-select").append(selected).trigger('change');

            $('#uom-select').on('change', function(e) {
                @this.set('size.unit_of_measurement', e.target.value);
            });
        }
    });
</script>
