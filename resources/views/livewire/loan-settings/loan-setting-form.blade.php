<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Loan Settings
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="checkbox checkbox-square">
                    <input wire:model.lazy="loanSetting.is_automated_penalty" type="hidden" id="loanSetting.is_automated_penalty" name="loanSetting.is_automated_penalty" value="0">
                    <input wire:model.lazy="loanSetting.is_automated_penalty" type="checkbox" id="loanSetting.is_automated_penalty" name="loanSetting.is_automated_penalty" value="1">
                    <span class="mr-2"></span>
                    Automated Penalty
                </label>

                @error('loanSetting.is_automated_penalty') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Penalty Percentage %:
            </label>

            <input wire:model.lazy="loanSetting.penalty_percentage" type="number"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('loanSetting.penalty_percentage')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        @if($loan->state == App\Enums\LoanState::OPEN || $loan->state == App\Enums\LoanState::DEFAULT)
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-1">Loan State</label>
                <div wire:ignore>
                    <select wire:model.lazy="settingLoanState" id="loan-state" class="form-control searchable-select">
                        @foreach ($loanStates as $loanState)
                            <option value="{{ $loanState }}">{{ $loanState }}</option>
                        @endforeach
                    </select>
                </div>
                @error('settingLoanState')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
        @endif

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-1">VAT Percentage</label>
            <div wire:ignore>
                <select wire:model.lazy="loan.vat_percentage" id="vat-select" class="form-control searchable-select">
                    <option value=""></option>
                    <option value="0">0%</option>
                    <option value="{{ env('TAX') }}">12%</option>
                </select>
            </div>
            @error('loan.vat_percentage')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-1">Interest Rate</label>
            <div wire:ignore>
                <select wire:model.lazy="loan.interest_rate" id="interest-select" class="form-control searchable-select">
                    <option value=""></option>
                    <option value="1">1%</option>
                    <option value="2">2%</option>
                    <option value="3">3%</option>
                    <option value="4">4%</option>
                    <option value="5">5%</option>
                    <option value="6">6%</option>
                    <option value="7">7%</option>
                    <option value="8">8%</option>
                    <option value="9">9%</option>
                    <option value="10">10%</option>
                </select>
            </div>
            @error('loan.interest_rate')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="bg-white-50 flex justify-end mt-8">
            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="save" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="save">Updating...</span>
                    </div>
                    <span wire:loading.remove wire:target="save">Update</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderLoanStateSelect();
        renderVatSelect();
        renderInterestSelect();
    });

    function renderLoanStateSelect() {
        $('#loan-state').select2({
            placeholder: 'Select a charge type.',
            width: "100%",
        });

        $('#loan-state').on('change', function(e) {
            @this.set('settingLoanState', e.target.value);
        });
    }

    function renderVatSelect() {
        $('#vat-select').select2({
            placeholder: 'Select a VAT percentage.',
            width: "100%",
        });

        $('#vat-select').on('change', function(e) {
            @this.set('loan.vat_percentage', e.target.value);
        });

        let selected = $("<option selected='selected'></option>")
            .val(@this.loan.vat_percentage)
            .text(@this.vatPercentage);
        $("#vat-select").append(selected).trigger('change');
    }

    function renderInterestSelect() {
        $('#interest-select').select2({
            placeholder: 'Select an interest rate.',
            width: "100%",
        });

        $('#interest-select').on('change', function(e) {
            @this.set('loan.interest_rate', e.target.value);
        });

        let selected = $("<option selected='selected'></option>")
            .val(@this.loan.interest_rate)
            .text(@this.interestRate);
        $("#interest-select").append(selected).trigger('change');
    }
</script>
