@extends('layouts.admin')

@section('title', 'Comparative Sales Per Customer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('comparativeSales.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Comparative Sales Per Customer</span>
    </li>
@endsection

@section('content')
    @livewire('comparative-sales.customers')
@endsection