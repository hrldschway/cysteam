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
                                @if($bank->chartOfAccount)
                                    <tr>
                                        <td class="text-muted">
                                            Chart Of Account
                                        </td>
                                        <td colspan="2">
                                            <span wire:click="viewCoa({{ $bank->chartOfAccount->id }})" class="text-primary cursor-pointer">
                                                {{ $bank->chartOfAccount->code }}&nbsp;{{ $bank->chartOfAccount->name }}
                                            </span>
                                        </td>
                                    </tr>
                                @endif
                                @if($bank->borrower)
                                    <tr>
                                        <td class="text-muted">
                                            Borrower
                                        </td>
                                        <td colspan="2">
                                            <a href="{{ route('borrowers.show', $bank->borrower->id) }}">
                                                {{ $bank->borrower->name }}
                                            </a>
                                        </td>
                                    </tr>
                                @endif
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
                                        <input type="{{ $displayPinNumber ? 'text' : 'password' }}" readonly 
                                            value="{{ $bank->pin_number }}" class="w-40 border-0" style="outline: none">
                                    </td>
                                    <td>
                                        <button wire:click.prevent="showPinNumber()">
                                            <span wire:loading wire:target="showPinNumber" 
                                                class="spinner-border spinner-border-sm text-muted" role="status mr-2" 
                                                    aria-hidden="true" style="width: 18.28px; height: 19px"></span>
                                            <span wire:loading.remove>
                                                @if($displayPinNumber)
                                                    <i class="far fa-eye-slash" style="width: 18.28px; height: 19px"></i>
                                                @else
                                                    <i class="far fa-eye" style="width: 18.28px; height: 19px"></i>
                                                @endif
                                            </span>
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
                @livewire('bank.bank-transaction.transaction', ['bankId' => $bank->id])
            </div>
        </div>
    </div>
</div>


