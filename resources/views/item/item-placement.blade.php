@extends('layouts.admin')

@section('title', 'Item Placement')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Item Placement</span>
    </li>
@endsection
@section('showDateFilter', true)

@section('content')
    @livewire('item.item-placement')
@endsection
