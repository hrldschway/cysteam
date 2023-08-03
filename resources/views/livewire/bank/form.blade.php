<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($bank->id)
                    Update
                @else
                    Add
                @endif 
                Bank
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Borrower
                </label>
                <div wire:ignore class="flex items-center">
                    <select id="borrower"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('customer_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Name</label>
            <div wire:ignore>
                <select wire:model.lazy="bank.name" id="bank-type" class="form-control searchable-select">
                    @foreach ($bankTypes as $bankType)
                        <option value=""></option>
                        <option value="{{ $bankType }}">
                            {{ ucwords($bankType) }}
                        </option>
                    @endforeach
                </select>
            </div>
            @error('bank.name')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Chart Of Account
                </label>
                <div wire:ignore class="flex items-center">
                    <select id="coa-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('bank.chart_of_account_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>
            
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Address:
            </label>
    
            <input wire:model.lazy="bank.address" type="text"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
            @error('bank.address')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>
            
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Card Number:
            </label>
    
            <input wire:model.lazy="bank.card_number" type="text"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
            @error('bank.card_number')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>
            
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Account Number:
            </label>
    
            <input wire:model.lazy="bank.account_number" type="text"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
            @error('bank.account_number')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>
            
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Account Type:
            </label>
    
            <input wire:model.lazy="bank.account_type" type="text"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
            @error('bank.account_type')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Pin Number:
            </label>

            <input wire:model.lazy="bank.pin_number" type="text"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('bank.pin_number')
                <span class="text-red-500">
                    {{ $message }}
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
                <button wire:click.prevent="saveBank" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="saveBank">
                    <span wire:loading wire:target="saveBank" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span wire:loading.remove wire:target="saveBank">Save</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderBorrowerSelect();
        renderBankTypeSelect();
        renderChartOfAccountSelect();

        window.addEventListener('load-borrowers', event => {
            renderBorrowerSelect();
        })
        
        window.addEventListener('reset-selected-borrower', event => {
            $('#borrower').val(null).trigger('change');
        });

        function renderBankTypeSelect() {
            $('#bank-type').select2({
                placeholder: 'Select a bank.',
                width: "100%",
            });

            let selected = $("<option selected='selected'></option>")
                .val(@this.bank.name)
                .text("{{ Str::upper($bank->name) }}");
            $("#bank-type").append(selected).trigger('change');

            $('#bank-type').on('change', function(e) {
                @this.set('bank.name', e.target.value);
            });
        }
        
        function renderBorrowerSelect()
        {
            $('#borrower').select2({
                placeholder: 'Select Borrower (OPTIONAL).',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('borrowers.borrowers') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        console.log('hey: ', params);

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

            $('#borrower').on('change', function(e) {
                @this.set('customer_id', e.target.value);
            });

            if(@this.customer_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.customer_id)
                    .text(@this.customerName);
                $("#borrower").append($newOption).trigger('change');
            }
        }

        function renderChartOfAccountSelect()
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

                        console.log('hey: ', params);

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
                @this.set('bank.chart_of_account_id', e.target.value);
            });

            if(@this.bank.chart_of_account_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.bank.chart_of_account_id)
                    .text(@this.coaName);
                $("#coa-select").append($newOption).trigger('change');
            }
        }
    });
</script>
