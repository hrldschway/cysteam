<div>
    <form wire:submit.prevent="addBenefitToPayslipDeduction">
        @csrf

        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Benefit
                        </label>
    
                        <div wire:ignore>
                            <select class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                                id="employee_benefit">

                                <option value=""></option>
                                @foreach ($employeeBenefits as $employeeBenefit)
                                    <option value="{{ $employeeBenefit->id }}">
                                        {{ $employeeBenefit->employeeBenefitType->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
        
                        @error('employeeBenefitId') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeAddBenefitModal()" type="button" id="close_modal"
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
        renderBenefit();
        
        $('#employee_benefit').on('change', function (e) {
            @this.set('employeeBenefitId', e.target.value);
        });
    });

    function renderBenefit() {
        $('#employee_benefit').select2({
            placeholder: 'Select benefit.',
            width: '100%',
            dropdownAutoWidth: false,
        });
    };
</script>