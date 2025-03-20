<div>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Make Repayment</h3>
                </div>

                <div class="card-body">
                    <div class="w-100 d-flex flex-col mb-5 pb-8" style="border-bottom: 1px solid #eee">
                        <div class="d-flex">
                            <div class="mr-5">
                                @if ($customer->file)
                                    <div class="d-flex flex-col">
                                        <a href="{{ $customer->file->url }}" class="symbol symbol-50 symbol-lg-120"
                                            target="_blank">
                                            <img src="{{ $customer->file->url }}" alt="image"
                                                style="
                                                max-height: 60px;
                                                min-height: 60px;
                                                max-width: 60px;
                                                min-width: 60px;
                                                object-fit: cover;">
                                        </a>
                                    </div>
                                @else
                                    <div class="symbol symbol-50 symbol-lg-60 symbol-light-primary">
                                        <span class="font-size-h3 symbol-label font-weight-boldest">
                                            {{ getNameInitials($customer->name) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="d-flex flex-col justify-content-between">
                                <div class="d-flex flex-col line-height-md">
                                    <a href="{{ route('customers.show', $customer->id) }}" target="_blank"
                                        class="font-weight-bold">
                                        {{ $customer->name }}
                                    </a>
                                    <span class="text-dark-50 text-sm font-weight-bold">
                                        {{ $customer->company }}
                                    </span>
                                    <span class="text-muted text-sm">
                                        #<span class="text-dark-75 font-weight-bold">
                                            {{ $collectionTransaction->id }}
                                        </span>
                                    </span>
                                    @if ($collection->customer->wallet && $collection->customer->wallet->balance > 0)
                                    @else
                                        <div class="d-flex align-items-center">
                                            <span class="text-muted text-sm mr-2">
                                                Total Amortization Balance:
                                            </span>
                                            <span class="text-success font-weight-bolder text-sm mr-2">
                                                @money($collectionTransaction->balance ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Customer --}}

                    <form wire:submit.prevent="savePayment">
                        @csrf

                        @if (session()->has('message'))
                            <div class="alert alert-danger alert-styled-left alert-dismissible">
                                <div>
                                    <button type="button" class="close" data-dismiss="alert">
                                        <span>&times;</span>
                                    </button>
                                    <span class="text-md">
                                        {{ session('message') }}
                                    </span>
                                </div>
                            </div>
                        @endif
                        {{-- Principal Amount --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="block text-gray-700 text-sm font-bold mb-1">
                                        Principal Amount
                                    </label>

                                    <input type="text" wire:model.lazy="principal_amount" id="principal_amount"
                                        class="form-control text-right" placeholder="Enter principal amount"
                                        autocomplete="off" autofocus>

                                    <div class="d-flex flex-col align-items-end">
                                        <span class="text-muted text-xs mt-2">
                                            Amortization Principal Balance: @money($this->collectionTransaction->principal_balance - $totalPrincipalAmountPaid ?? 0, 'PHP')
                                        </span>

                                        @error('principal_amount')
                                            <span class="text-red-500 d-block">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="block text-gray-700 text-sm font-bold mb-1">
                                        Interest Amount
                                    </label>

                                    <input type="text" wire:model="interest_amount" id="interest_amount"
                                        class="form-control text-right" placeholder="Enter interest amount"
                                        autocomplete="off" autofocus>

                                    <div class="d-flex flex-col align-items-end">
                                        <span class="text-muted text-xs mt-2">
                                            Amortization Interest Balance: @money($this->collectionTransaction->interest_balance - $totalInterestAmountPaid ?? 0, 'PHP')
                                            {{-- @if ($generatedInterests)
                                                Amortization Interest Balance + Generated Interest: @money((($this->collectionTransaction->interest_balance - $totalInterestAmountPaid) + $totalPayableInterestAmount) ?? 0, 'PHP')
                                            @else
                                                Amortization Interest Balance: @money((($this->collectionTransaction->interest_balance - $totalInterestAmountPaid) + $totalPayableInterestAmount) ?? 0, 'PHP')
                                            @endif --}}
                                        </span>

                                        @error('interest_amount')
                                            <span class="text-red-500">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="block text-gray-700 text-sm font-bold mb-1">
                                        VAT Amount
                                    </label>

                                    <input type="text" value="{{ number_format($vat_amount, 2) }}" readonly
                                        id="vat_amount" class="form-control text-right" placeholder="Enter VAT amount"
                                        autocomplete="off" autofocus>

                                    <div class="d-flex flex-col align-items-end">
                                        @error('vat_amount')
                                            <span class="text-red-500">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="block text-gray-700 text-sm font-bold mb-1">
                                        Payment Date
                                    </label>

                                    <div wire:ignore class="input-group date">
                                        <input wire:model="payment.date" id="paymentDate" type="text"
                                            class="form-control datepicker field" data-date-autoclose="true"
                                            name="date" readonly placeholder="Select date" />
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="la la-calendar-check-o"></i>
                                            </span>
                                        </div>
                                    </div>

                                    @error('payment.date')
                                        <span class="text-red-500">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Payment Type --}}
                        <div class="form-group row mb-3">
                            <label for="payment_type"
                                class="col-md-4 col-form-label text-md-right text-gray-700 text-sm font-bold">
                                Payment Type:
                            </label>
                            <div class="col-md-6 radio-inline">
                                @foreach ($paymentTypes as $paymentType)
                                    <label class="radio">
                                        <input wire:model="payment.payment_type" type="radio" id="payment_type"
                                            value="{{ $paymentType }}" />
                                        <span></span>
                                        {{ $paymentType }}
                                    </label>
                                @endforeach
                            </div>

                            <div class="col-md-6 offset-md-4">
                                @error('payment.payment_type')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Payment Type --}}

                        @if ($this->payment->payment_type == App\Enums\PaymentType::CHECK)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1"
                                            class="block text-gray-700 text-sm font-bold mb-1">
                                            Bank
                                        </label>

                                        <input wire:model.lazy="payment.bank" type="text" id="bank"
                                            class="form-control" placeholder="Bank" autocomplete="off" autofocus>

                                        @error('payment.bank')
                                            <span class="text-red-500">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1"
                                            class="block text-gray-700 text-sm font-bold mb-1">
                                            Check Number
                                        </label>

                                        <input wire:model.lazy="payment.check_number" type="text"
                                            id="check_number" class="form-control" placeholder="Check Number"
                                            autocomplete="off" autofocus>

                                        @error('payment.check_number')
                                            <span class="text-red-500">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="w-100 d-flex justify-content-end mt-8">
                            <button wire:click.prevent="savePayment({{ false }})"
                                class="btn btn-primary py-2 px-4 rounded mr-3" wire:loading.attr="disabled"
                                wire:target="savePayment({{ false }})">
                                <div class="d-flex align-items-center">
                                    <span wire:loading wire:target="savePayment({{ false }})"
                                        class="spinner-border spinner-border-sm mr-2" role="status"
                                        aria-hidden="true"></span>
                                    <span wire:loading wire:target="savePayment({{ false }})">
                                        Creating...
                                    </span>
                                </div>
                                <span wire:loading.remove wire:target="savePayment({{ false }})">
                                    Create Payment
                                </span>
                            </button>

                            <button wire:click.prevent="savePayment({{ true }})"
                                class="btn btn-primary py-2 px-4 rounded" wire:loading.attr="disabled"
                                wire:target="savePayment({{ true }})">
                                <div class="d-flex align-items-center">
                                    <span wire:loading wire:target="savePayment({{ true }})"
                                        class="spinner-border spinner-border-sm mr-2" role="status"
                                        aria-hidden="true"></span>
                                    <span wire:loading wire:target="savePayment({{ true }})">
                                        Creating...
                                    </span>
                                </div>
                                <span wire:loading.remove wire:target="savePayment({{ true }})">
                                    Create and View Cash Receipt
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            @include('livewire.payment.loan.principal_balance_warning')
            @include('livewire.payment.loan.loan_details')
        </div>
    </div>
</div>

<script>
    var amortizationPrincipalAmount = {{ $amortizationSchedule->principal_amount }};
    $(document).ready(function() {
        renderDatePicker();

        // Add validation for numeric inputs
        $("#principal_amount, #interest_amount").on('input', function() {
            let value = $(this).val();
            
            // Remove non-numeric characters except decimal point
            value = value.replace(/[^\d.]/g, '');
            
            // Ensure only one decimal point
            let decimalCount = (value.match(/\./g) || []).length;
            if (decimalCount > 1) {
                value = value.replace(/\.(?=.*\.)/, '');
            }
            
            // Limit to 2 decimal places
            let parts = value.split('.');
            if (parts.length > 1) {
                parts[1] = parts[1].substring(0, 2);
                value = parts.join('.');
            }
            
            $(this).val(value);
        });

        // Highlight fields when values exceed available balances
        $("#principal_amount").on('change', function() {
            let principalAmount = parseFloat($(this).val() || 0);
            let principalBalance = {{ $this->collectionTransaction->principal_balance - $totalPrincipalAmountPaid }};
            
            if (principalAmount > principalBalance) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // Similar validation for interest_amount
        
        function renderDatePicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "bottom right",
                    templates: arrows
                });
            });

            $('#paymentDate').on('change', function(e) {
                @this.set('payment.date', e.target.value);
            });
        }
    });
</script>
