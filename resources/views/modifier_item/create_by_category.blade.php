@extends('layouts.admin')

@section('title', 'Add Modifier Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('modifiers.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('modifiers.show', $modifier->id) }}" class="text-primary">Modifiers Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Modifier Item by Category</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Modifier Item by Category</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" id="create_by_category_form" method="POST" 
                    action="{{ route('modifierItems.createByCategoryStore', $modifier->id) }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="expense_id" class="col-sm-4 col-form-label text-md-right">Modifier:</label>
                        <label for="expense_id" class="col-sm-6 col-form-label pr-7">
                            {{ $modifier->name }}
                        </label>
                        <input type="hidden" name="modifier_id" value="{{ $modifier->id }}">
                    </div>
                    
                    <div class="form-group row">
                        <label for="category_id" class="col-md-4 col-form-label text-md-right">Category:</label>
                    
                        <div class="col-md-6">
                            <select name="category_id" class="form-control searchable-select" required autofocus>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ ucwords($category->name) }}
                                    </option>
                                @endforeach
                            </select>
                    
                            @error('category_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                             @enderror
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>
                    
                        <div class="col-md-6">
                            <input id="quantity" type="text" class="form-control @error('quantity') is-invalid @enderror" name="quantity" placeholder="Quantity" required autofocus>
                            @error('quantity')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                             @enderror
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>
                    
                        <div class="col-md-6">
                            <input id="price" type="text" class="form-control @error('price') is-invalid @enderror" name="price" placeholder="Price" required autofocus>
                    
                            @error('price')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                             @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-app-create">
                                Create
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection