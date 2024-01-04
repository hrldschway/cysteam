<div>
    <div class="row">
        <div class="col-md-6">
            <form wire:submit.prevent="savePayment">
                @csrf
                <div class="card card-custom">
                    <div class="card-header flex-wrap">
                        <div class="card-title">
                            <h3 class="card-label">
                                Make Payment
                            </h3>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="w-100 d-flex flex-col mb-3">
                            <div class="d-flex">
                                <div class="mr-5">
                                    @if($customer->file)
                                        <div class="d-flex flex-col">
                                            <a href="{{ $customer->file->url }}" class="symbol symbol-50 symbol-lg-120" target="_blank">
                                                <img src="{{ $customer->file->url }}" alt="image" style="
                                                    max-height: 60px;
                                                    min-height: 60px;
                                                    max-width: 60px;
                                                    min-width: 60px;
                                                    object-fit: cover;">
                                            </a>
                                        </div>
                                    @else
                                        <div class="symbol symbol-50 symbol-lg-60 symbol-light-primary">
                                            <span class="font-size-h3 symbol-label font-weight-boldest">{{ getNameInitials($customer->name) }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="d-flex flex-col justify-content-between">
                                    <div class="d-flex flex-col line-height-md">
                                        <a href="{{ route('customers.show', $customer->id) }}" target="_blank" 
                                            class="font-weight-bold">
                                            {{ $customer->name }}
                                        </a>
                                        <span class="text-muted text-sm">
                                            @if($collectionTransaction->source_type != App\Models\LoanPenalty::class)
                                                Loan&nbsp;{{ $collectionTransaction->extra_parameter }}
                                            @else
                                                {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($collectionTransaction->source_type)) }}
                                            @endif
                                        </span>
                                        <span class="text-muted text-sm">
                                            #<span class="text-dark-75 font-weight-bold">{{ $collectionTransaction->id }}</span>
                                        </span>
                                        @if($collection->customer->wallet && $collection->customer->wallet->balance > 0)
                                        @else
                                            <div class="d-flex align-items-center">
                                                <span class="text-muted text-sm mr-2">Balance: </span>
                                                <span class="text-success font-weight-bolder text-sm mr-2">
                                                    @money($collectionTransaction->balance ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if($collection->customer->wallet && $collection->customer->wallet->balance > 0)
                                <div class="w-100 d-flex align-items-end justify-content-between mt-2">
                                    <div class="d-flex flex-col">
                                        <span class="text-muted text-sm mr-2">Balance</span>
                                        <span class="text-dark-75 text-sm font-weight-bold">
                                            @money($collectionTransaction->balance ?? 0, 'PHP')
                                        </span>
                                    </div>
                                    <div class="d-flex flex-col">
                                        <span class="text-muted text-sm mr-2">Total Deductions</span>
                                        <span class="text-dark-75 text-sm font-weight-bold">
                                            @money($walletAmount, 'PHP')
                                        </span>
                                    </div>
                                    <div class="d-flex flex-col">
                                        <span class="text-muted text-sm mr-2">Remaining Balance</span>
                                        <span class="text-success text-sm font-weight-bolder">
                                            @money($remainingAmount ?? 0, 'PHP')
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1"
                                class="block text-gray-700 text-sm font-bold mb-1">Amount</label>
                            
                            <input type="text" wire:model.lazy="payment.amount" id="amount" 
                                class="form-control" placeholder="Amount" autocomplete="off" autofocus>

                            @error('payment.amount')
                                <span class="text-red-500">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1"
                                class="block text-gray-700 text-sm font-bold mb-1">Date</label>

                            <div wire:ignore class="input-group date">
                                <input id="paymentDate" type="text"
                                    class="form-control datepicker field" name="date" readonly
                                    placeholder="Select date" />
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

                        <div class="mb-3">
                            <label for="exampleFormControlInput1"
                                class="block text-gray-700 text-sm font-bold mb-1">Payment For</label>
                            
                            <input wire:model.lazy="payment.payment_for" type="text" id="payment_for"
                                class="form-control" name="payment_for" placeholder="Payment For" autocomplete="off" autofocus>

                            @error('payment.payment_for')
                                <span class="text-red-500">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1"
                                class="block text-gray-700 text-sm font-bold mb-1">Payment Type</label>
                            
                            <div class="d-flex align-items-center">
                                @foreach ($paymentTypes as $paymentType)
                                    <label class="radio">
                                        <input wire:model="payment.payment_type" type="radio"
                                            id="payment_type" value="{{ $paymentType }}"/>
                                        <span class="mr-2"></span>
                                        <div class="mr-7">{{ $paymentType }}</div>
                                    </label>
                                @endforeach
                            </div>

                            @error('payment.payment_type')
                                <span class="text-red-500">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        @if($payment->payment_type == 'Check')
                            <div class="mb-3">
                                <label for="exampleFormControlInput1"
                                    class="block text-gray-700 text-sm font-bold mb-1">Bank</label>

                                <input wire:model.lazy="payment.bank" type="text" id="bank"
                                    class="form-control" placeholder="Bank" autocomplete="off" autofocus>

                                @error('payment.bank')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1"
                                    class="block text-gray-700 text-sm font-bold mb-1">Check Number</label>

                                <input wire:model.lazy="payment.check_number" type="text" id="check_number" 
                                    class="form-control" placeholder="Check Number" autocomplete="off" autofocus>

                                @error('payment.check_number')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        @endif

                        <div class="bg-white-50 flex justify-end mt-8">
                            <button wire:click.prevent="savePayment(true)" class="btn btn-primary btn-app-create mr-2" wire:loading.attr="disabled" wire:target="savePayment(true)">
                                <div class="d-flex align-items-center">
                                    <span wire:loading wire:target="savePayment(true)" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                    <span wire:loading wire:target="savePayment(true)">Creating...</span>
                                </div>
                                <span wire:loading.remove wire:target="savePayment(true)">Create</span>
                            </button>
    
                            <button type="submit" class="btn btn-primary btn-app-create">
                                Create and View Receipt
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-md-6">
            @livewire('deduction.wallet.index', ['collectionTransactionId' => $collectionTransaction->id, 'walletTransactionIds' => $selectedWalletTransactions, 'walletAmount' => $walletAmount])
        </div>
    </div>
</div>

<style>
    /* CHECKBOX TOGGLE SWITCH */
    /* @apply rules for documentation, these do not work as inline style */
    .toggle-checkbox:checked {
      @apply: right-0 border-green-400;
      right: 0;
      border-color: #68D391;
    }
    .toggle-checkbox:checked + .toggle-label {
      @apply: bg-green-400;
      background-color: #68D391;
    }
</style>

@push('scripts')
  <script>
    $(document).ready(function () {
        renderDatePicker();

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

            $('#paymentDate').on('change', function(e) {
                @this.set('payment.date', e.target.value);
            });
        }

        $("#toggle").change(function () {
            if (this.checked) {
                @this.set('isUseWallet', true);
            } else {
                @this.set('isUseWallet', false);
                @this.set('walletAmount', 0);
                @this.set('remainingAmount', '{{ $collectionTransaction->balance }}');
                @this.set('selectedWalletTransactions', []);
            }
        });
    });
  </script>
@endpush
  