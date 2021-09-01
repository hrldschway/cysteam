@extends('layouts.admin')

@section('title', 'Pricing')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('pricings.index')
@endsection
