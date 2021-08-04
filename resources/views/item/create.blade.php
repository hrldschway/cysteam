@extends('layouts.admin')

@section('title', 'Add Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-primary">Items</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Item</a>
    </li>
@endsection

@section('content')
    @livewire('items.form', key('create-items-' . now()))
@endsection
