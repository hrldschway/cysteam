@extends('layouts.admin')

@section('title', 'Edit Variant')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('variants.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Variant</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Variant</h3>
                </div>
                <div class="card-body">
                    @livewire('variant.form', ['variantId' => $variant->id]);
                </div>
            </div>
        </div>
    </div>
@endsection
