@extends('layouts.admin')

@section('title', 'Create Claim Type')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('claims.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Claim Types</span>
    </li>
@endsection

@section('content')
    @livewire('claim-type.index')
@endsection