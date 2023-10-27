@extends('layouts.admin')

@section('title', 'Create Claim')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('claim.index')
@endsection