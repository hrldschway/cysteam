@extends('layouts.admin')

@section('title', 'Add Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Overview</a>
    </li>
    @if(App\Models\Item::whereId(request()->itemId)->exists())
        <li class="breadcrumb-item">
            <a href="{{ route('inventories.item', request()->itemId) }}" class="text-primary">
                {{ App\Models\Item::find(request()->itemId)->name }}
            </a>
        </li>
    @endif
    <li class="breadcrumb-item">
        <a class="text-muted">Create Inventory</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Inventory</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" method="POST" action="{{ route('inventories.store') }}">
                    @csrf
                    @include('inventory._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-app-create">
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
