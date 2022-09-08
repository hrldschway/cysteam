@extends('layouts.admin')

@section('title', 'Service Charge')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('service-charge.index')

@endsection