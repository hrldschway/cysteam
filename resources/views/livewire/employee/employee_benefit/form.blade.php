<div>
    <form wire:submit.prevent="store" class="benefit-form">
        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    @if ($isCreateBenefitModal)
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                Employee Benefit Type
                            </label>
        
                            <div wire:ignore class="d-flex">
                                <select wire:model="employeeBenefit.employee_benefit_type_id" id="employee-benefit-type"
                                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                </select>
                                <a href="{{ route('employeeBenefitTypes.index') }}" class="btn-sm btn-light ml-2" target="_blank">
                                    <i class="icon-xl la la-plus"></i>
                                </a>
                            </div>
            
                            @error('employeeBenefit.employee_benefit_type_id') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @elseif ($isEditBenefitModal)
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                Employee Benefit Type
                            </label>
        
                            <input type="text" value="{{ $employeeBenefit->employeeBenefitType->name }}"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md" readonly>
                        </div>
                    @endif
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Employee Share Amount</label>
    
                        <input wire:model.lazy="employeeBenefit.employee_share_amount" type="text" placeholder="Enter Employee Share Amount"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                        @error('employeeBenefit.employee_share_amount') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Employer Share Amount</label>
                        
                        <input wire:model.lazy="employeeBenefit.employer_share_amount" type="text" placeholder="Enter Employer Share Amount"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                        @error('employeeBenefit.employer_share_amount') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
    
                    <div class="mb-4">
                        <label for="is_based_on_salary" class="block text-gray-700 text-sm font-bold mb-2">Based on Salary</label>
    
                            <label class="checkbox">
                                <input wire:model="employeeBenefit.is_based_on_salary" type="checkbox"
                                    id="is_based_on_salary" name="is_based_on_salary" value="1">
                                <span class="mr-2"></span> Check if Yes
                            </label>
    
                            @error('employeeBenefit.is_based_on_salary') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
                </div>
    
                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeModal()" type="button" id="close_modal"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>
    
                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button type="submit" id="submit_form"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>
                    </span>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        $(document).on('change','#employee-benefit-type',function (e) {
            @this.set('employeeBenefit.employee_benefit_type_id', e.target.value);
        });

        $(document).ready(function() {
            window.addEventListener('load-types', event => {
                $('#employee-benefit-type').select2({
                    placeholder: 'Select Employee Benefit Type.',
                    width: "100%",
                    allowClear: true,
                    ajax: {
                        url: "{{ route('employeeBenefits.employeeBenefitTypes') }}",
                        data: function (params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1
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
            });

            window.addEventListener('clear-select', event => {
                $('#employee-benefit-type').val(null).trigger('change');
            });
        });
    </script>
@endpush