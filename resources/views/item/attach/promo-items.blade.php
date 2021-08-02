@extends('layouts.admin')

@section('title', 'Promo Items')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-primary">Items</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Promo Items</a>
    </li>
@endsection

@section('content')
    @livewire('items.promo-items', ['itemId' => $item->id], key('promo-items-' . now()))
@endsection
