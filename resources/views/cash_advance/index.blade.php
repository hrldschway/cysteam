@extends('layouts.admin')

@section('title', 'Cash Advance')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeDashboards.index') }}" class="text-primary">Employee Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('cash-advances.index', key('cash-advances-index'))
@endsection
