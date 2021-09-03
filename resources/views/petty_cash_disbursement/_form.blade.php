<div class="form-group">
    <label for="petty_cash_id" class="col-sm-4 col-form-label text-md-right">Petty Cash:</label>
    <label for="petty_cash_id" class="col-sm-6 col-form-label pr-7">
        {{ $pettyCash->purpose }}
    </label>
    <input type="hidden" name="petty_cash_id" value="{{ $pettyCash->id }}">
</div>

<div class="form-group row">
    <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier:</label>

    <div class="col-md-6">
        <select name="supplier_id" class="form-control searchable-select" data-placeholder="Select a supplier." required autofocus>
            <option value=""></option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}"
                    @if((isset($pettyCashDisbursement) && $pettyCashDisbursement->supplier_id == $supplier->id)
                    || (request()->supplierId && request()->supplierId == $supplier->id))
                    selected="selected"
                    @endif>
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>

        @error('supplier_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>

    <a href="{{ route('suppliers.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>


<div class="form-group row">
    <label for="account_title_id" class="col-md-4 col-form-label text-md-right">Account Title:</label>

    <div class="col-md-6">
        <select name="account_title_id" class="form-control searchable-select">
            <option value=""></option>
            @foreach ($accountTitles as $accountTitle)
                <option value="{{ $accountTitle->id }}" {{ (isset($pettyCashDisbursement) && $pettyCashDisbursement->account_title_id == $accountTitle->id ? 'selected' : null) }}>{{ ucwords($accountTitle->name) }}</option>
            @endforeach
        </select>

        @error('account_title_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>

    <div class="col-md-6">
        <input id="amount" type="text" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $pettyCashDisbursement->amount ?? null) }}" placeholder="Amount" required autofocus>
        <small class="form-text text-muted d-block font-italic">
            Remaining Petty Cash Amount: @money(isset($pettyCashDisbursement) 
                            ? $pettyCash->remaining_amount + $pettyCashDisbursement->amount 
                            : $pettyCash->remaining_amount ?? 0, 'PHP')
        </small>

        @error('amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="particulars" class="col-md-4 col-form-label text-md-right">Particulars:</label>

    <div class="col-md-6">
        <input id="particulars" type="text" class="form-control @error('particulars') is-invalid @enderror" name="particulars" value="{{ old('particulars', $pettyCashDisbursement->particulars ?? null) }}" placeholder="Particulars" required autofocus>
        <small class="form-text text-muted d-block font-italic">Input the petty cash disbursement particulars or description.</small>
        @error('particulars')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="reference" class="col-md-4 col-form-label text-md-right">Reference:</label>

    <div class="col-md-6">
    <textarea id="reference" placeholder="Enter Reference" class="form-control @error('reference') is-invalid @enderror" rows="3" name="reference">{{ old('reference', $pettyCashDisbursement->reference ?? null) }}</textarea>
    @error('reference')
        <span class="invalid-feedback ml-4" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
    </div>
</div>
