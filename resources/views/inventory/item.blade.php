@extends('layouts.admin')

@section('title', 'Inventories of ' . $item->name)

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">{{ $item->name }}</a>
    </li>
@endsection

@section('content')

    @livewire('inventories.item-inventories', ['itemId' => $item->id])

@endsection

