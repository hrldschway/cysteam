@extends('layouts.admin')

@section('title', 'Edit Item Ingredient')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('itemIngredients.index') }}" class="text-primary">Item Ingredients</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('itemIngredients.show', $itemIngredient->id) }}" class="text-primary">Item Ingredient Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Item Ingredient</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Item Ingredient</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('itemIngredients.update', $itemIngredient->id) }}">
                            @csrf
                            @method('PUT')
                            @include('item_ingredient._form')

                            <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">
                                        Update
                                    </button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
