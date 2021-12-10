<div>
    {{-- Use Wallet --}}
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
            <div class="col-md-6">
                <input type="text" wire:model.debounce.800ms="walletAmount" name="wallet_amount" class="form-control @error('walletAmount') is-invalid @enderror" placeholder="Wallet Amount">

                @error('walletAmount')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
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
</div>