@extends('layouts.admin')

@section('title', 'Edit Modifier Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('modifiers.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('modifiers.show', $modifier->id) }}" class="text-primary">Modifiers Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Update Modifier Item</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Update Modifier Item</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('modifierItems.update', [$modifier->id, $modifierItem->id]) }}">
                    @csrf
                    @method('PUT')
                    @include('modifier_item._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Updated
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection