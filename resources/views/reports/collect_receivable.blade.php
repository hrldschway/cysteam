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
                            <input type="hidden" name="payable" id="payable" value="{{ $cart->total_sales }}">
                            @money($cart->total_sales, 'PHP')
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="cash" class="col-md-4 col-form-label text-md-right">Cash:</label>

                        <div class="col-md-6">
                            <input id="cash" type="text" class="form-control @error('cash') is-invalid @enderror @error('change') is-invalid @enderror" name="cash" value="{{ old('cash') }}"  placeholder="Enter cash." required autofocus>

                            @error('cash')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                            @error('change')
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

                    <div class="form-group row">
                        <label for="change" class="col-md-4 col-form-label text-md-right">Change:</label>

                        <div class="col-md-6">
                            <div class="col-md-6 col-form-label" id="change">₱0.00</div>

                            <input type="hidden" name="change" id="changeInput" value="">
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

<script>
    function getChangeValue() {
        let validInput = /^[0-9]+(\.\d{0,2})?$/;
        let cash = parseFloat($('#cash').val() || 0);
        let payable = parseFloat($('#payable').val() || 0);
        let discount = parseFloat($('#discount').val() || 0);
        let change = ((cash + discount) - payable);

        let changeValue = '';

        if(cash < 0 || !validInput.test(cash)) {
            changeValue = "<span class='text-danger'>Please enter a valid cash amount.</span>";
        } else if(discount < 0 || !validInput.test(discount)) {
            changeValue = "<span class='text-danger'>Please enter a valid discount amount.</span>";
        } else if(payable > (cash + discount)) {
            changeValue = "<span class='text-danger'>Insufficient cash.</span>";
        } else {
            changeValue = "<span class='text-success'>₱" + change.toFixed(2) + "</span>";
        }

        $('#change').html(changeValue);
        $('#changeInput').val(change);
    }

    $(document).on('keyup', '#cash', function() {
        getChangeValue();
    });

    $(document).on('keyup', '#discount', function() {
        getChangeValue();
    });
</script>

@endsection
