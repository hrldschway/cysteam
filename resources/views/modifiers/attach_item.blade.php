@extends('layouts.admin')

@section('title', 'Add Modifier Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('modifiers.index') }}" class="text-primary">Overview</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Attach Item by Category</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" id="item_by_category_form" method="POST" 
                    action="{{ route('modifiers.attachItemByCategoryStore') }}">
                    @csrf

                    <div class="form-group row">
                        <label for="modifier_id" class="col-md-4 col-form-label text-md-right">Modifier:</label>
                    
                        <div class="col-md-6">
                            <select name="modifier_id" class="form-control searchable-select" required autofocus>
                                @foreach ($modifiers as $modifier)
                                    <option value="{{ $modifier->id }}">
                                        {{ ucwords($modifier->name) }}
                                    </option>
                                @endforeach
                            </select>
                    
                            @error('modifier_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                             @enderror
                        </div>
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