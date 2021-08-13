@extends('layouts.admin')

@section('title', 'Attach Petty Cash')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payables.index') }}">Payables</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('payables.transactions', $payable->id) }}">Payable Transactions</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Petty Cash</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Attach Petty Cash</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('payableTransactions.attachPettyCashStore', [$payable->id, $payableTransaction->id]) }}">
                        @csrf

                        <div class="form-group row">
                            <label for="petty_cash" class="col-md-4 col-form-label text-md-right">Petty Cash:</label>

                            <div class="col-md-6">
                                <select name="petty_cash" class="form-control searchable-select" id="petty_cash" data-placeholder="Select petty cash" required>
                                    <option value=""></option>
                                    @foreach ($pettyCashes as $pettyCash)
                                        <option value="{{ $pettyCash->id }}">
                                            {{ $pettyCash->description }} (Remaining Amount: @money($pettyCash->difference ?? 0, 'PHP'))
                                        </option>
                                    @endforeach
                                </select>

                                @error('petty_cash')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Attach
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
