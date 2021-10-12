@extends('layouts.admin')

@section('title', 'Add Description')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Description</h3>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('purchaseOrders.storeDescription', $purchaseOrder->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>
                    
                        <div class="col-md-6">
                            <textarea id="description" placeholder="Description" class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $purchaseOrder->description ?? null) }}</textarea>

                            @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                             @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Add
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
