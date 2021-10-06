@extends('layouts.admin')

@section('title', 'Edit Item Variant')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.show', $item->id) }}" class="text-primary">Item Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Item Variant</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Item Variant</h3>
                </div>
                <div class="card-body">
                    @livewire('item-variant.form', ['itemId' => $item->id, 'itemVariantId' => $itemVariant->id]);
                </div>
            </div>
        </div>
    </div>
@endsection
