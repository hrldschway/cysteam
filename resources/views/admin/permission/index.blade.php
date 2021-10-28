@extends('layouts.admin')

@section('title', 'Permission')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('admin.permission.index')
@endsection
