@extends('layouts.admin')

@section('title', 'Stocking Level Monitoring')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('inventories.stocking-level-monitoring.index')
@endsection


