<div>
    <div class="card card-custom card-stretch">
        <div class="card-header">
            <div class="card-title">
                <h3 class="card-label">
                    {{ $supplier->id ? 'Update' : 'Create' }} Supplier
                </h3>
            </div>
        </div>
        <div class="card-body">
            <div class="col-md-12 px-0 d-flex">
                <div class="col-md-6 pl-0 pr-2">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Name:
                        </label>
            
                        <input wire:model.lazy="supplier.name" type="text" placeholder="Enter name"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('supplier.name')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    @if(config('modules.accounting'))
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">
                                Chart Of Account:
                            </label>
                
                            <div wire:ignore>
                                <select wire:model="supplier.chart_of_account" id="coa-select" class="form-control">
                                </select>
                            </div>
        
                            @error('supplier.chart_of_account')
                                <span class="text-red-500">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    @endif

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Email:
                        </label>
            
                        <input wire:model.lazy="supplier.email" type="text" placeholder="Enter email (OPTIONAL)"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('supplier.email')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Address:
                        </label>
            
                        <input wire:model.lazy="supplier.address" type="text" placeholder="Enter address (OPTIONAL)"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('supplier.address')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Contact No:
                        </label>
            
                        <input wire:model.lazy="supplier.contacts" type="text" placeholder="Enter contact number (OPTIONAL)"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('supplier.contacts')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            TIN:
                        </label>
            
                        <input wire:model.lazy="supplier.tin" type="text" placeholder="Enter TIN (OPTIONAL)"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('supplier.tin')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 pl-2 pr-0">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Mode Of Payment:
                        </label>
            
                        <div wire:ignore>
                            <select wire:model="supplier.mode_of_payment"  id="mode-of-payment-select"
                                class="form-control @error('supplier.mode_of_payment') is-invalid @enderror">
                                <option val=""></option>
                                @foreach ($modeOfPayments as $modeOfPayment)
                                    <option value="{{ $modeOfPayment }}">
                                        {{ $modeOfPayment }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
    
                        @error('supplier.mode_of_payment')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Payment Terms:
                        </label>
            
                        <div wire:ignore>
                            <select wire:model="supplier.terms"  id="terms-select"
                                class="form-control @error('supplier.terms') is-invalid @enderror">
                                <option val=""></option>
                                @foreach ($paymentTerms as $paymentTerm)
                                    <option value="{{ $paymentTerm }}">
                                        {{ $paymentTerm }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
    
                        @error('supplier.terms')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Withholding TAX:
                        </label>
            
                        <input wire:model.lazy="supplier.withholding_tax" type="text" placeholder="Enter withholding TAX (OPTIONAL)"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('supplier.withholding_tax')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            VAT Type:
                        </label>
            
                        <div wire:ignore>
                            <select wire:model="supplier.vat_type"  id="vat-type-select"
                                class="form-control @error('supplier.vat_type') is-invalid @enderror">
                                <option val=""></option>
                                @foreach ($vatTypes as $vatType)
                                    <option value="{{ $vatType }}">
                                        {{ $vatType }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
    
                        @error('supplier.vat_type')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="d-flex mb-4">
                        <label class="checkbox checkbox-square text-uppercase">
                            <input wire:model="supplier.is_vatable" type="checkbox" name="Checkboxes13_1">
                            <span class="mr-2"></span>Check if the supplier is&nbsp;
                            <p class="text-success font-weight-bold mb-0">
                                vatable
                            </p>
                        </label>
                    </div>

                    <div class="d-flex mb-4">
                        <label class="checkbox checkbox-square text-uppercase">
                            <input wire:model="supplier.is_principal" type="checkbox" name="Checkboxes13_1">
                            <span class="mr-2"></span>Check if the supplier is&nbsp;
                            <p class="text-success font-weight-bold mb-0">
                                principal
                            </p>
                        </label>
                    </div>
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
</div>

<script>
    $(document).ready(function() {
        renderChartOfAccountsSelect();
        renderModeOfPaymentsSelect();
        renderPaymentTermsSelect();
        renderVatTypeSelect();

        function renderChartOfAccountsSelect()
        {
            $('#coa-select').select2({
                placeholder: 'Select chart of account (OPTIONAL).',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('chartOfAccounts.childlessChartOfAccounts') }}",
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

            $('#coa-select').on('change', function(e) {
                @this.set('supplier.chart_of_account_id', e.target.value);
            });

            if(@this.isChildless) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.supplier.chart_of_account_id)
                    .text(@this.chartOfAccountName);
                $("#coa-select").append($newOption).trigger('change');
            }
        }

        function renderModeOfPaymentsSelect()
        {
            $('#mode-of-payment-select').select2({
                placeholder: 'Select mode of payment.',
                width: "100%",
                allowClear: true,
            });

            $('#mode-of-payment-select').on('change', function(e) {
                @this.set('supplier.mode_of_payment', e.target.value);
            });
        }

        function renderPaymentTermsSelect()
        {
            $('#terms-select').select2({
                placeholder: 'Select payment terms.',
                width: "100%",
                allowClear: true,
            });

            $('#terms-select').on('change', function(e) {
                @this.set('supplier.terms', e.target.value);
            });
        }

        function renderVatTypeSelect()
        {
            $('#vat-type-select').select2({
                placeholder: 'Select VAT type (OPTIONAL).',
                width: "100%",
                allowClear: true,
            });

            $('#vat-type-select').on('change', function(e) {
                @this.set('supplier.vat_type', e.target.value);
            });
        }
    });
</script>