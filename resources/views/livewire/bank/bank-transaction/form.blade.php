<div>
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Add Transaction
            </h3>
        </div>
    </div>

    <div class="card-body pt-5">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Description:
            </label>
    
            <input wire:model.lazy="bankTransaction.description" type="text" placeholder="Enter description"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
            @error('bankTransaction.description')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Amount:
            </label>
    
            <input wire:model.lazy="bankTransaction.amount" type="text" placeholder="Enter amount"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
            @error('bankTransaction.amount')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Bank Date:
            </label>
    
            <div wire:ignore class="input-group date">
                <input id="bankDate" type="text"
                    class="form-control datepicker field" name="date" readonly
                    placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
    
            @error('amount')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-5">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Type</label>
            <div wire:ignore>
                <select wire:model.lazy="bankTransaction.type" id="bank-type" class="form-control searchable-select">
                        <option value=""></option>
                        <option value="credit">Credit</option>
                        <option value="debit">Debit</option>
                </select>
            </div>
            @error('bankTransaction.type')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>
        <div class="w-100 d-flex justify-content-end">
            <button wire:click.prevent="addTransaction" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="addTransaction">
                <span wire:loading wire:target="addTransaction" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                <span wire:loading.remove wire:target="addTransaction">Add Transaction</span>
            </button>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderBankTypeSelect();
            renderDatePicker();
        });

        window.addEventListener('reset-transaction-form', event => {
            $('#bank-type').val(null).trigger('change');
            $('#bankDate').val(null).trigger('change');
        });

        function renderBankTypeSelect() {
            $('#bank-type').select2({
                placeholder: 'Select type.',
                width: "100%",
                // disabled: @this.loanPenalty.id ? true : false,
            });

            $('#bank-type').on('change', function(e) {
                @this.set('bankTransaction.type', e.target.value);
            });
        }

        function renderDatePicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "top left",
                    templates: arrows
                });
            });

            $('#bankDate').on('change', function(e) {
                @this.set('bankTransaction.bank_date', e.target.value);
            });
        }
    </script>
@endpush
