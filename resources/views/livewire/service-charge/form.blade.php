<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($serviceCharge->id)
                    Update
                @else
                    Create
                @endif 
                Service Charge
            </h3>
        </div>
    </div>
        
    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Name:
            </label>

            <input wire:model.lazy="serviceCharge.name" type="text" placeholder="Enter name"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('serviceCharge.name')
                <span class="text-danger" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Rate:
            </label>

            <div class="input-group">
                <input wire:model.lazy="serviceCharge.rate" type="text" class="form-control text-right"
                    placeholder="Enter Rate." aria-label="Enter Rate.">
                <div class="input-group-append">
                    <span class="input-group-text" id="basic-addon2">
                        %
                    </span>
                </div>
            </div>

            @error('serviceCharge.rate')
                <span class="text-danger" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mb-8">
            <div class="d-flex align-items-center">
                <label class="block text-gray-700 text-sm font-bold mb-0">
                    Default:
                </label>
                <label class="ml-2 checkbox checkbox-square checkbox-primary">
                    <input wire:model="serviceCharge.is_default" type="checkbox" />
                    <span class="mr-1"></span>
                </label>
            </div>
            @error('serviceCharge.is_default')
                <span class="text-danger" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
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


