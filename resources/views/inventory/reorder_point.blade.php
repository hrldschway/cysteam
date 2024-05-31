@extends('layouts.admin')

@section('title', 'Reorder Point')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('inventories.reorder-point')
@endsection