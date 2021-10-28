@extends('layouts.admin')

@section('title', 'Add Item Variant Ingredient')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.show', $item->id) }}" class="text-primary">Item Details</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('itemVariants.show', [$item->id, $itemVariant->id]) }}"
            class="text-primary">Item Variant Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Item Variant Ingredient</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Create Item Variant Ingredient</h3>
                </div>

                <div class="card-body">
                    <form class="form-app-create" method="POST" action="{{ route('itemIngredients.store', [$item->id, $itemVariant->id]) }}">
                        @csrf
                        @include('item_ingredient._form')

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
