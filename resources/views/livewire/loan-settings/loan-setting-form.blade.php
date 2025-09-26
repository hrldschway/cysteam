<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Settings
            </h3>
        </div>
        <div class="card-toolbar">
            @if ($loan->state != App\Enums\LoanState::CANCELLED)
                @if(auth()->user()->hasAnyRole(['Super Admin', 'Manager']) && !$hasPayment && $loan->loanApplication->state != App\Enums\LoanState::APPROVED)
                    <button wire:click="cancel({{ $loan->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                        <span class="svg-icon svg-icon-light svg-icon-md"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Navigation\Close.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <g transform="translate(12.000000, 12.000000) rotate(-45.000000) translate(-12.000000, -12.000000) translate(4.000000, 4.000000)" fill="#000000">
                                    <rect x="0" y="7" width="16" height="2" rx="1"/>
                                    <rect opacity="0.3" transform="translate(8.000000, 8.000000) rotate(-270.000000) translate(-8.000000, -8.000000) " x="0" y="7" width="16" height="2" rx="1"/>
                                </g>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                        CANCEL LOAN
                    </button>
                @endif
            @else
                @if(auth()->user()->hasAnyRole(['Super Admin', 'Approver']))
                    <button wire:click="restore({{ $loan->id }})" class="btn btn-sm btn-success d-flex align-items-center">
                        <span class="svg-icon svg-icon-light svg-icon-md"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Navigation\Close.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M21.4451171,17.7910156 C21.4451171,16.9707031 21.6208984,13.7333984 19.0671874,11.1650391 C17.3484374,9.43652344 14.7761718,9.13671875 11.6999999,9 L11.6999999,4.69307548 C11.6999999,4.27886191 11.3642135,3.94307548 10.9499999,3.94307548 C10.7636897,3.94307548 10.584049,4.01242035 10.4460626,4.13760526 L3.30599678,10.6152626 C2.99921905,10.8935795 2.976147,11.3678924 3.2544639,11.6746702 C3.26907199,11.6907721 3.28437331,11.7062312 3.30032452,11.7210037 L10.4403903,18.333467 C10.7442966,18.6149166 11.2188212,18.596712 11.5002708,18.2928057 C11.628669,18.1541628 11.6999999,17.9721616 11.6999999,17.7831961 L11.6999999,13.5 C13.6531249,13.5537109 15.0443703,13.6779456 16.3083984,14.0800781 C18.1284272,14.6590944 19.5349747,16.3018455 20.5280411,19.0083314 L20.5280247,19.0083374 C20.6363903,19.3036749 20.9175496,19.5 21.2321404,19.5 L21.4499999,19.5 C21.4499999,19.0068359 21.4451171,18.2255859 21.4451171,17.7910156 Z" fill="#000000" fill-rule="nonzero"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                        RESTORE LOAN
                    </button>
                @endif
            @endif
            @if(auth()->user()->hasAnyRole(['Super Admin']))
                <button wire:click="delete({{ $loan->id }})" class="btn btn-sm btn-danger d-flex align-items-center ml-3">
                    <span class="svg-icon svg-icon-light svg-icon-md"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Navigation\Close.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24"/>
                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                        </g>
                    </svg><!--end::Svg Icon--></span>
                    DELETE LOAN
                </button>
            @endif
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
                Penalty Percentage %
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
                    <option value="{{ config('company.tax') }}">{{ config('company.tax') * 100 }}%</option>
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
            <span class="flex rounded-md ml-3 w-auto">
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

        window.addEventListener('cancel-loan', function(event) {
            Swal.fire({
                title: 'Cancel Loan',
                icon: 'warning',
                type: 'warning',
                html: '<span>Are you sure you want to do this?</span><input id="cancel-loan-password" type="password" placeholder="Enter password." class="swal2-input" autofocus>',
                customClass: 'swal2-overflow',
                confirmButtonText: 'Continue',
                cancelButtonText: 'Close',
                showCancelButton: true,
                showCloseButton: false,
                reverseButtons: true,
                preConfirm: function() {
                    return new Promise((resolve, reject) => {
                        const loanId = event.detail.loanId;
                        @this.validateCancelLoanPassword(
                            loanId, {
                                'password': $('#cancel-loan-password').val()
                            }
                        ).then(validationMessage => {
                            if (validationMessage) {
                                swal.showValidationMessage(validationMessage);
                                Swal.enableButtons();
                            } else {
                                swal.resetValidationMessage();
                                resolve({
                                    'password': $(
                                            '#cancel-loan-password')
                                        .val(),
                                });
                            }
                        });
                    });
                },
            }).then(function(result) {
                if (result.value) {
                    @this.cancelLoan(
                        event.detail.loanId,
                        result.value
                    );
                }
            });
        });

        window.addEventListener('restore-loan', function(event) {
            Swal.fire({
                title: 'Restore Loan',
                icon: 'warning',
                type: 'warning',
                html: '<span>Are you sure you want to do this?</span><input id="restore-loan-password" type="password" placeholder="Enter password." class="swal2-input" autofocus>',
                customClass: 'swal2-overflow',
                confirmButtonText: 'Restore',
                cancelButtonText: 'Close',
                showCancelButton: true,
                showCloseButton: false,
                reverseButtons: true,
                preConfirm: function() {
                    return new Promise((resolve, reject) => {
                        const loanId = event.detail.loanId;
                        @this.validateRestoreLoanPassword(
                            loanId, {
                                'password': $('#restore-loan-password').val()
                            }
                        ).then(validationMessage => {
                            if (validationMessage) {
                                swal.showValidationMessage(validationMessage);
                                Swal.enableButtons();
                            } else {
                                swal.resetValidationMessage();
                                resolve({
                                    'password': $(
                                            '#restore-loan-password')
                                        .val(),
                                });
                            }
                        });
                    });
                },
            }).then(function(result) {
                if (result.value) {
                    @this.restoreLoan(
                        event.detail.loanId,
                        result.value
                    );
                }
            });
        });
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
