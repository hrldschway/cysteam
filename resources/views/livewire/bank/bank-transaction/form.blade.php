<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if($bankTransactionId)
                    Update
                @else
                    Add
                @endif
                Transaction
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

            <div class="input-group date">
                <input wire:model="bankTransaction.bank_date" id="bank-date" type="text"
                    class="form-control datepicker" name="bankTransaction.bank_date" readonly
                    placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>

            @error('bankTransaction.bank_date')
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

        <div class="mb-4">
            <label for="transaction-remarks"
                class="block text-gray-700 text-sm font-bold mb-2">Remarks</label>
            <textarea  wire:model.lazy="bankTransaction.remarks"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                id="transaction-remarks" placeholder="Enter remarks"></textarea>
            @error('description') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="saveTransaction" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="saveTransaction">
                    <span wire:loading wire:target="saveTransaction" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span wire:loading.remove wire:target="saveTransaction">{{ $bankTransactionId ? 'Update' : 'Add' }} Transaction</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderBankTypeSelect();
        renderDatePicker();
    });

    function renderBankTypeSelect() {
        $('#bank-type').select2({
            placeholder: 'Select type.',
            width: "100%",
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

        $('#bank-date').on('change', function(e) {
            @this.set('bankTransaction.bank_date', e.target.value);
        });
    }
</script>
