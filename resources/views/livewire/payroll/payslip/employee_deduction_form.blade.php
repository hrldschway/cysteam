<div>
    <form wire:submit.prevent="storeDeduction">
        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Type
                        </label>

                        <div wire:ignore class="flex items-center">
                            <select id="payslip_deduction_type" style="width: 90%"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                                <option value=""></option>
                                @foreach ($payslipDeductionTypes as $payslipDeductionType)
                                    <option value="{{ $payslipDeductionType->id }}">{{ $payslipDeductionType->name }}</option>
                                @endforeach
                            </select>
                            <a href="{{ route('payslipDeductionTypes.index') }}" target="_blank" class="btn-sm btn-light ml-2">
                                <i class="icon-xl la la-plus"></i>
                            </a>
                        </div>

                        @error('payslipDeductionTypeId') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div wire:ignore class="mb-4" id="name_input">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>

                        <input wire:model.lazy="employeeDeduction.name" type="text" autocomplete="off" placeholder="Enter name"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('employeeDeduction.name') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Amount</label>

                        <input wire:model.lazy="employeeDeduction.amount" type="text" autocomplete="off" placeholder="Enter amount"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('employeeDeduction.amount') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
                </div>
                
                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeDeductionModal()" type="button" id="close_modal"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>
    
                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button type="submit" class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>
                    </span>
                </div>
            </div>
        </div>
    </form>
</div>


<script>
    $(document).ready(function() {
        $('#payslip_deduction_type').on('change', function(e) {
            @this.set('payslipDeductionTypeId', e.target.value);
            nameInputToggle(e.target.value);
        });
    });

    window.addEventListener('load-payslip-deduction-types', event => {
        renderPayslipDeductionTypeSelect();
    });

    window.addEventListener('reset-selected-payslip-deduction-type', event => {
        renderPayslipDeductionTypeSelect();
        $('#payslip_deduction_type').val(@this.payslipDeductionTypeId).trigger('change');
        nameInputToggle(@this.payslipDeductionTypeId);
    });

    function renderPayslipDeductionTypeSelect() {
        $('#payslip_deduction_type').select2({
            placeholder: 'Select Deduction Type.',
            width: "100%",
            allowClear: true,
        });
    };

    function nameInputToggle (value) {
        if (value) {
            $('#name_input').hide();
        } else {
            $('#name_input').show();
        }
    }
</script>