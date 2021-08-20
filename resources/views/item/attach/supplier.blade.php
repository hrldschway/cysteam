@extends('layouts.admin')

@section('title', 'Add Item Suppler')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('items.show', $item->id) }}" class="text-primary">{{ $item->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Add Item Supplier</a>
    </li>
@endsection

@section('content')
    @livewire('item.supplier', ['itemId' => $item->id])
@endsection
