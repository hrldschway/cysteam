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
                                            Wallet Balance: @money($collection->customer->wallet->balance ?? 0, 'PHP')
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label for="wallet_amount" class="col-md-4 col-form-label text-md-right">Wallet Amount:</label>

                                <span class="col-md-6 col-form-label">
                                    @money($walletAmount, 'PHP')
                                </span>

                                {{-- <div class="col-md-6">
                                    <input type="text" wire:model.lazy="walletAmount" name="wallet_amount" class="form-control @error('walletAmount') is-invalid @enderror" placeholder="Wallet Amount">

                                    @error('walletAmount')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div> --}}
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
                                <input type="text" wire:model.debounce.800ms="amount" name="amount" value="{{ old('amount', $this->amount ?? null) }}" class="form-control @error('amount') is-invalid @enderror" placeholder="Amount">

                                @error('amount')
                                    <span class="invalid-feedback" role="alert">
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
                                <input type="text" id="amount_to_words" class="form-control @error('amount_to_words') is-invalid @enderror" name="amount_to_words" value="{{ old('amount_to_words') }}" placeholder="Amount to words" autofocus>

                                @error('amount_to_words')
                                    <span class="invalid-feedback" role="alert">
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
                                <input type="text" id="business_style" class="form-control @error('business_style') is-invalid @enderror" name="business_style" value="{{ old('business_style') }}" placeholder="Business Style" autofocus>

                                @error('business_style')
                                    <span class="invalid-feedback" role="alert">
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
                                    <input type="text" class="form-control datepicker" name="date" value="{{ old('date', date('m/d/Y')) }}" readonly placeholder="Select date"/>
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="la la-calendar-check-o"></i>
                                        </span>
                                    </div>
                                    
                                    @error('date')
                                        <span class="invalid-feedback" role="alert">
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
                                <input type="text" id="payment_for" class="form-control @error('payment_for') is-invalid @enderror" name="payment_for" value="{{ old('payment_for') }}" placeholder="Payment For" autofocus>

                                @error('payment_for')
                                    <span class="invalid-feedback" role="alert">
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
                                        <input type="radio" id="payment_type" name="payment_type" class="form-check-input 
                                            @error('payment_type') @enderror" value="{{ $paymentType }}"/>
                                        <span></span>
                                        {{ $paymentType }}
                                    </label>
                                @endforeach
                            </div>
                            
                            <div class="col-md-6 offset-md-4">
                                @error('payment_type')
                                    <span class="invalid-feedback d-block" role="alert">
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
                                <input type="text" id="bank" class="form-control @error('bank') is-invalid @enderror" name="bank" value="{{ old('bank') }}" placeholder="Bank" autofocus>

                                @error('bank')
                                    <span class="invalid-feedback" role="alert">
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
                                <input type="text" id="check_number" class="form-control @error('bank') is-invalid @enderror" name="check_number" value="{{ old('check_number') }}" placeholder="Check Number" autofocus>

                                @error('check_number')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Check Number --}}
    
                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button name="redirectTo" value="paymentReceipt" type="submit" class="btn btn-primary mr-3">
                                    Create and redirect to Receipt
                                </button>
    
                                <button name="redirectTo" value="soa" type="submit" class="btn btn-primary btn-app-create">
                                    Create
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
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
        </div>
    </div>
</div>
