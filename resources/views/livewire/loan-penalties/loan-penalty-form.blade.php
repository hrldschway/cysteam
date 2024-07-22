<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($loanPenalty->id)
                    Update
                @else
                    Add
                @endif 
                Loan Penalty
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Charge Type</label>
            <div wire:ignore>
                <select wire:model.lazy="loanPenalty.charge_type" id="charge-type" class="form-control searchable-select">
                    @foreach ($chargeTypes as $chargeType)
                        <option value=""></option>
                        <option value="{{ $chargeType }}">
                            {{ ucwords($chargeType) }}
                        </option>
                    @endforeach
                </select>
            </div>
            @error('loanPenalty.charge_type')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Description:
            </label>

            <input wire:model.lazy="loanPenalty.description" type="text" placeholder="Enter description"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('loanPenalty.description')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Amount:
            </label>

            <input wire:model.lazy="loanPenalty.amount" type="text" placeholder="Enter amount"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            <div class="d-flex flex-col">
                <i class="text-dark-50 text-xs mt-1">12% VAT will be automatically added to the amount if applicable.</i>
    
                @error('loanPenalty.amount')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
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
        renderCollateralTypeSelect();
    });

    function renderCollateralTypeSelect() {
        $('#charge-type').select2({
            placeholder: 'Select a charge type.',
            width: "100%",
            // disabled: @this.loanPenalty.id ? true : false,
        });

        let selected = $("<option selected='selected'></option>")
            .val(@this.loanPenalty.charge_type)
            .text("{{ Str::upper($loanPenalty->charge_type) }}");
        $("#charge-type").append(selected).trigger('change');

        $('#charge-type').on('change', function(e) {
            @this.set('loanPenalty.charge_type', e.target.value);
        });
    }
</script>
