@extends('layouts.admin')

@section('title', 'Inventories of ' . $item->name)

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">{{ $item->name }}</span>
    </li>
@endsection

@section('content')
    @livewire('inventories.item-inventories', ['itemId' => $item->id])
    @livewire('item.inventory-flow-index', ['itemId' => $item->id])
@endsection

