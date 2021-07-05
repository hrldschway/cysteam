  {{-- particulars --}}
  <div class="form-group row">
    <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>
    <div class="col-md-6">
        <input type="text" name="amount" value="" class="form-control @error('amount') is-invalid @enderror" placeholder="Amount" required>

        @error('amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Amount --}}
{{-- Particulars --}}
<div class="form-group row">
    <label for="particulars" class="col-md-4 col-form-label text-md-right">Particulars:</label>
    <div class="col-md-6">
        <input type="text" name="particulars" value="" class="form-control @error('particulars') is-invalid @enderror" placeholder="Particulars" required>

        @error('particulars')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Particulars --}}
{{-- Transaction --}}
<div class="form-group row">
    <label for="payable_transaction" class="col-md-4 col-form-label text-md-right">Payable transaction:</label>
    <div class="col-md-6">
        <select name="payable_transaction" class="form-control searchable-select @error('payable_transaction') is-invalid @enderror" data-placeholder="Select a job description.">
            @foreach($payableTransactions as $payableTransaction)
                <option value="{{ $payableTransaction }}">
                    {{ $payableTransaction }}
                </option>
            @endforeach
        </select>

        @error('payable_transaction')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Transaction --}}