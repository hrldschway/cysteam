<div>
    <form wire:submit.prevent="storeAdjustment">
        @csrf

        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Payslip
                        </label>
    
                        <div wire:ignore>
                            <select class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                                id="reference_payslip">

                                <option value=""></option>
                                @foreach ($referencePayslips as $referencePayslip)
                                    <option value="{{ $referencePayslip->id }}">
                                        {{ $referencePayslip->payroll->name }} (Amount: @money($referencePayslip->amount ?? 0, 'PHP'))
                                    </option>
                                @endforeach
                            </select>
                        </div>
        
                        @error('payslipAdjustment.reference_payslip_id') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Adjustment Type
                        </label>
    
                        <div wire:ignore>
                            <select class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                                id="adjustment_type">

                                @foreach ($payslipAdjustmentTypes as $payslipAdjustmentType)
                                    <option value="{{ $payslipAdjustmentType }}">
                                        {{ $payslipAdjustmentType }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
        
                        @error('payslipAdjustment.payslip_adjustment_type') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Amount</label>

                        <input wire:model.lazy="payslipAdjustment.amount" type="text" autocomplete="off" placeholder="Enter amount"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('payslipAdjustment.amount') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Remarks</label>

                        <input wire:model.lazy="payslipAdjustment.remarks" type="text" autocomplete="off" placeholder="Enter remarks"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('payslipAdjustment.remarks') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
                </div>
                
                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closePayslipAdjustmentModal()" type="button" id="close_modal"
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

@push('scripts')
    <script>
        $(document).ready(function() {
            renderReferencePayslip();
            renderAdjustmentType();
            
            $('#adjustment_type').on('change', function (e) {
                @this.set('payslipAdjustment.payslip_adjustment_type', e.target.value);
            });

            $('#reference_payslip').on('change', function (e) {
                @this.set('payslipAdjustment.reference_payslip_id', e.target.value);
            });
        });

        function renderReferencePayslip() {
            $('#reference_payslip').select2({
                placeholder: 'Select payslip. (Optional)',
                width: '100%',
                dropdownAutoWidth: false,
            });
        };

        function renderAdjustmentType() {
            $('#adjustment_type').select2({
                placeholder: 'Select adjustment type.',
                width: '100%',
                dropdownAutoWidth: false,
            });
        };

        Livewire.on('reset-selected-adjustment-type', event => {
            $('#adjustment_type').val(@this.payslipAdjustment.payslip_adjustment_type).trigger('change');
            renderReferencePayslip();
            renderAdjustmentType();
        });

        Livewire.on('reset-selected-reference-payslip', event => {
            $('#reference_payslip').val(@this.payslipAdjustment.reference_payslip_id).trigger('change');
            renderReferencePayslip();
            renderAdjustmentType();
        });
    </script>
@endpush