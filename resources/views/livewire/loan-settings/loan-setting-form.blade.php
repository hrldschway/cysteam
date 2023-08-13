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

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md w-auto">
                <button wire:click.prevent="saveSettings({{ $loan->loanSetting->id ?? null }})" wire:loading.attr="disabled" type="button"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Update
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderLoanStateSelect();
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
</script>
