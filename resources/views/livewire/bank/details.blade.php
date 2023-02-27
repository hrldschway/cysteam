<div class="row">
    <div class="d-flex col-md-12 p-0">
        <div class="col-md-4">
            <div class="card card-custom card-stretch">
                <div class="card-body pt-4">
                    <div class="d-flex flex-col">
                        <div class="d-flex flex-col py-5">
                            <div class="bg-light-primary py-3 px-6 rounded-md">
                                <!--begin::Body-->
                                <div class="d-flex flex-col">
                                    <span class="card-title font-weight-bolder text-primary font-size-h2 mb-0 d-block">@money($balance, 'PHP')</span>
                                    <span class="font-weight-bold text-primary font-size-sm">Current Balance</span>
                                </div>
                                <!--end::Body-->
                            </div>
                        </div>
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <tbody>
                                <tr>
                                    <td class="text-muted">
                                        Name
                                    </td>
                                    <td colspan="2">
                                        {{ $bank->name }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">
                                        Address
                                    </td>
                                    <td colspan="2">
                                        {{ $bank->address }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">
                                        Card Number
                                    </td>
                                    <td colspan="2">
                                        {{ $bank->card_number }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">
                                        Account Number
                                    </td>
                                    <td colspan="2">
                                        {{ $bank->account_number }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">
                                        Account Type
                                    </td>
                                    <td colspan="2">
                                        {{ $bank->account_type }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">
                                        PIN Number
                                    </td>
                                    <td>
                                        @if($displayPinNumber)
                                            <input type="text" readonly value="{{ $bank->pin_number }}" class="w-40 border-0" style="outline: none">
                                        @else
                                            <input type="password" readonly value="{{ $bank->pin_number }}" class="w-40 border-0" style="outline: none">
                                        @endif
                                    </td>
                                    <td>
                                        <button wire:click.prevent="showPinNumber()">
                                            @if($displayPinNumber)
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                                </svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                            @endif
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-custom card-stretch">
                @livewire('bank.bank-transaction.form', ['bankId' => $bank->id])
            </div>
        </div>
    </div>
    <div class="col-md-12 mt-8">
        @livewire('bank.bank-transaction.transaction', ['bankId' => $bank->id])
    </div>
</div>


