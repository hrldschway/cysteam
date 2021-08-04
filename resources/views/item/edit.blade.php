@extends('layouts.admin')

@section('title', 'Edit Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-primary">Items</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('items.show', $item->id) }}" class="text-primary">Item Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Item</a>
    </li>
@endsection

@section('content')
    @livewire('items.form', ['itemId' => $item->id], key('update-promo-items-' . now()))
@endsection
