<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($projectedInventoryWithdrawal->id)
                    Update
                @else
                    Create
                @endif 
                Projected Inventory Withdrawal
            </h3>
        </div>
    </div>

    <div class="card-body">
		<div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Description:
            </label>

            <input wire:model.lazy="projectedInventoryWithdrawal.description" type="text" placeholder="Enter description"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('projectedInventoryWithdrawal.description')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

		<div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Value:
            </label>

            <input wire:model.lazy="projectedInventoryWithdrawal.value" type="number" placeholder="Enter value"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('projectedInventoryWithdrawal.value')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

		<div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Date</label>

            <div wire:ignore class="input-group date">
                <input wire:model="projectedInventoryWithdrawal.date" id="cashflow-datepicker" type="text" class="form-control datepicker field" name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('projectedInventoryWithdrawal.date')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

		<div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Claimed Date</label>

            <div wire:ignore class="input-group date">
                <input wire:model="projectedInventoryWithdrawal.claimed_date" id="cashflow-datepicker" type="text" class="form-control datepicker field" name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('projectedInventoryWithdrawal.claimed_date')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="d-flex mb-4">
            <label class="checkbox checkbox-square">
                <input wire:model="projectedInventoryWithdrawal.is_confirmed" type="checkbox" name="Checkboxes13_1">
                <span class="mr-2"></span>Check if it is confirmed</label>
        </div>

        <div class="d-flex mb-4">
            <label class="checkbox checkbox-square">
                <input wire:model="projectedInventoryWithdrawal.is_claimed" type="checkbox" name="Checkboxes13_1">
                <span class="mr-2"></span>Check if it is claimed</label>
        </div>
		

        <div class="bg-white-50 flex justify-end mt-8">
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
        renderCashflowDatepicker();

        function renderCashflowDatepicker() {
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
                    width: "150px"
                });
            });

            $('#cashflow-datepicker').on('change', function(e) {
                @this.set('projectedInventoryWithdrawal.date', e.target.value);
            });

            $('#cashflow-datepicker').on('change', function(e) {
                @this.set('projectedInventoryWithdrawal.claimed_date', e.target.value);
            });
        }
    });
</script>