@extends('layouts.admin')

@section('title', 'Role')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('admin.role.index')
@endsection
