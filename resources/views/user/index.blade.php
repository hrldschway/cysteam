@extends('layouts.admin')

@section('title', 'Users')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')

@livewire('user.index')

@endsection
