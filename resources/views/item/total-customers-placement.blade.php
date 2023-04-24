@extends('layouts.admin')

@section('title', 'Total Customers Placement')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('items.itemPlacement') }}" class="text-muted">Item Placement</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Total Customers Placement</span>
    </li>
@endsection
@section('showDateFilter', true)

@section('content')
    @livewire('item.total-customers-placement', ['itemId' => $item->id])
@endsection
