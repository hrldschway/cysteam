@extends('layouts.admin')

@section('title', 'Create Task')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('task.index')
@endsection
