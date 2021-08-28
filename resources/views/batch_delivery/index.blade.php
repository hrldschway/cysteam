@extends('layouts.admin')

@section('title', 'Batch Deliveries')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('batch-deliveries.index')

@endsection
