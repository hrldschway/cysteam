<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ $pettyCash->id ? 'Update' : 'Create' }} 
                Petty Cash
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Employee
            </label>

            <div wire:ignore class="d-flex">
                <select wire:model.lazy="pettyCash.employee_id" id="employee-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
                <a wire:click="$emit('openModal', 'employee.form')" class="btn-sm btn-light ml-2 cursor-pointer">
                    <i class="icon-xl la la-plus"></i>
                </a>
            </div>

            @error('pettyCash.employee_id') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Amount</label>

            <input wire:model.lazy="pettyCash.amount" type="text" placeholder="Enter amount"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('pettyCash.amount') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Purpose</label>
            <input wire:model.lazy="pettyCash.purpose" type="text" placeholder="Enter purpose"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                <small class="form-text text-muted d-block font-italic">Input the purpose of petty cash.</small>
            @error('pettyCash.purpose') <span class="text-red-500">{{ $message }}</span>@enderror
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
        renderEmployeesSelect();

        function renderEmployeesSelect() {
            $('#employee-select').select2({
                placeholder: 'Select a employee.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('employeeBenefits.employees') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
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

            $('#employee-select').on('change', function(e) {
                @this.set('pettyCash.employee_id', e.target.value);
            });

            if(@this.pettyCash.employee_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.pettyCash.employee_id)
                    .text(@this.employeeName);
                $("#employee-select").append($newOption).trigger('change');
            }
        }
    });
</script>
