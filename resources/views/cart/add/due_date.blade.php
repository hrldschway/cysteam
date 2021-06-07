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
                <form method="POST" action="{{ route('cart.storeDueDate', [$cart->id, $collectionTransaction->id]) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label for="due_date_at" class="col-md-4 col-form-label text-md-right">Due Date:</label>
                    
                        <div class="col-md-6">
                            <div class="input-group date">
                                <input type="text" class="form-control datepicker" name="due_date_at" readonly placeholder="Select date"/>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="la la-calendar-check-o"></i>
                                    </span>
                                </div>
                                
                                @error('due_date_at')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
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
