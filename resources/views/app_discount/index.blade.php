@extends('layouts.admin')

@section('title', 'Barangay')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('app-discount.index')

@endsection


