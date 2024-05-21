@extends('layouts.admin')

@section('title', 'Suspended Users')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('users.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Suspended User Accounts</span>
    </li>
@endsection

@section('content')
    @livewire('user.suspended-users')
@endsection
