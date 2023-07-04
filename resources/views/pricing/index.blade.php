@extends('layouts.admin')

@section('title', 'Pricing')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('pricings.index')
@endsection
