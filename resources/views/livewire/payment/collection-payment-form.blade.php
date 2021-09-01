<div>
    {{-- Use Wallet --}}
    {{-- <div class="form-group row">
        <div class="col-4"></div>
        <div class="col-7 flex align-items-center">
            <input class="h-7 w-7" type="checkbox" wire:model="selectedWallet">
            <div class="flex-column justify-content-center ml-3">
                <div class="font-weight-bolder">Use Wallet</div>
                @money($collection->customer->wallet->balance - $this->useWalletAmount ?? 0, 'PHP')
            </div>
        </div>
    </div> --}}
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