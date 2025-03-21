<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Create Advance Payment(s)
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Start Month</label>
            <div wire:ignore>
                <select wire:model.lazy="startMonth" id="start-month-select" class="form-control">
                    <option value=""></option>
                    @foreach ($availableMonths as $month)
                    <option value="{{ $month['value'] }}">{{ $month['label'] }}</option>
                    @endforeach
                </select>
            </div>
            @error('startMonth')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">End Month</label>
            <div wire:ignore>
                <select wire:model.lazy="endMonth" id="end-month-select" class="form-control">
                    <option value=""></option>
                    @foreach ($availableMonths as $month)
                    <option value="{{ $month['value'] }}">{{ $month['label'] }}</option>
                    @endforeach
                </select>
            </div>
            @error('endMonth')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Proof of Payment:
            </label>

            <input wire:model.lazy="proofOfPayment" type="text" placeholder="Enter proof of payment (Photo URL)"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('proofOfPayment')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex rounded-md ml-3 w-auto">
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
        renderStartMonthSelect();
        renderEndMonthSelect();
    });

    function renderStartMonthSelect() {
        $('#start-month-select').select2({
            placeholder: 'Select start month',
            width: "100%",
        });

        $('#start-month-select').on('change', function(e) {
            @this.set('startMonth', e.target.value);
        });
    }

    function renderEndMonthSelect() {
        $('#end-month-select').select2({
            placeholder: 'Select end month',
            width: "100%",
        });

        $('#end-month-select').on('change', function(e) {
            @this.set('endMonth', e.target.value);
        });
    }
</script>
