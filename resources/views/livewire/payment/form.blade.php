<div>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Make Payment</h3>
                </div>
                
                <div class="card-body">
                    {{-- Customer --}}
                    <div class="form-group row">
                        <label for="name" class="col-md-4 col-form-label text-md-right">Customer:</label>
                        <a href="{{ route('customers.show', $collection->customer->id) }}" class="col-md-4 col-form-label">
                            @if (!$collection->customer->company)
                                {{ $collection->customer->personnel_name }}
                            @else
                                {{ $collection->customer->company }}
                            @endif
                        </a>
                    </div>
                    {{-- Customer --}}
    
                    {{-- Outstanding Balance --}}
                    <div class="form-group row">
                        <label for="balance" class="col-md-4 col-form-label text-md-right">Balance:</label>
                        
                        <span class="col-md-6 col-form-label">
                            @money($collectionTransaction->balance ?? 0, 'PHP')
                        </span>
                    </div>
                    {{-- Outstanding Balance --}}
                    
                    {{-- <form class="form-app-create" method="POST" action="{{ route('payments.store', [$collection, $collectionTransaction]) }}"> --}}
                    <form wire:submit.prevent="savePayment">
                        @csrf
                        
                        @if ($collection->customer->wallet && $collection->customer->wallet->balance > 0)
                            <div class="form-group row">
                                <div class="col-4"></div>
                                <div class="col-7 flex align-items-center">
                                    <div class="flex-column justify-content-center ml-3">
                                        <div class="font-weight-bolder">
                                            {{-- Wallet Balance: @money($collection->customer->wallet->balance ?? 0, 'PHP') --}}
                                            Use Wallet
                                            <div class="relative inline-block w-10 ml-2 align-middle select-none transition duration-200 ease-in">
                                                <input 
                                                @if (!$isUseWallet) 
                                                    wire:click='$emit("openModal", "modal.wallet.use-wallet", {{ json_encode(["customerId" => $collection->customer->id]) }})'
                                                @endif
                                                    type="checkbox" name="toggle" id="toggle" 
                                                @if ($isUseWallet) checked @endif
                                                class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer">

                                                <label for="toggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label for="wallet_amount" class="col-md-4 col-form-label text-md-right">Wallet Amount:</label>

                                <span class="col-md-6 col-form-label">
                                    @money($walletAmount, 'PHP')
                                </span>
                            </div>

                            <div class="form-group row">
                                <div class="col-4"></div>
                                <div class="col-7 flex align-items-center">
                                    <div class="flex-column justify-content-center ml-3">
                                        <div class="font-weight-bolder">
                                            Remaing Amount: @money($remainingAmount ?? 0, 'PHP')
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        {{-- Use Wallet --}}

                        {{-- Amount --}}
                        <div class="form-group row">
                            <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>
                            <div class="col-md-6">
                                <input type="text" wire:model.lazy="payment.amount" id="amount" 
                                    class="form-control" placeholder="Amount" autocomplete="off" autofocus>

                                @error('payment.amount')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Amount --}}

                        {{-- Amount to words --}}
                        <div class="form-group row">
                            <label for="amount_to_words" class="col-md-4 col-form-label text-md-right">Amount to words:</label>
                            <div class="col-md-6">
                                <input wire:model.lazy="payment.amount_to_words" type="text" id="amount_to_words" 
                                    class="form-control" placeholder="Amount to words" autocomplete="off" autofocus>

                                @error('payment.amount_to_words')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Amount to words --}}

                        {{-- Business Style --}}
                        <div class="form-group row">
                            <label for="business_style" class="col-md-4 col-form-label text-md-right">Business Style:</label>
                            <div class="col-md-6">
                                <input wire:model.lazy="payment.business_style" type="text" id="business_style"
                                    class="form-control" placeholder="Business Style" autocomplete="off" autofocus>

                                @error('payment.business_style')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Business Style --}}

                        {{-- Date --}}
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label text-md-right">Date:</label>
                            <div class="col-md-6">
                                <div class="input-group date">
                                    <input wire:model.lazy="payment.date" type="date"
                                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                                    @error('payment.date')
                                        <span class="text-red-500">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        {{-- Date --}}

                        {{-- Payment For --}}
                        <div class="form-group row">
                            <label for="payment_for" class="col-md-4 col-form-label text-md-right">Payment For:</label>
                            <div class="col-md-6">
                                <input wire:model.lazy="payment.payment_for" type="text" id="payment_for"
                                    class="form-control" name="payment_for" placeholder="Payment For" autocomplete="off" autofocus>

                                @error('payment.payment_for')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Payment For --}}

                        {{-- Payment Type --}}
                        <div class="form-group row">
                            <label for="payment_type" class="col-md-4 col-form-label text-md-right">Payment Type:</label>
                            <div class="col-md-6 radio-inline">
                                @foreach ($paymentTypes as $paymentType)
                                    <label class="radio">
                                        <input wire:model="payment.payment_type" type="radio"
                                            id="payment_type" value="{{ $paymentType }}"/>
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

                        {{-- Bank --}}
                        <div class="form-group row">
                            <label for="bank" class="col-md-4 col-form-label text-md-right">Bank:</label>
                            <div class="col-md-6">
                                <input wire:model.lazy="payment.bank" type="text" id="bank"
                                    class="form-control" placeholder="Bank" autocomplete="off" autofocus>

                                @error('payment.bank')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Bank --}}

                        {{-- Check Number --}}
                        <div class="form-group row">
                            <label for="check_number" class="col-md-4 col-form-label text-md-right">Check Number:</label>
                            <div class="col-md-6">
                                <input wire:model.lazy="payment.check_number" type="text" id="check_number" 
                                    class="form-control" placeholder="Check Number" autocomplete="off" autofocus>

                                @error('payment.check_number')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Check Number --}}
    
                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                {{-- <button name="redirectTo" value="paymentReceipt" type="submit" class="btn btn-primary mr-3">
                                    Create and redirect to Receipt
                                </button> --}}
    
                                <button type="submit" class="btn btn-primary btn-app-create">
                                    Create
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3>Wallet</h3>
                </div>
    
                <div class="card-body">
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Source</th>
                                <th>Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($wallet->walletTransactions as $walletTransaction)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <input wire:model="selectedWalletTransactions" wire:key="wallet-transaction-{{ $walletTransaction }}"
                                                value="{{ $walletTransaction->id }}" type="checkbox" class="form-checkbox h-4 w-4 text-green-500 mr-3">

                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    {{ preg_replace('/(?|([A-Z])([A-Z][a-z])|([a-z])([A-Z]))/','$1 $2', class_basename($walletTransaction->source)) }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block">
                                                @money($walletTransaction->amount ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div> --}}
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
        $("#toggle").change(function () {
            if (this.checked) {
                @this.set('isUseWallet', true);
            } else {
                @this.set('isUseWallet', false);
                @this.set('walletAmount', 0);
                @this.set('remainingAmount', '{{ $collectionTransaction->balance }}');
            }
        });
    });
  </script>
@endpush
  