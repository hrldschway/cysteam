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
            <div class="form-group row">
                <label for="supplier.name" class="col-md-4 col-form-label text-md-right">Name:</label>
            
                <div class="col-md-6">
                    <input wire:model="supplier.name" type="text" class="form-control @error('supplier.name') is-invalid @enderror" placeholder="Name" required autofocus>
            
                    @error('supplier.name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            
            @if(env('ACCOUNTING'))
                <div class="form-group row">
                    <label for="supplier.chart_of_account_id" class="col-md-4 col-form-label text-md-right">Chart Of Account:</label>
                
                    <div wire:ignore class="col-md-6">
                        <select wire:model="supplier.chart_of_account_id" class="form-control searchable-select @error('supplier.chart_of_account_id') is-invalid @enderror" id="coa-select">
                        </select>
                
                        @error('supplier.chart_of_account_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            @endif
            
            <div class="form-group row">
                <label for="supplier.email" class="col-md-4 col-form-label text-md-right">Email:</label>
            
                <div class="col-md-6">
                    <input wire:model="supplier.email" type="email" class="form-control @error('supplier.email') is-invalid @enderror" placeholder="Email (OPTIONAL)" autofocus>
            
                    @error('supplier.email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            
            <div class="form-group row">
                <label for="supplier.address" class="col-md-4 col-form-label text-md-right">Address:</label>
            
                <div class="col-md-6">
                    <input wire:model="supplier.address" type="text" class="form-control @error('supplier.address') is-invalid @enderror" placeholder="Address (OPTIONAL)" autofocus>
            
                    @error('supplier.address')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            
            <div class="form-group row">
                <label for="supplier.contacts" class="col-md-4 col-form-label text-md-right">Contact No:</label>
            
                <div class="col-md-6">
                    <input wire:model="supplier.contacts" type="tel" class="form-control @error('supplier.contacts') is-invalid @enderror"  placeholder="Contact No." required autofocus>
            
                    @error('supplier.contacts')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            
            <div class="form-group row">
                <label for="supplier.tin" class="col-md-4 col-form-label text-md-right">TIN:</label>
            
                <div class="col-md-6">
                    <input wire:model="supplier.tin" type="text" class="form-control @error('supplier.tin') is-invalid @enderror" name="tin" value="{{ old('tin', $supplier->tin ?? null) }}" placeholder="TIN">
            
                    @error('supplier.tin')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            
            <div class="form-group row">
                <label for="supplier.mode_of_payment" class="col-md-4 col-form-label text-md-right">Mode of payment:</label>
            
                <div wire:ignore class="col-md-6">
                    <select wire:model="supplier.mode_of_payment" class="form-control searchable-select @error('supplier.mode_of_payment') is-invalid @enderror" id="mode-select">
                        <option value=""></option>
                        @foreach ($modes as $mode)
                            <option value="{{ $mode }}">{{ $mode }}</option>
                        @endforeach
                    </select>
            
                    @error('supplier.mode_of_payment')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            
            <div class="form-group row">
                <label for="supplier.terms" class="col-md-4 col-form-label text-md-right">Payment Terms:</label>
            
                <div wire:ignore class="col-md-6">
                    <select wire:model="supplier.terms" class="form-control searchable-select @error('supplier.terms') is-invalid @enderror" id="payment-select">
                        <option value=""></option>
                        @foreach ($paymentTerms as $paymentTerm)
                            <option value="{{ $paymentTerm }}">({{ str_replace('_', ' ', App\Enums\PaymentTerms::getKey($paymentTerm)) }}) - {{ $paymentTerm }}</option>
                        @endforeach
                    </select>
            
                    @error('supplier.terms')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            
            <div class="col-md-12 d-flex align-items-center mb-4">
                <label class="col-md-4 col-form-label text-md-right mx-2">Principal</label>
                <div class="col-md-6 mx-2">
                    <span class="switch switch-success switch-sm">
                        <label>
                            <input wire:model="supplier.is_principal" type="checkbox" checked="checked" name="select"/>
                            <span></span>
                        </label>
                    </span>
                </div>
            </div>
            
            <div class="form-group row">
                <label for="supplier.withholding_tax" class="col-md-4 col-form-label text-md-right">Withholding Tax:</label>
            
                <div class="col-md-6">
                    <input wire:model="supplier.withholding_tax" type="text" class="form-control @error('supplier.withholding_tax') is-invalid @enderror" placeholder="Withholding Tax">
            
                    @error('supplier.withholding_tax')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                     @enderror
                </div>
            </div>
            
            <div class="form-group row">
                <label for="supplier.vat_type" class="col-md-4 col-form-label text-md-right">Vat Type:</label>
            
                <div wire:ignore class="col-md-6">
                    <select wire:model="supplier.vat_type" class="form-control searchable-select @error('supplier.vat_type') is-invalid @enderror" id="vat-select">
                        <option value=""></option>
                        @foreach ($vatTypes as $vatType)
                            <option value="{{ $vatType }}">({{ str_replace('_', ' ', App\Enums\VatType::getKey($vatType)) }}) - {{ $vatType }}</option>
                        @endforeach
                    </select>
            
                    @error('supplier.vat_type')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            
            <div class="col-md-12 d-flex align-items-center">
                <label class="col-md-4 col-form-label text-md-right mx-2">Vatable</label>
                <div class="col-md-6 mx-2">
                    <span class="switch switch-success switch-sm">
                        <label>
                            <input wire:model="supplier.is_vatable" type="checkbox" checked="checked" name="select"/>
                            <span></span>
                        </label>
                    </span>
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
                    <button wire:click.prevent="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="create">
                        <div class="d-flex align-items-center">
                            <span wire:loading wire:target="create" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                            <span wire:loading wire:target="create">Creating...</span>
                        </div>
                        <span wire:loading.remove wire:target="create">Create</span>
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
                placeholder: 'Select chart of account.',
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
            $('#mode-select').select2({
                placeholder: 'Select mode of payment.',
                width: "100%",
                allowClear: true,
            });

            $('#mode-select').on('change', function(e) {
                @this.set('supplier.mode_of_payment', e.target.value);
            });
        }

        function renderPaymentTermsSelect()
        {
            $('#payment-select').select2({
                placeholder: 'Select payment terms.',
                width: "100%",
                allowClear: true,
            });

            $('#payment-select').on('change', function(e) {
                @this.set('supplier.terms', e.target.value);
            });
        }

        function renderVatTypeSelect()
        {
            $('#vat-select').select2({
                placeholder: 'Select VAT type.',
                width: "100%",
                allowClear: true,
            });

            $('#vat-select').on('change', function(e) {
                @this.set('supplier.vat_type', e.target.value);
            });
        }
    });
</script>