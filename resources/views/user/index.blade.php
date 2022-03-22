@extends('layouts.admin')

@section('title', 'Users')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('user.index')

@endsection
