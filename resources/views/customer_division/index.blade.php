@extends('layouts.admin')

@section('title', 'Division')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('customer-divisions.index')

@endsection
