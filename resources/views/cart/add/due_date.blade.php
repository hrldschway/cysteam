@extends('layouts.admin')

@section('title', 'Set Due Date')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Set Due Date</h3>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('cart.storeDueDate', $cart->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label for="due_date_at" class="col-md-4 col-form-label text-md-right">Due Date:</label>
                    
                        <div class="col-md-6">
                            <input id="due_date_at" type="date" class="form-control @error('due_date_at') is-invalid @enderror" name="due_date_at" value="{{ old('due_date_at', $cart->due_date_at ?? date('Y-m-d')) }}" placeholder="Due Date" required autofocus>
                    
                            @error('due_date_at')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Set
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
