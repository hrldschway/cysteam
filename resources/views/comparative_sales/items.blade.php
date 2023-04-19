@extends('layouts.admin')

@section('title', 'Comparative Sales Per Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('comparativeSales.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Comparative Sales Per Item</span>
    </li>
@endsection

@section('content')
    @livewire('comparative-sales.items')
@endsection