@extends('layouts.admin')

@section('title', 'Show User')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('users.index') }}" class="text-muted">
            Overview
        </a>
    </li>

    <li class="breadcrumb-item">
        <span class="text-muted">
            User Details
        </span>
    </li>
@endsection

@section('content')
    @livewire('user.user-details', ['userId' => $user->id])
@endsection
