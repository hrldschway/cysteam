@extends('layouts.admin')

@section('title', 'Barangay')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('app-discount.index')
@endsection


