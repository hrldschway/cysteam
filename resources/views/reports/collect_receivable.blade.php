@extends('layouts.admin')

@section('title', 'Collect Receivable')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Collect Receivable</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('reports.collectReceivableStore', $cart->id) }}">
                    @csrf

                    <div class="form-group row">
                        <label for="cash" class="col-md-4 col-form-label text-md-right">Payable Amount:</label>

                        <div class="col-md-4 col-form-label">
                            {{ $cart->total_sales }}
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="cash" class="col-md-4 col-form-label text-md-right">Cash:</label>

                        <div class="col-md-6">
                            <input id="cash" type="text" class="form-control @error('cash') is-invalid @enderror" name="cash" value="{{ old('cash') }}"  placeholder="Enter cash." required autofocus>

                            @error('cash')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="discount" class="col-md-4 col-form-label text-md-right">Discount:</label>

                        <div class="col-md-6">
                            <input id="discount" type="text" class="form-control @error('discount') is-invalid @enderror" name="discount" value="{{ old('discount') }}"  placeholder="Enter discount.">

                            @error('discount')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Collect
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
