<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ $trucking->id ? 'Update' : 'Create' }} Trucking
            </h3>
        </div>
    </div>

    <div class="card-body">

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Name
            </label>

            <input wire:model.lazy="trucking.name" type="text" placeholder="Enter name"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('trucking.name')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Details
            </label>

            <input wire:model.lazy="trucking.details" type="text" placeholder="Enter details (OPTIONAL)"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('trucking.details')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Start At</label>

            <div wire:ignore class="input-group date">
                <input wire:model="trucking.start_at" id="trucking-start-at" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('trucking.start_at')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-8">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">End At</label>

            <div wire:ignore class="input-group date">
                <input wire:model="trucking.end_at" id="trucking-end-at" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('trucking.end_at')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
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
        renderStartAtDatepicker();
        renderEndAtDatepicker();

        function renderStartAtDatepicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "top left",
                    templates: arrows,
                    width: "150px",
                    autoclose: true
                });
            });

            $('#trucking-start-at').on('change', function(e) {
                @this.set('trucking.start_at', e.target.value);
            });
        }

        function renderEndAtDatepicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "top left",
                    templates: arrows,
                    width: "150px",
                    autoclose: true
                });
            });

            $('#trucking-end-at').on('change', function(e) {
                @this.set('trucking.end_at', e.target.value);
            });
        }
    });
</script>